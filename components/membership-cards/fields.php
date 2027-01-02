<?php
/**
 * ACF flexible-content layout for the Membership Cards component.
 *
 * A centered heading over any number of pricing/membership cards,
 * three to a row from lg (two from md), each with a title, an optional
 * pill badge, a price, a features WYSIWYG (Formats -> List Style ->
 * Checkmark List gives the check icons) and a full-width button pinned
 * to the bottom of the card.
 *
 * One scope picker: Style sets the section, and the cards always take
 * the contrasting scope (tempo_contrast_scope(): light/accent sections
 * get dark cards, dark sections get light cards), so there's no
 * separate Card Style picker.
 *
 * Tabs: Options, Content (section heading), Cards.
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_membership_cards',
	'name'       => 'membership-cards',
	'label'      => __( 'Membership Cards', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'membership_cards', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field(
			'membership_cards',
			array( 'instructions' => __( 'Color theme for this section. Cards are dark on a light or accent section, and light on a dark one.', 'tempo' ) )
		),
		tempo_tab_field( 'membership_cards', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_membership_cards_heading',
			'name'         => 'heading',
			'label'        => __( 'Heading', 'tempo' ),
			'instructions' => __( 'Centered above the cards.', 'tempo' ),
			'type'         => 'wysiwyg',
			'media_upload' => 0,
		),
		tempo_tab_field( 'membership_cards', 'cards', __( 'Cards', 'tempo' ) ),
		array_merge(
			tempo_heading_tag_field( 'membership_cards', 'h3', 'card_title_tag' ),
			array(
				'label'        => __( 'Card Title Level', 'tempo' ),
				// Alone on its row: the Title it sets is inside the repeater below.
				'wrapper'      => array(),
				'instructions' => __( 'The heading level used for every card\'s Title below. This doesn\'t change how the titles look.', 'tempo' ),
			)
		),
		array(
			'key'          => 'field_tempo_membership_cards_cards',
			'name'         => 'cards',
			'label'        => __( 'Cards', 'tempo' ),
			'instructions' => __( 'Three per row on desktop. Add as many as you need; extra cards start a new row.', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Card', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'     => 'field_tempo_membership_cards_card_title',
					'name'    => 'title',
					'label'   => __( 'Title', 'tempo' ),
					'type'    => 'text',
					'wrapper' => array( 'width' => '60' ),
				),
				array(
					'key'          => 'field_tempo_membership_cards_card_badge',
					'name'         => 'badge',
					'label'        => __( 'Badge', 'tempo' ),
					'instructions' => __( 'Short pill label beside the title, e.g. "Premium".', 'tempo' ),
					'type'         => 'text',
					'wrapper'      => array( 'width' => '40' ),
				),
				array(
					'key'          => 'field_tempo_membership_cards_card_price',
					'name'         => 'price',
					'label'        => __( 'Price', 'tempo' ),
					'instructions' => __( 'Shown large, e.g. "$49.99".', 'tempo' ),
					'type'         => 'text',
				),
				array(
					'key'          => 'field_tempo_membership_cards_card_features',
					'name'         => 'features',
					'label'        => __( 'Features', 'tempo' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
					'wrapper'      => array( 'class' => 'tempo-scope-contrast' ),
				),
				array(
					'key'           => 'field_tempo_membership_cards_card_button',
					'name'          => 'button',
					'label'         => __( 'Button', 'tempo' ),
					'instructions'  => __( 'Full-width button at the bottom of the card.', 'tempo' ),
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
		),
	),
);
