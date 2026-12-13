<?php
/**
 * ACF flexible-content layout for the Home Hero component.
 *
 * Front-page hero: one WYSIWYG for all the copy (eyebrow, headline,
 * body, CTA buttons via the editor's Formats dropdown) beside a
 * transparent cutout image, over the topographic-lines background.
 *
 * Tabs: Options (Style), Content, Media.
 */
return array(
	'key'        => 'layout_tempo_home_hero',
	'name'       => 'home-hero',
	'label'      => __( 'Home Hero', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'home_hero', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'home_hero' ),
		tempo_tab_field( 'home_hero', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_home_hero_content',
			'name'         => 'content',
			'label'        => __( 'Content', 'tempo' ),
			'type'         => 'wysiwyg',
			'instructions' => __( 'Use Heading 1 for the main headline. Apply button styles to links via the Formats dropdown.', 'tempo' ),
		),
		tempo_tab_field( 'home_hero', 'media', __( 'Media', 'tempo' ) ),
		array(
			'key'           => 'field_tempo_home_hero_image',
			'name'          => 'image',
			'label'         => __( 'Cutout Image', 'tempo' ),
			'type'          => 'image',
			'return_format' => 'id',
			'mime_types'    => 'png,webp',
			'instructions'  => __( 'A transparent PNG/WebP cutout. It sits flush with the bottom edge of the section.', 'tempo' ),
		),
	),
);
