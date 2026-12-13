<?php
/**
 * ACF flexible-content layout for the Text Block component.
 *
 * Tabs: Options (Style, Width, Alignment), Content.
 */
return array(
	'key'        => 'layout_tempo_text_block',
	'name'       => 'text-block',
	'label'      => __( 'Text Block', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'text_block', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'text_block' ),
		array(
			'key'           => 'field_tempo_text_block_width',
			'name'          => 'width',
			'label'         => __( 'Width', 'tempo' ),
			'type'          => 'select',
			'choices'       => array(
				'narrow' => __( 'Narrow', 'tempo' ),
				'normal' => __( 'Normal', 'tempo' ),
				'wide'   => __( 'Wide', 'tempo' ),
			),
			'default_value' => 'normal',
		),
		array(
			'key'           => 'field_tempo_text_block_alignment',
			'name'          => 'alignment',
			'label'         => __( 'Alignment', 'tempo' ),
			'type'          => 'select',
			'choices'       => array(
				'left'   => __( 'Left', 'tempo' ),
				'center' => __( 'Center', 'tempo' ),
			),
			'default_value' => 'left',
		),
		tempo_tab_field( 'text_block', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'   => 'field_tempo_text_block_content',
			'name'  => 'content',
			'label' => __( 'Content', 'tempo' ),
			'type'  => 'wysiwyg',
		),
	),
);
