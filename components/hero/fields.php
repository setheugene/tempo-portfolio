<?php
/**
 * ACF flexible-content layout for the Hero component.
 */
return array(
	'key'        => 'layout_tempo_hero',
	'name'       => 'hero',
	'label'      => __( 'Hero', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		array(
			'key'      => 'field_tempo_hero_headline',
			'name'     => 'headline',
			'label'    => __( 'Headline', 'tempo' ),
			'type'     => 'text',
			'required' => 1,
		),
		array(
			'key'   => 'field_tempo_hero_subheadline',
			'name'  => 'subheadline',
			'label' => __( 'Subheadline', 'tempo' ),
			'type'  => 'textarea',
			'rows'  => 2,
		),
		array(
			'key'           => 'field_tempo_hero_background_image',
			'name'          => 'background_image',
			'label'         => __( 'Background Image', 'tempo' ),
			'type'          => 'image',
			'return_format' => 'id',
		),
		array(
			'key'           => 'field_tempo_hero_alignment',
			'name'          => 'alignment',
			'label'         => __( 'Alignment', 'tempo' ),
			'type'          => 'select',
			'choices'       => array(
				'left'   => __( 'Left', 'tempo' ),
				'center' => __( 'Center', 'tempo' ),
				'right'  => __( 'Right', 'tempo' ),
			),
			'default_value' => 'center',
		),
		array(
			'key'   => 'field_tempo_hero_cta_text',
			'name'  => 'cta_text',
			'label' => __( 'CTA Text', 'tempo' ),
			'type'  => 'text',
		),
		array(
			'key'   => 'field_tempo_hero_cta_url',
			'name'  => 'cta_url',
			'label' => __( 'CTA URL', 'tempo' ),
			'type'  => 'url',
		),
	),
);
