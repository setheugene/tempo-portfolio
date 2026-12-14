<?php
/**
 * ACF flexible-content layout for the Full Screen Left Right component.
 *
 * Edge-to-edge two-column section: one WYSIWYG for all the copy
 * (eyebrow, headline, body, buttons via the editor's Formats dropdown)
 * in one half, and an image filling the other half to the viewport
 * edge and the section's top and bottom edges.
 *
 * Tabs: Options (Style, Image Position), Content, Media.
 */
return array(
	'key'        => 'layout_tempo_full_screen_left_right',
	'name'       => 'full-screen-left-right',
	'label'      => __( 'Full Screen Left Right', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'full_screen_left_right', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'full_screen_left_right' ),
		array(
			'key'           => 'field_tempo_full_screen_left_right_image_position',
			'name'          => 'image_position',
			'label'         => __( 'Image Position', 'tempo' ),
			'instructions'  => __( 'Which half of the section the image fills. On mobile the image always sits below the content.', 'tempo' ),
			'type'          => 'button_group',
			'choices'       => array(
				'left'  => __( 'Left', 'tempo' ),
				'right' => __( 'Right', 'tempo' ),
			),
			'default_value' => 'right',
		),
		tempo_tab_field( 'full_screen_left_right', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'   => 'field_tempo_full_screen_left_right_content',
			'name'  => 'content',
			'label' => __( 'Content', 'tempo' ),
			'type'  => 'wysiwyg',
		),
		tempo_tab_field( 'full_screen_left_right', 'media', __( 'Media', 'tempo' ) ),
		tempo_image_crop_field( 'full_screen_left_right', 'image', __( 'Image', 'tempo' ), 16 / 9 ),
	),
);
