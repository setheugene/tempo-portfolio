<?php
/**
 * ACF flexible-content layout for the Image Stack component.
 *
 * A WYSIWYG content card beside a loose, fanned-out stack of photos
 * that visitors can drag around to see the ones underneath.
 *
 * Two scope pickers: Style for the section and Card Style for the
 * content card, so the card always contrasts with what's behind it.
 *
 * Tabs: Options (both pickers), Content (the card), Media (the photos).
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_image_stack',
	'name'       => 'image-stack',
	'label'      => __( 'Image Stack', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'image_stack', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'image_stack', array( 'default_value' => 'accent' ) ),
		tempo_style_field(
			'image_stack',
			array(
				'name'          => 'card_style',
				'label'         => __( 'Card Style', 'tempo' ),
				'instructions'  => __( 'Color theme for the content card. Pick one that contrasts with the section Style.', 'tempo' ),
				'default_value' => 'dark',
			)
		),
		tempo_tab_field( 'image_stack', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'     => 'field_tempo_image_stack_content',
			'name'    => 'content',
			'label'   => __( 'Card Content', 'tempo' ),
			'type'    => 'wysiwyg',
			// The editor previews in the card's colors, not the section's
			// (assets/js/admin/fields.js).
			'wrapper' => array( 'class' => 'tempo-scope-from-card_style' ),
		),
		tempo_tab_field( 'image_stack', 'media', __( 'Media', 'tempo' ) ),
		array(
			'key'           => 'field_tempo_image_stack_images',
			'name'          => 'images',
			'label'         => __( 'Photos', 'tempo' ),
			'instructions'  => __( 'The first photo sits on top of the stack. Around 4–8 works best.', 'tempo' ),
			'type'          => 'gallery',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'mime_types'    => 'jpg, jpeg, png, webp, avif',
		),
	),
);
