<?php
/**
 * ACF flexible-content layout for the Scrolling Cards component.
 *
 * An intro card that sticks below the nav on the left, sized to the
 * viewport, while a column of WYSIWYG cards scrolls past on the right
 * (e.g. a resume: one card per role, plus a skills card). The intro
 * card is a WYSIWYG plus a separate download button (text + file
 * fields), because the button sits at the very bottom of the card,
 * apart from the copy.
 *
 * Two scope pickers: Style for the section (topo-lines background) and
 * Card Style for every card inside it, so cards always contrast with
 * the section behind them.
 *
 * Tabs: Options (both pickers), Content (intro card), Cards.
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_scrolling_cards',
	'name'       => 'scrolling-cards',
	'label'      => __( 'Scrolling Cards', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'scrolling_cards', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'scrolling_cards' ),
		tempo_style_field(
			'scrolling_cards',
			array(
				'name'          => 'card_style',
				'label'         => __( 'Card Style', 'tempo' ),
				'instructions'  => __( 'Color theme for the cards. Pick one that contrasts with the section Style.', 'tempo' ),
				'default_value' => 'dark',
			)
		),
		tempo_tab_field( 'scrolling_cards', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'     => 'field_tempo_scrolling_cards_content',
			'name'    => 'content',
			'label'   => __( 'Sticky Card Content', 'tempo' ),
			'type'    => 'wysiwyg',
			// The editor previews in the card's colors, not the section's
			// (assets/js/admin/fields.js).
			'wrapper' => array( 'class' => 'tempo-scope-from-card_style' ),
		),
		array(
			'key'          => 'field_tempo_scrolling_cards_button_text',
			'name'         => 'button_text',
			'label'        => __( 'Download Button Text', 'tempo' ),
			'type'         => 'text',
			'instructions' => __( 'Sits at the very bottom of the sticky card.', 'tempo' ),
		),
		array(
			'key'           => 'field_tempo_scrolling_cards_button_file',
			'name'          => 'button_file',
			'label'         => __( 'Download File', 'tempo' ),
			'type'          => 'file',
			'return_format' => 'array',
			'instructions'  => __( 'Clicking the button downloads this file.', 'tempo' ),
		),
		tempo_tab_field( 'scrolling_cards', 'cards', __( 'Cards', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_scrolling_cards_cards',
			'name'         => 'cards',
			'label'        => __( 'Cards', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Card', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'          => 'field_tempo_scrolling_cards_card_content',
					'name'         => 'content',
					'label'        => __( 'Content', 'tempo' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
					// The editor previews in the card's colors, not the
					// section's (assets/js/admin/fields.js).
					'wrapper'      => array( 'class' => 'tempo-scope-from-card_style' ),
				),
			),
		),
	),
);
