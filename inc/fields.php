<?php
/**
 * Shared ACF field definitions reused across multiple components.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The "Style" field — lets an editor pick which .theme-* scope
 * (light/dark/accent, see CLAUDE.md's "Theme scopes" section) a
 * component's section renders in. Every component includes this via
 * tempo_style_field( '<slug>' ) as the first field in its Options tab,
 * keyed with that component's own prefix so the key stays unique
 * across layouts (see CLAUDE.md's field-key-collision rule).
 *
 * @param string $slug The component's key-fragment slug, matching the
 *                      convention its own fields.php already uses for
 *                      other field keys (folder slug with hyphens
 *                      swapped for underscores, e.g. 'text_block' for
 *                      the text-block component).
 * @param array  $args  Optional overrides for a second scope picker in
 *                      the same component (e.g. Card Content's card
 *                      scope): 'name', 'label', 'instructions',
 *                      'default_value'. The key follows 'name', so it
 *                      stays unique within the layout. Only the field
 *                      named 'style' drives the WYSIWYG preview sync
 *                      in assets/js/admin/fields.js.
 */
function tempo_style_field( string $slug, array $args = array() ): array {
	$args = array_merge(
		array(
			'name'          => 'style',
			'label'         => __( 'Style', 'tempo' ),
			'instructions'  => __( 'Color theme for this section.', 'tempo' ),
			'default_value' => 'light',
		),
		$args
	);

	return array(
		'key'           => "field_tempo_{$slug}_{$args['name']}",
		'name'          => $args['name'],
		'label'         => $args['label'],
		'instructions'  => $args['instructions'],
		'type'          => 'button_group',
		'choices'       => array(
			'light'  => __( 'light', 'tempo' ),
			'dark'   => __( 'dark', 'tempo' ),
			'accent' => __( 'accent', 'tempo' ),
		),
		'default_value' => $args['default_value'],
		'wrapper'       => array(
			'class' => 'tempo-style-field',
		),
	);
}

/**
 * An ACF tab, for splitting a component's fields into Options /
 * Content / Media (or whatever split fits, e.g. Content / Cards). See
 * CLAUDE.md's "Field tabs" section. A tab stores no data, so adding,
 * renaming or reordering tabs is safe on a live site; only the
 * fields' own names are schema.
 *
 * @param string $slug  The component's key-fragment slug (e.g. 'text_block').
 * @param string $name  Tab key fragment, e.g. 'options'. Unique within the layout.
 * @param string $label Tab label shown to the editor.
 */
function tempo_tab_field( string $slug, string $name, string $label ): array {
	return array(
		'key'       => "field_tempo_{$slug}_tab_{$name}",
		'label'     => $label,
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/**
 * Load the admin-only assets that (a) color the Style field's buttons
 * to preview each .theme-* scope and (b) keep a WYSIWYG field's
 * TinyMCE iframe in sync with its row's Style field (see
 * assets/js/admin/fields.js) — on page-edit screens only, the only
 * place this field renders.
 */
add_action(
	'admin_enqueue_scripts',
	function ( string $hook_suffix ): void {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		if ( 'page' !== get_current_screen()?->post_type ) {
			return;
		}

		tempo_vite_enqueue_style( 'tempo-admin-fields', 'assets/css/admin-fields.css' );
		tempo_vite_enqueue_script( 'tempo-admin-fields', 'assets/js/admin/fields.js', array( 'acf-input', 'acf-pro-input' ), true );
	}
);
