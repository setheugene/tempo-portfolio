<?php
/**
 * ACF flexible-content layout for the Left Right component.
 *
 * Tabs: Options (Style, Image Position), Content, Media.
 */
return array(
	'key'        => 'layout_tempo_image_text',
	'name'       => 'image-text',
	'label'      => __( 'Left Right', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'image_text', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'image_text' ),
		array(
			'key'           => 'field_tempo_image_text_image_position',
			'name'          => 'image_position',
			'label'         => __( 'Image Position', 'tempo' ),
			'type'          => 'select',
			'choices'       => array(
				'left'  => __( 'Left', 'tempo' ),
				'right' => __( 'Right', 'tempo' ),
			),
			'default_value' => 'left',
		),
		tempo_tab_field( 'image_text', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'   => 'field_tempo_image_text_headline',
			'name'  => 'headline',
			'label' => __( 'Headline', 'tempo' ),
			'type'  => 'text',
		),
		array(
			'key'   => 'field_tempo_image_text_content',
			'name'  => 'content',
			'label' => __( 'Content', 'tempo' ),
			'type'  => 'wysiwyg',
		),
		tempo_tab_field( 'image_text', 'media', __( 'Media', 'tempo' ) ),
		array(
			'key'           => 'field_tempo_image_text_image',
			'name'          => 'image',
			'label'         => __( 'Image', 'tempo' ),
			'type'          => 'image',
			'return_format' => 'id',
		),
	),
);
