<?php
/**
 * ACF flexible-content layout for the Vertical Marquee component.
 *
 * Left: a list of short lines that steps upward one line at a time
 * through a fixed outlined "current" row, pausing on each. Right: a
 * photo with topo lines over it and a WYSIWYG card on top.
 *
 * Two scope pickers: Style for the section (the marquee side) and Card
 * Style for the card, so the card always contrasts with what's behind it.
 *
 * Tabs: Options (both pickers), Content (the card), Marquee (the
 * lines), Media.
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_vertical_marquee',
	'name'       => 'vertical-marquee',
	'label'      => __( 'Vertical Marquee', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'vertical_marquee', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'vertical_marquee', array( 'default_value' => 'dark' ) ),
		tempo_style_field(
			'vertical_marquee',
			array(
				'name'          => 'card_style',
				'label'         => __( 'Card Style', 'tempo' ),
				'instructions'  => __( 'Color theme for the card over the photo.', 'tempo' ),
				'default_value' => 'light',
			)
		),
		tempo_tab_field( 'vertical_marquee', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'     => 'field_tempo_vertical_marquee_content',
			'name'    => 'content',
			'label'   => __( 'Card Content', 'tempo' ),
			'type'    => 'wysiwyg',
			// The editor previews in the card's colors, not the section's
			// (assets/js/admin/fields.js).
			'wrapper' => array( 'class' => 'tempo-scope-from-card_style' ),
		),
		tempo_tab_field( 'vertical_marquee', 'marquee', __( 'Marquee', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_vertical_marquee_items',
			'name'         => 'items',
			'label'        => __( 'Marquee Lines', 'tempo' ),
			'instructions' => __( 'Short lines that scroll past one at a time, in this order, looping.', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Line', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'   => 'field_tempo_vertical_marquee_item_text',
					'name'  => 'text',
					'label' => __( 'Text', 'tempo' ),
					'type'  => 'text',
				),
			),
		),
		tempo_tab_field( 'vertical_marquee', 'media', __( 'Media', 'tempo' ) ),
		array(
			'key'           => 'field_tempo_vertical_marquee_image',
			'name'          => 'image',
			'label'         => __( 'Background Image', 'tempo' ),
			'instructions'  => __( 'Fills the right half behind the card.', 'tempo' ),
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
		),
	),
);
