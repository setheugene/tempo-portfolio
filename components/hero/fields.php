<?php
/**
 * ACF flexible-content layout for the Hero component.
 *
 * Headline, copy and button(s) are one WYSIWYG. The text always sits on
 * the dark photo overlay (or a dark fallback), so the editor previews in
 * the dark scope.
 *
 * Tabs: Options (Alignment), Content, Media.
 */
return array(
	'key'        => 'layout_tempo_hero',
	'name'       => 'hero',
	'label'      => __( 'Hero', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'hero', 'options', __( 'Options', 'tempo' ) ),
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
		tempo_tab_field( 'hero', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_hero_content',
			'name'         => 'content',
			'label'        => __( 'Content', 'tempo' ),
			'type'         => 'wysiwyg',
			'media_upload' => 0,
			'wrapper'      => array( 'class' => 'tempo-scope-fixed-dark' ),
		),
		tempo_tab_field( 'hero', 'media', __( 'Media', 'tempo' ) ),
		array(
			'key'           => 'field_tempo_hero_background_image',
			'name'          => 'background_image',
			'label'         => __( 'Background Image', 'tempo' ),
			'type'          => 'image',
			'return_format' => 'id',
		),
	),
);
