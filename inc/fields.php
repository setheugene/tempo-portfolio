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
 * The scope that contrasts with a section's Style: dark on a light or
 * accent section, light on a dark one. For a surface inside a section
 * that should always stand apart from it without its own picker (e.g.
 * Membership Cards' cards). A WYSIWYG on such a surface previews in
 * the same scope via the tempo-scope-contrast wrapper class, which
 * assets/js/admin/fields.js maps the same way; keep the two in step.
 *
 * @param string $style The section's scope (light/dark/accent).
 */
function tempo_contrast_scope( string $style ): string {
	return 'dark' === $style ? 'light' : 'dark';
}

/**
 * The "Heading tag" field that goes right before every heading text
 * field: picks the heading's level (h1-h6) for the page outline, or p
 * to keep it out of the outline. The template keeps the heading's
 * visual size whatever the tag (CLAUDE.md "Typography"), so changing it
 * never changes the look. It's 40% wide so it shares a row with its
 * text field: give that field 'wrapper' => array( 'width' => '60' ).
 *
 * Read it back with tempo_heading_tag(), which validates the value.
 *
 * @param string $slug        The component's key-fragment slug (e.g. 'related_posts').
 * @param string $recommended The recommended tag for this heading, e.g. 'h2'.
 * @param string $name        Field name. Default 'heading_tag'; pass another
 *                            (e.g. 'title_tag') if a component has two headings.
 */
function tempo_heading_tag_field( string $slug, string $recommended = 'h2', string $name = 'heading_tag' ): array {
	return array(
		'key'           => "field_tempo_{$slug}_{$name}",
		'name'          => $name,
		'label'         => __( 'Heading tag', 'tempo' ),
		'instructions'  => __( 'Sets the heading level for page structure. The size stays the same.', 'tempo' ),
		'type'          => 'button_group',
		'choices'       => array(
			'h1' => 'H1',
			'h2' => 'H2',
			'h3' => 'H3',
			'h4' => 'H4',
			'h5' => 'H5',
			'h6' => 'H6',
			'p'  => 'P',
		),
		'default_value' => $recommended,
		'wrapper'       => array( 'width' => '40' ),
	);
}

/**
 * A saved heading tag, or $fallback when it's empty or not h1-h6/p.
 * Safe to echo as a tag name.
 *
 * @param mixed  $value    The field value (get_sub_field()).
 * @param string $fallback Tag to use when $value isn't valid.
 */
function tempo_heading_tag( $value, string $fallback = 'h2' ): string {
	return is_string( $value ) && preg_match( '/^(h[1-6]|p)$/', $value ) ? $value : $fallback;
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
 * assets/js/admin/fields.js) — on the edit screens of post types with
 * the Page Components field (tempo_get_component_post_types()), the only
 * place this field renders.
 */
add_action(
	'admin_enqueue_scripts',
	function ( string $hook_suffix ): void {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		if ( ! in_array( get_current_screen()?->post_type, tempo_get_component_post_types(), true ) ) {
			return;
		}

		tempo_vite_enqueue_style( 'tempo-admin-fields', 'assets/css/admin-fields.css' );
		tempo_vite_enqueue_script( 'tempo-admin-fields', 'assets/js/admin/fields.js', array( 'acf-input', 'acf-pro-input' ), true );
	}
);
