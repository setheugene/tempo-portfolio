<?php
/**
 * ACF flexible-content layout for the CTA Banner component.
 *
 * Full-bleed background image with a content card floating on top of it.
 * Headline, subheadline, and button(s) all live in one WYSIWYG field
 * rather than separate text/URL fields — an editor writes the
 * heading/copy directly and turns any link into a button via the
 * WYSIWYG's "Formats" > Buttons dropdown (see
 * assets/js/admin/tinymce-formats.js).
 *
 * Style picks the card's .theme-* scope, not the section's — the
 * section's background is always the image, so there's no flat scope
 * color for Style to apply at the root (same reasoning as Hero, see
 * CLAUDE.md's "The Style field" section).
 *
 * Tabs: Options (Style, Card Placement), Content, Media.
 */
return array(
	'key'        => 'layout_tempo_cta_banner',
	'name'       => 'cta-banner',
	'label'      => __( 'CTA Banner', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'cta_banner', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'cta_banner' ),
		array(
			'key'           => 'field_tempo_cta_banner_card_placement',
			'name'          => 'card_placement',
			'label'         => __( 'Card Placement', 'tempo' ),
			'instructions'  => __( 'Where the content card sits on top of the background image.', 'tempo' ),
			'type'          => 'button_group',
			'choices'       => array(
				'top_left'      => __( '↖', 'tempo' ),
				'top_center'    => __( '↑', 'tempo' ),
				'top_right'     => __( '↗', 'tempo' ),
				'middle_left'   => __( '←', 'tempo' ),
				'middle_center' => __( '•', 'tempo' ),
				'middle_right'  => __( '→', 'tempo' ),
				'bottom_left'   => __( '↙', 'tempo' ),
				'bottom_center' => __( '↓', 'tempo' ),
				'bottom_right'  => __( '↘', 'tempo' ),
			),
			'default_value' => 'middle_center',
			'wrapper'       => array(
				'class' => 'tempo-placement-field',
			),
		),
		tempo_tab_field( 'cta_banner', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'   => 'field_tempo_cta_banner_content',
			'name'  => 'content',
			'label' => __( 'Content', 'tempo' ),
			'type'  => 'wysiwyg',
		),
		tempo_tab_field( 'cta_banner', 'media', __( 'Media', 'tempo' ) ),
		tempo_image_crop_field( 'cta_banner', 'background_image', __( 'Background Image', 'tempo' ), 16 / 9 ),
	),
);
