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
