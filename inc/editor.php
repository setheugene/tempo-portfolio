<?php
/**
 * ACF WYSIWYG editor customization — adds a "Formats" TinyMCE dropdown
 * (Colors, Buttons) to ACF WYSIWYG fields only.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter(
	'mce_external_plugins',
	function ( array $plugins ): array {
		$plugins['tempo_formats'] = get_theme_file_uri( 'assets/js/admin/tinymce-formats.js' );
		return $plugins;
	}
);

/**
 * ACF's WYSIWYG field builds its 'Full' toolbar's row 2 via
 * apply_filters( 'mce_buttons_2', $mce_buttons_2, 'acf_content' ) — a
 * fixed, generic editor ID shared by every ACF WYSIWYG field on the
 * site (see ACF_Field_Wysiwyg::get_toolbars()). Checking for it here
 * scopes this button to ACF WYSIWYG fields only, never Gutenberg or
 * the Classic Editor's post-content editor.
 */
add_filter(
	'mce_buttons_2',
	function ( array $buttons, string $editor_id ): array {
		if ( 'acf_content' !== $editor_id ) {
			return $buttons;
		}

		$buttons[] = 'tempo_formats';
		return $buttons;
	},
	10,
	2
);

/**
 * Load the theme's real compiled CSS into the TinyMCE iframe so
 * editors see accurate color/button previews while typing, not just
 * after save.
 */
add_filter(
	'mce_css',
	function ( string $mce_css ): string {
		$url = tempo_vite_is_dev()
			? tempo_vite_dev_server_url() . '/assets/css/app.css'
			: tempo_vite_asset_url( 'assets/css/app.css' );

		if ( ! $url ) {
			return $mce_css;
		}

		return $mce_css ? $mce_css . ',' . $url : $url;
	}
);
