<?php
/**
 * Related Posts: picking the posts, shared by the Related Posts
 * component (components/related-posts/) and the single post template
 * (single.php). Both render through template-parts/related-posts.php.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post IDs for a Related Posts row, in display order.
 *
 * Sources:
 *   'recent'    The most recent posts.
 *   'category'  The most recent in one category ($opts['category']);
 *               the most recent overall when no category is given.
 *   'manual'    $opts['posts'] as given (unpublished ones drop out when
 *               the row renders).
 *   'related'   The most recent posts sharing a category with
 *               $opts['post_id'], topped up with the most recent posts
 *               overall when there are fewer than $opts['count'].
 *
 * The post being read ($opts['post_id'], default: the current single
 * post) is never included by the query-based sources.
 *
 * @param string $source One of the sources above.
 * @param array  $opts   'count' (default 6, max 12), 'category' (term ID),
 *                       'posts' (IDs), 'post_id'.
 * @return int[]
 */
function tempo_get_related_post_ids( string $source, array $opts = array() ): array {
	if ( 'manual' === $source ) {
		return array_values( array_filter( array_map( 'absint', (array) ( $opts['posts'] ?? array() ) ) ) );
	}

	$count   = isset( $opts['count'] ) ? (int) $opts['count'] : 6;
	$count   = $count > 0 ? min( $count, 12 ) : 6;
	$post_id = isset( $opts['post_id'] ) ? (int) $opts['post_id'] : ( is_singular( 'post' ) ? get_queried_object_id() : 0 );
	$exclude = $post_id ? array( $post_id ) : array();

	$base = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
	);

	$ids = array();

	if ( 'related' === $source && $post_id ) {
		$categories = wp_get_post_categories( $post_id );

		if ( $categories ) {
			$ids = get_posts(
				$base + array(
					'category__in'   => $categories,
					'post__not_in'   => $exclude, // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- one or a few IDs.
					'posts_per_page' => $count,
				)
			);
		}
	} elseif ( 'category' === $source && ! empty( $opts['category'] ) ) {
		$ids = get_posts(
			$base + array(
				'cat'            => absint( $opts['category'] ),
				'post__not_in'   => $exclude, // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- one ID.
				'posts_per_page' => $count,
			)
		);
	}

	// Fill with the most recent posts: all of 'recent' and of a
	// category-less 'category', and the top-up for 'related'. A chosen
	// category with too few posts stays short; it's never padded out.
	$fill = 'related' === $source || 'recent' === $source || ( 'category' === $source && empty( $opts['category'] ) );

	if ( $fill && count( $ids ) < $count ) {
		$ids = array_merge(
			$ids,
			get_posts(
				$base + array(
					'post__not_in'   => array_merge( $exclude, $ids ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- at most 13 IDs.
					'posts_per_page' => $count - count( $ids ),
				)
			)
		);
	}

	return array_map( 'intval', $ids );
}
