<?php
/**
 * One-off migration: folds the old separate text fields of Card Content,
 * Feature Grid, Hero, Left Right (image-text) and Process Steps into the
 * single WYSIWYG fields that replaced them, so saved content survives
 * the field rename (see CLAUDE.md's "Data-schema warning").
 *
 * Run it once per site that has content from before the change:
 *
 *   wp eval-file bin/migrate-wysiwyg-fields.php          (dry run)
 *   wp eval-file bin/migrate-wysiwyg-fields.php -- --run (write)
 *
 * or without WP-CLI, from the theme folder:
 *
 *   php bin/migrate-wysiwyg-fields.php [--run]
 *
 * It's idempotent: a row whose new field already has content is left
 * alone, and the old meta is deleted once it's been folded in. bin/ is
 * not deployed (see .github/workflows/deploy.yml), so on a live site
 * either run it before migrating the database or upload it by hand.
 *
 * @package Tempo
 */

// phpcs:disable WordPress.WP.AlternativeFunctions, WordPress.Security.EscapeOutput.OutputNotEscaped -- CLI script.

if ( ! defined( 'ABSPATH' ) ) {
	require dirname( __DIR__, 4 ) . '/wp-load.php';
}

$tempo_args    = isset( $args ) && is_array( $args ) ? $args : array_slice( $GLOBALS['argv'] ?? array(), 1 );
$tempo_dry_run = ! in_array( '--run', $tempo_args, true );
$tempo_field   = defined( 'TEMPO_COMPONENTS_FIELD_NAME' ) ? TEMPO_COMPONENTS_FIELD_NAME : 'page_components';

/**
 * A heading/paragraph block, or '' when the text is empty.
 *
 * @param string $tag   Element name.
 * @param string $text  Plain text (escaped here).
 * @param string $css_class Optional class (a Formats > Typography style).
 */
function tempo_migrate_block( string $tag, string $text, string $css_class = '' ): string {
	$text = trim( $text );
	if ( '' === $text ) {
		return '';
	}
	$attr = $css_class ? ' class="' . esc_attr( $css_class ) . '"' : '';
	return "<{$tag}{$attr}>" . htmlspecialchars( $text, ENT_NOQUOTES ) . "</{$tag}>\n";
}

/**
 * A primary button paragraph, or '' without both text and URL.
 *
 * @param string $text Button label.
 * @param string $url  Button URL.
 */
function tempo_migrate_button( string $text, string $url ): string {
	if ( '' === trim( $text ) || '' === trim( $url ) ) {
		return '';
	}
	return '<p><a class="tempo-btn tempo-btn-primary" href="' . esc_url( $url ) . '">' . esc_html( trim( $text ) ) . "</a></p>\n";
}

/**
 * Per layout: the old sub-fields to fold, and how. Each entry maps a new
 * field (relative to the row or repeater item) to its field key and a
 * builder that receives the old values. 'repeater' entries run once per
 * item of that repeater.
 */
$tempo_migrations = array(
	'card-content'  => array(
		'row'      => array(
			'content'     => array(
				'key'   => 'field_tempo_card_content_content',
				'old'   => array( 'headline', 'intro' ),
				'build' => static fn( $v ) => tempo_migrate_block( 'h2', $v['headline'], 'tempo-type-heading-3' ) . tempo_migrate_block( 'p', $v['intro'] ),
			),
			'cta_content' => array(
				'key'   => 'field_tempo_card_content_cta_content',
				'old'   => array( 'cta_heading', 'cta_text', 'cta_url' ),
				'build' => static fn( $v ) => tempo_migrate_block( 'p', $v['cta_heading'], 'tempo-type-heading-5' ) . tempo_migrate_button( $v['cta_text'], $v['cta_url'] ),
			),
		),
		'repeater' => array(
			'steps' => array(
				'content' => array(
					'key'   => 'field_tempo_card_content_step_content',
					'old'   => array( 'title', 'description' ),
					'build' => static fn( $v ) => tempo_migrate_block( 'h3', $v['title'], 'tempo-type-heading-5' ) . tempo_migrate_block( 'p', $v['description'], 'tempo-type-paragraph-lg' ),
				),
			),
		),
	),
	'feature-grid'  => array(
		'row'      => array(
			'content' => array(
				'key'   => 'field_tempo_feature_grid_content',
				'old'   => array( 'headline', 'subheadline' ),
				'build' => static fn( $v ) => tempo_migrate_block( 'h2', $v['headline'] ) . tempo_migrate_block( 'p', $v['subheadline'], 'tempo-type-paragraph-lg' ),
			),
		),
		'repeater' => array(
			'features' => array(
				'content' => array(
					'key'   => 'field_tempo_feature_grid_feature_content',
					'old'   => array( 'title', 'description' ),
					'build' => static fn( $v ) => tempo_migrate_block( 'h3', $v['title'], 'tempo-type-heading-6' ) . tempo_migrate_block( 'p', $v['description'] ),
				),
			),
		),
	),
	'hero'          => array(
		'row' => array(
			'content' => array(
				'key'   => 'field_tempo_hero_content',
				'old'   => array( 'headline', 'subheadline', 'cta_text', 'cta_url' ),
				'build' => static fn( $v ) => tempo_migrate_block( 'h1', $v['headline'], 'tempo-type-heading-2' ) . tempo_migrate_block( 'p', $v['subheadline'], 'tempo-type-paragraph-lg' ) . tempo_migrate_button( $v['cta_text'], $v['cta_url'] ),
			),
		),
	),
	// Left Right already had a WYSIWYG: the headline is prepended to it.
	'image-text'    => array(
		'row' => array(
			'content' => array(
				'key'     => 'field_tempo_image_text_content',
				'old'     => array( 'headline' ),
				'prepend' => true,
				'build'   => static fn( $v ) => tempo_migrate_block( 'h2', $v['headline'] ),
			),
		),
	),
	'process-steps' => array(
		'repeater' => array(
			'steps' => array(
				'content' => array(
					'key'   => 'field_tempo_process_steps_step_content',
					'old'   => array( 'title', 'description' ),
					'build' => static fn( $v ) => tempo_migrate_block( 'h3', $v['title'], 'tempo-type-heading-5' ) . tempo_migrate_block( 'p', $v['description'], 'tempo-type-paragraph-lg' ),
				),
			),
		),
	),
);

/**
 * Fold one set of old fields into its new field.
 *
 * @param int    $post_id Post ID.
 * @param string $prefix  Meta prefix of the row or repeater item.
 * @param string $name    New field name.
 * @param array  $spec    Migration spec.
 * @param bool   $dry_run Report only.
 */
function tempo_migrate_fold( int $post_id, string $prefix, string $name, array $spec, bool $dry_run ): void {
	$old = array();
	foreach ( $spec['old'] as $old_name ) {
		$old[ $old_name ] = (string) get_post_meta( $post_id, $prefix . $old_name, true );
	}

	$current = (string) get_post_meta( $post_id, $prefix . $name, true );
	$built   = ( $spec['build'] )( $old );
	$prepend = ! empty( $spec['prepend'] );

	if ( '' !== $built && ( $prepend || '' === trim( $current ) ) ) {
		$value = $prepend ? $built . $current : $built;
		echo "  {$prefix}{$name}:\n    " . str_replace( "\n", "\n    ", trim( $value ) ) . "\n";
		if ( ! $dry_run ) {
			update_post_meta( $post_id, $prefix . $name, wp_slash( $value ) );
			update_post_meta( $post_id, '_' . $prefix . $name, $spec['key'] );
		}
	}

	if ( ! $dry_run ) {
		foreach ( $spec['old'] as $old_name ) {
			delete_post_meta( $post_id, $prefix . $old_name );
			delete_post_meta( $post_id, '_' . $prefix . $old_name );
		}
	}
}

$tempo_posts = get_posts(
	array(
		// Not 'any': that skips types excluded from search, like global_component.
		'post_type'      => function_exists( 'tempo_get_component_post_types' ) ? tempo_get_component_post_types() : array( 'page' ),
		'post_status'    => 'any',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => $tempo_field, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- one-off CLI script.
	)
);

echo $tempo_dry_run ? "Dry run: nothing is written. Pass --run to migrate.\n" : "Migrating.\n";

foreach ( $tempo_posts as $tempo_post_id ) {
	$tempo_layouts = get_post_meta( $tempo_post_id, $tempo_field, true );
	if ( ! is_array( $tempo_layouts ) ) {
		continue;
	}

	foreach ( $tempo_layouts as $tempo_i => $tempo_layout ) {
		if ( empty( $tempo_migrations[ $tempo_layout ] ) ) {
			continue;
		}

		echo "#{$tempo_post_id} " . get_the_title( $tempo_post_id ) . " — row {$tempo_i} ({$tempo_layout})\n";
		$tempo_prefix = "{$tempo_field}_{$tempo_i}_";
		$tempo_spec   = $tempo_migrations[ $tempo_layout ];

		foreach ( $tempo_spec['row'] ?? array() as $tempo_name => $tempo_fold ) {
			tempo_migrate_fold( $tempo_post_id, $tempo_prefix, $tempo_name, $tempo_fold, $tempo_dry_run );
		}

		foreach ( $tempo_spec['repeater'] ?? array() as $tempo_repeater => $tempo_folds ) {
			$tempo_count = (int) get_post_meta( $tempo_post_id, $tempo_prefix . $tempo_repeater, true );
			for ( $tempo_j = 0; $tempo_j < $tempo_count; $tempo_j++ ) {
				foreach ( $tempo_folds as $tempo_name => $tempo_fold ) {
					tempo_migrate_fold( $tempo_post_id, "{$tempo_prefix}{$tempo_repeater}_{$tempo_j}_", $tempo_name, $tempo_fold, $tempo_dry_run );
				}
			}
		}
	}
}

echo "Done.\n";
