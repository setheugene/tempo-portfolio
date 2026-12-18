<?php
/**
 * Comments are switched off site-wide. This theme has no comments
 * template and doesn't use them anywhere, so this closes every way in:
 * the front end, the comment feeds, the REST API and the admin screens.
 *
 * Existing comments stay in the database untouched; they're just never
 * shown or counted. Pingbacks are already off with XML-RPC
 * (inc/security.php).
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Drop comment and trackback support from every post type. This also
 * removes the Discussion panel and the Comments column in the admin.
 */
function tempo_remove_comment_support(): void {
	foreach ( get_post_types() as $post_type ) {
		remove_post_type_support( $post_type, 'comments' );
		remove_post_type_support( $post_type, 'trackbacks' );
	}
}
add_action( 'init', 'tempo_remove_comment_support', 100 );

// Closed everywhere, even on posts whose own setting is still "open".
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

// Hide existing comments and their counts.
add_filter( 'comments_array', '__return_empty_array', 20 );
add_filter( 'get_comments_number', '__return_zero', 20 );

// No comment feeds: drop the <head> link and 404 a direct request.
add_filter( 'feed_links_show_comments_feed', '__return_false' );

/**
 * 404 comment feeds (/comments/feed/, /<post>/feed/).
 */
function tempo_disable_comment_feeds(): void {
	if ( is_comment_feed() ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}
add_action( 'template_redirect', 'tempo_disable_comment_feeds', 1 );

/**
 * Remove the comments routes from the REST API.
 *
 * @param array $endpoints Registered REST routes.
 */
function tempo_remove_rest_comments( array $endpoints ): array {
	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/wp/v2/comments' ) ) {
			unset( $endpoints[ $route ] );
		}
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'tempo_remove_rest_comments' );

/**
 * Remove the Comments and Settings → Discussion menus, and send direct
 * visits to those screens back to the dashboard.
 */
function tempo_remove_comments_admin(): void {
	remove_menu_page( 'edit-comments.php' );
	remove_submenu_page( 'options-general.php', 'options-discussion.php' );
}
add_action( 'admin_menu', 'tempo_remove_comments_admin', 100 );

/**
 * Redirect the comments and discussion admin screens to the dashboard.
 */
function tempo_redirect_comments_admin(): void {
	global $pagenow;

	if ( in_array( $pagenow, array( 'edit-comments.php', 'comment.php', 'options-discussion.php' ), true ) ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
}
add_action( 'admin_init', 'tempo_redirect_comments_admin' );

/**
 * Remove the comments bubble from the admin bar.
 *
 * @param WP_Admin_Bar $admin_bar The admin bar.
 */
function tempo_remove_comments_admin_bar( WP_Admin_Bar $admin_bar ): void {
	$admin_bar->remove_node( 'comments' );
}
add_action( 'admin_bar_menu', 'tempo_remove_comments_admin_bar', 100 );

/**
 * Remove the Recent Comments widget.
 */
function tempo_remove_comments_widgets(): void {
	unregister_widget( 'WP_Widget_Recent_Comments' );
}
add_action( 'widgets_init', 'tempo_remove_comments_widgets' );
