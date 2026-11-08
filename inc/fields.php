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
 * tempo_style_field( '<slug>' ) as the first entry in its sub_fields,
 * keyed with that component's own prefix so the key stays unique
 * across layouts (see CLAUDE.md's field-key-collision rule).
 *
 * @param string $slug The component's key-fragment slug, matching the
 *                      convention its own fields.php already uses for
 *                      other field keys (folder slug with hyphens
 *                      swapped for underscores, e.g. 'text_block' for
 *                      the text-block component).
 */
function tempo_style_field( string $slug ): array {
	return array(
		'key'           => "field_tempo_{$slug}_style",
		'name'          => 'style',
		'label'         => __( 'Style', 'tempo' ),
		'instructions'  => __( 'Color theme for this section.', 'tempo' ),
		'type'          => 'button_group',
		'choices'       => array(
			'light'  => __( 'light', 'tempo' ),
			'dark'   => __( 'dark', 'tempo' ),
			'accent' => __( 'accent', 'tempo' ),
		),
		'default_value' => 'light',
		'wrapper'       => array(
			'class' => 'tempo-style-field',
		),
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
