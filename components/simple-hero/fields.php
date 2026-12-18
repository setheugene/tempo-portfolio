<?php
/**
 * ACF flexible-content layout for the Simple Hero component.
 *
 * A short, centered page-intro band (Figma node 2235:1655): eyebrow,
 * headline and intro copy, all in one WYSIWYG.
 *
 * Background picks between a flat scope color (Style) and a photo
 * under a fixed black overlay (Background Image); ACF conditional
 * logic shows only the fields for the chosen one. With an image the
 * copy always renders in the dark scope (white) so it stays legible on
 * the overlay.
 *
 * Tabs: Options (Background, then Style or Background Image), Content.
 * The image sits in Options rather than its own Media tab, so the
 * field the Background choice reveals appears right under it.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_simple_hero',
	'name'       => 'simple-hero',
	'label'      => __( 'Simple Hero', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'simple_hero', 'options', __( 'Options', 'tempo' ) ),
		array(
			'key'           => 'field_tempo_simple_hero_background_type',
			'name'          => 'background_type',
			'label'         => __( 'Background', 'tempo' ),
			'type'          => 'select',
			'choices'       => array(
				'color' => __( 'Color', 'tempo' ),
				'image' => __( 'Image', 'tempo' ),
			),
			'default_value' => 'color',
		),
		array_merge(
			tempo_style_field(
				'simple_hero',
				array( 'default_value' => 'dark' )
			),
			array(
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_tempo_simple_hero_background_type',
							'operator' => '==',
							'value'    => 'color',
						),
					),
				),
			)
		),
		array_merge(
			tempo_image_crop_field( 'simple_hero', 'background_image', __( 'Background Image', 'tempo' ), 3 ),
			array(
				'instructions'      => __( 'Shown under a dark overlay; the text switches to white.', 'tempo' ),
				'conditional_logic' => array(
					array(
						array(
							'field'    => 'field_tempo_simple_hero_background_type',
							'operator' => '==',
							'value'    => 'image',
						),
					),
				),
			)
		),
		tempo_tab_field( 'simple_hero', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'   => 'field_tempo_simple_hero_content',
			'name'  => 'content',
			'label' => __( 'Content', 'tempo' ),
			'type'  => 'wysiwyg',
		),
	),
);
