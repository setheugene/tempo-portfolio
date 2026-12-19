<?php
/**
 * Render for the Related Posts component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field() is available directly. Reads the fields, picks the
 * posts (inc/related-posts.php) and hands both to
 * template-parts/related-posts.php, which single.php shares. No posts
 * (none published, an empty category, nothing picked): nothing renders,
 * since a heading alone isn't worth a section.
 */

$source = get_sub_field( 'source' );

get_template_part(
	'template-parts/related-posts',
	null,
	array(
		'post_ids'    => tempo_get_related_post_ids(
			in_array( $source, array( 'recent', 'category', 'manual' ), true ) ? $source : 'recent',
			array(
				'count'    => get_sub_field( 'count' ),
				'category' => get_sub_field( 'category' ),
				'posts'    => get_sub_field( 'posts' ),
			)
		),
		'heading'     => get_sub_field( 'heading' ),
		'heading_tag' => get_sub_field( 'heading_tag' ),
		'style'       => get_sub_field( 'style' ),
	)
);
