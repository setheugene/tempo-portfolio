<?php
/**
 * ACF flexible-content layout for the Card Content component.
 *
 * An intro card that sticks below the nav on the left while a
 * staggered list of numbered step cards scrolls past on the right,
 * followed by a full-width CTA bar. Steps are numbered automatically
 * (01., 02., ...) from their order, so there's no number field.
 *
 * Two scope pickers: Style for the section (topo-lines background) and
 * Card Style for every card inside it, so cards always contrast with
 * the section behind them.
 *
 * The intro card, the CTA bar and each step card are one WYSIWYG
 * apiece, all previewed in the Card Style scope they render on.
 *
 * Tabs: Options (both pickers), Content (intro card + CTA bar), Cards.
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_card_content',
	'name'       => 'card-content',
	'label'      => __( 'Card Content', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'card_content', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'card_content', array( 'default_value' => 'accent' ) ),
		tempo_style_field(
			'card_content',
			array(
				'name'          => 'card_style',
				'label'         => __( 'Card Style', 'tempo' ),
				'instructions'  => __( 'Color theme for the cards. Pick one that contrasts with the section Style.', 'tempo' ),
				'default_value' => 'dark',
			)
		),
		tempo_tab_field( 'card_content', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_card_content_content',
			'name'         => 'content',
			'label'        => __( 'Intro', 'tempo' ),
			'type'         => 'wysiwyg',
			'instructions' => __( 'Shown in the sticky intro card.', 'tempo' ),
			'media_upload' => 0,
			'wrapper'      => array( 'class' => 'tempo-scope-from-card_style' ),
		),
		array(
			'key'          => 'field_tempo_card_content_cta_content',
			'name'         => 'cta_content',
			'label'        => __( 'CTA Bar', 'tempo' ),
			'type'         => 'wysiwyg',
			'instructions' => __( 'The full-width bar under the cards. From tablet width up, a button at the very end sits to the right of the text.', 'tempo' ),
			'media_upload' => 0,
			'wrapper'      => array( 'class' => 'tempo-scope-from-card_style' ),
		),
		tempo_tab_field( 'card_content', 'cards', __( 'Cards', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_card_content_steps',
			'name'         => 'steps',
			'label'        => __( 'Cards', 'tempo' ),
			'instructions' => __( 'Numbered automatically in this order.', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Card', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'          => 'field_tempo_card_content_step_content',
					'name'         => 'content',
					'label'        => __( 'Content', 'tempo' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
					'wrapper'      => array( 'class' => 'tempo-scope-from-card_style' ),
				),
			),
		),
	),
);
