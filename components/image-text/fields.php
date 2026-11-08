<?php
/**
 * ACF flexible-content layout for the Left Right component.
 *
 * Edit the sub_fields below to match what this component needs, then
 * prefix every field key with field_tempo_image_text_ to
 * avoid key collisions with other components.
 *
 * While you're still building this component, keep '_draft' => true
 * below so it doesn't appear in the client's "Add Component" picker.
 * Remove that line when it's ready to ship.
 */
return array(
	'key'        => 'layout_tempo_image_text',
	'name'       => 'image-text',
	'label'      => __( 'Left Right', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_style_field( 'image_text' ),
		array(
			'key'           => 'field_tempo_image_text_image',
			'name'          => 'image',
			'label'         => __( 'Image', 'tempo' ),
			'type'          => 'image',
			'return_format' => 'id',
		),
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
	),
);
