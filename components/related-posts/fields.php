<?php
/**
 * ACF flexible-content layout for the Related Posts component.
 *
 * A heading with prev/next arrows above a horizontally scrolling row of
 * post cards (template-parts/post-card.php). The posts come from one of
 * three sources: the most recent posts, the most recent in a category,
 * or posts picked by hand.
 *
 * Tabs: Options (Style, Posts source + its settings), Content (Heading,
 * Heading tag).
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */

// Light or accent only: the cards are always dark (post-card.php), so a
// dark section would leave them with no edge.
$tempo_related_posts_style = tempo_style_field( 'related_posts' );
unset( $tempo_related_posts_style['choices']['dark'] );

return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_related_posts',
	'name'       => 'related-posts',
	'label'      => __( 'Related Posts', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'related_posts', 'options', __( 'Options', 'tempo' ) ),
		$tempo_related_posts_style,
		array(
			'key'           => 'field_tempo_related_posts_source',
			'name'          => 'source',
			'label'         => __( 'Posts', 'tempo' ),
			'instructions'  => __( 'On a post page, that post is left out of Most recent and Category.', 'tempo' ),
			'type'          => 'button_group',
			'choices'       => array(
				'recent'   => __( 'Most recent', 'tempo' ),
				'category' => __( 'Category', 'tempo' ),
				'manual'   => __( 'Choose posts', 'tempo' ),
			),
			'default_value' => 'recent',
		),
		array(
			'key'               => 'field_tempo_related_posts_category',
			'name'              => 'category',
			'label'             => __( 'Category', 'tempo' ),
			'type'              => 'taxonomy',
			'taxonomy'          => 'category',
			'field_type'        => 'select',
			'allow_null'        => 1,
			'add_term'          => 0,
			'save_terms'        => 0,
			'load_terms'        => 0,
			'return_format'     => 'id',
			'conditional_logic' => array(
				array(
					array(
						'field'    => 'field_tempo_related_posts_source',
						'operator' => '==',
						'value'    => 'category',
					),
				),
			),
		),
		array(
			'key'               => 'field_tempo_related_posts_posts',
			'name'              => 'posts',
			'label'             => __( 'Posts', 'tempo' ),
			'instructions'      => __( 'Shown in this order.', 'tempo' ),
			'type'              => 'relationship',
			'post_type'         => array( 'post' ),
			'post_status'       => array( 'publish' ),
			'filters'           => array( 'search', 'taxonomy' ),
			'return_format'     => 'id',
			'max'               => 12,
			'conditional_logic' => array(
				array(
					array(
						'field'    => 'field_tempo_related_posts_source',
						'operator' => '==',
						'value'    => 'manual',
					),
				),
			),
		),
		array(
			'key'               => 'field_tempo_related_posts_count',
			'name'              => 'count',
			'label'             => __( 'Number of posts', 'tempo' ),
			'type'              => 'number',
			'default_value'     => 6,
			'min'               => 1,
			'max'               => 12,
			'step'              => 1,
			'conditional_logic' => array(
				array(
					array(
						'field'    => 'field_tempo_related_posts_source',
						'operator' => '!=',
						'value'    => 'manual',
					),
				),
			),
		),
		tempo_tab_field( 'related_posts', 'content', __( 'Content', 'tempo' ) ),
		tempo_heading_tag_field( 'related_posts', 'h2' ),
		array(
			'key'     => 'field_tempo_related_posts_heading',
			'name'    => 'heading',
			'label'   => __( 'Heading', 'tempo' ),
			'type'    => 'text',
			'wrapper' => array( 'width' => '60' ),
		),
	),
);
