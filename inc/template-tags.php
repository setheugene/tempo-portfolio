<?php
/**
 * Template tags used across multiple template files.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Output "Posted on [date] by [author]" for the current post.
 */
function tempo_posted_on(): void {
	$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
	$time_string = sprintf(
		$time_string,
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);

	printf(
		/* translators: 1: post date, 2: post author */
		esc_html__( 'Posted on %1$s by %2$s', 'tempo' ),
		$time_string, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		esc_html( get_the_author() )
	);
}

/**
 * The display name of whichever menu is currently assigned to a nav
 * menu location, e.g. for use as a column heading. Falls back if
 * nothing is assigned yet.
 *
 * @param string $location Registered nav menu location key.
 * @param string $fallback Fallback label when no menu is assigned.
 */
function tempo_get_nav_menu_name( string $location, string $fallback = '' ): string {
	$locations = get_nav_menu_locations();

	if ( empty( $locations[ $location ] ) ) {
		return $fallback;
	}

	$menu = wp_get_nav_menu_object( $locations[ $location ] );

	return $menu ? $menu->name : $fallback;
}

/**
 * A footer link column's heading: the assigned menu's Column Heading
 * field (inc/navigation.php, group_tempo_nav_footer_menu) if set,
 * otherwise the menu's name, otherwise $fallback.
 *
 * @param string $location Footer nav menu location key (footer_1, footer_2).
 * @param string $fallback Fallback label when no menu is assigned.
 */
function tempo_get_footer_menu_heading( string $location, string $fallback = '' ): string {
	$locations = get_nav_menu_locations();

	if ( ! empty( $locations[ $location ] ) && function_exists( 'get_field' ) ) {
		$heading = get_field( 'footer_heading', 'term_' . $locations[ $location ] );

		if ( is_string( $heading ) && '' !== trim( $heading ) ) {
			return $heading;
		}
	}

	return tempo_get_nav_menu_name( $location, $fallback );
}

/**
 * The page numbers a pagination bar shows, with null marking a "…" gap.
 *
 * Always the first and last $end_size pages, plus $mid_size either
 * side of the current one (Figma: "1 2 3 … 8 9 10" on page 1 of 10).
 * A gap of a single page shows that page instead of a "…" that would
 * take the same room.
 *
 * @param int $current  Current page, 1-based.
 * @param int $total    Total pages.
 * @param int $end_size Pages always shown at each end.
 * @param int $mid_size Pages shown either side of the current one.
 * @return array<int|null>
 */
function tempo_get_pagination_pages( int $current, int $total, int $end_size = 3, int $mid_size = 1 ): array {
	$shown = array();

	for ( $page = 1; $page <= $total; $page++ ) {
		if ( $page <= $end_size || $page > $total - $end_size || abs( $page - $current ) <= $mid_size ) {
			$shown[] = $page;
		}
	}

	$pages    = array();
	$previous = 0;

	foreach ( $shown as $page ) {
		if ( 2 === $page - $previous ) {
			$pages[] = $page - 1;
		} elseif ( $page - $previous > 2 ) {
			$pages[] = null;
		}

		$pages[]  = $page;
		$previous = $page;
	}

	return $pages;
}
