<?php
/**
 * ACF flexible-content layout for the List Content component.
 *
 * A centered section heading over one card: a full-width card heading
 * (a short keyphrase-colored label), an intro row (two WYSIWYGs side
 * by side) and then a numbered list of rows, each a
 * large title, a short description and an arrow. A row with a link
 * becomes one big click target; its arrow nudges right on hover.
 * Rows are numbered automatically (01, 02, ...) from their order.
 *
 * Tabs: Options, Content (heading, card heading + intro row), Items.
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_list_content',
	'name'       => 'list-content',
	'label'      => __( 'List Content', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'list_content', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'list_content', array( 'default_value' => 'accent' ) ),
		tempo_tab_field( 'list_content', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_list_content_heading',
			'name'         => 'heading',
			'label'        => __( 'Heading', 'tempo' ),
			'instructions' => __( 'Centered above the card.', 'tempo' ),
			'type'         => 'wysiwyg',
		),
		array_merge(
			tempo_heading_tag_field( 'list_content', 'h3', 'card_heading_tag' ),
			array( 'label' => __( 'Card Heading Level', 'tempo' ) )
		),
		array(
			'key'          => 'field_tempo_list_content_card_heading',
			'name'         => 'card_heading',
			'label'        => __( 'Card Heading', 'tempo' ),
			'instructions' => __( 'Short label across the top of the card, above both intro columns.', 'tempo' ),
			'type'         => 'text',
			'wrapper'      => array( 'width' => '60' ),
		),
		array(
			'key'   => 'field_tempo_list_content_intro_left',
			'name'  => 'intro_left',
			'label' => __( 'Intro Left', 'tempo' ),
			'type'  => 'wysiwyg',
		),
		array(
			'key'   => 'field_tempo_list_content_intro_right',
			'name'  => 'intro_right',
			'label' => __( 'Intro Right', 'tempo' ),
			'type'  => 'wysiwyg',
		),
		tempo_tab_field( 'list_content', 'items', __( 'Items', 'tempo' ) ),
		array_merge(
			tempo_heading_tag_field( 'list_content', 'h3', 'item_heading_tag' ),
			array(
				'label'        => __( 'Item Heading Level', 'tempo' ),
				// Alone on its row: the item Heading it sets is inside the repeater below.
				'wrapper'      => array(),
				'instructions' => __( 'The heading level used for every item\'s Heading below. This doesn\'t change how the headings look.', 'tempo' ),
			)
		),
		array(
			'key'          => 'field_tempo_list_content_items',
			'name'         => 'items',
			'label'        => __( 'Items', 'tempo' ),
			'instructions' => __( 'Numbered automatically in this order.', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Item', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'          => 'field_tempo_list_content_item_heading',
					'name'         => 'heading',
					'label'        => __( 'Heading', 'tempo' ),
					'instructions' => __( 'Press Enter where the heading should break to a new line.', 'tempo' ),
					'type'         => 'textarea',
					'rows'         => 2,
					'new_lines'    => '',
				),
				array(
					'key'   => 'field_tempo_list_content_item_description',
					'name'  => 'description',
					'label' => __( 'Description', 'tempo' ),
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'           => 'field_tempo_list_content_item_link',
					'name'          => 'link',
					'label'         => __( 'Link', 'tempo' ),
					'instructions'  => __( 'Where the whole row links to. Without one the row has no arrow.', 'tempo' ),
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
		),
	),
);
