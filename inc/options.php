<?php
/**
 * Site-wide theme options (footer branding, contact info, social
 * links). The theme's first ACF Options Page — follows the same
 * acf/init + function_exists() guard pattern as inc/components.php.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_options_page(
			array(
				'page_title' => __( 'Theme Options', 'tempo' ),
				'menu_title' => __( 'Theme Options', 'tempo' ),
				'menu_slug'  => 'tempo-theme-options',
				'capability' => 'manage_options',
				'redirect'   => false,
				'icon_url'   => 'dashicons-admin-generic',
				'position'   => 3, // Directly below Dashboard (2), above the first separator (4).
			)
		);

		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_options',
				'title'    => __( 'Theme Options', 'tempo' ),
				'fields'   => array(
					array(
						'key'   => 'field_tempo_options_tab_information',
						'label' => __( 'Information', 'tempo' ),
						'type'  => 'tab',
					),
					array(
						'key'          => 'field_tempo_options_social_links',
						'name'         => 'social_links',
						'label'        => __( 'Social Links', 'tempo' ),
						'type'         => 'repeater',
						'layout'       => 'table',
						'button_label' => __( 'Add Social Link', 'tempo' ),
						'max'          => 7,
						'sub_fields'   => array(
							array(
								'key'     => 'field_tempo_options_social_links_platform',
								'name'    => 'platform',
								'label'   => __( 'Platform', 'tempo' ),
								'type'    => 'select',
								'choices' => tempo_get_social_platforms(),
							),
							array(
								'key'   => 'field_tempo_options_social_links_url',
								'name'  => 'url',
								'label' => __( 'URL', 'tempo' ),
								'type'  => 'url',
							),
						),
					),
					array(
						'key'   => 'field_tempo_options_address',
						'name'  => 'address',
						'label' => __( 'Address', 'tempo' ),
						'type'  => 'textarea',
						'rows'  => 3,
					),
					array(
						'key'   => 'field_tempo_options_phone',
						'name'  => 'phone',
						'label' => __( 'Phone', 'tempo' ),
						'type'  => 'text',
					),
					array(
						'key'   => 'field_tempo_options_email',
						'name'  => 'email',
						'label' => __( 'Email', 'tempo' ),
						'type'  => 'email',
					),

					array(
						'key'   => 'field_tempo_options_tab_footer',
						'label' => __( 'Footer', 'tempo' ),
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_tempo_options_footer_logo',
						'name'          => 'footer_logo',
						'label'         => __( 'Footer Logo', 'tempo' ),
						'type'          => 'image',
						'return_format' => 'id',
						'instructions'  => __( 'Shown at the top left of the footer. Falls back to the site name as text if empty. Up to 56px tall.', 'tempo' ),
					),
					array(
						'key'       => 'field_tempo_options_footer_tagline',
						'name'      => 'footer_tagline',
						'label'     => __( 'Tagline', 'tempo' ),
						'type'      => 'textarea',
						'rows'      => 2,
						'new_lines' => 'br',
					),
					array(
						'key'          => 'field_tempo_options_footer_cta_title',
						'name'         => 'footer_cta_title',
						'label'        => __( 'Call to Action Title', 'tempo' ),
						'type'         => 'text',
						'instructions' => __( 'Last column of the footer, after Footer Menu 1 and Footer Menu 2. Each menu\'s column title is its Column Heading (Appearance > Menus), or the menu name if blank.', 'tempo' ),
					),
					array(
						'key'           => 'field_tempo_options_footer_cta_link',
						'name'          => 'footer_cta_link',
						'label'         => __( 'Call to Action Button', 'tempo' ),
						'type'          => 'link',
						'return_format' => 'array',
					),
					array(
						'key'          => 'field_tempo_options_copyright_override',
						'name'         => 'copyright_override',
						'label'        => __( 'Copyright Text Override', 'tempo' ),
						'type'         => 'text',
						'instructions' => __( 'Leave blank to auto-generate "© [year] [Site Name]. All rights reserved."', 'tempo' ),
					),

					array(
						'key'   => 'field_tempo_options_tab_navigation',
						'label' => __( 'Nav Settings', 'tempo' ),
						'type'  => 'tab',
					),
					array(
						'key'           => 'field_tempo_options_nav_logo',
						'name'          => 'nav_logo',
						'label'         => __( 'Logo', 'tempo' ),
						'type'          => 'image',
						'return_format' => 'id',
						'instructions'  => __( 'Shown at the left of the header. Falls back to the site name as text if empty. Up to 40px tall on desktop, 32px on mobile.', 'tempo' ),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'options_page',
							'operator' => '==',
							'value'    => 'tempo-theme-options',
						),
					),
				),
			)
		);
	}
);

/**
 * Read a value from the Theme Options page, gracefully degrading when
 * ACF isn't active or the field has no value.
 *
 * @param string $field    ACF field name (not key).
 * @param mixed  $fallback Fallback value.
 * @return mixed
 */
function tempo_option( string $field, $fallback = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $fallback;
	}

	$value = get_field( $field, 'option' );

	return empty( $value ) ? $fallback : $value;
}
