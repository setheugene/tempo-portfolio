<?php
/**
 * Login hardening: turns off XML-RPC and stops bots from finding
 * usernames to brute-force.
 *
 * These run in PHP, so blocked requests still reach WordPress. A
 * server-level block (an Nginx `location = /xmlrpc.php { deny all; }`,
 * or a Cloudflare rule) is cheaper, and the two can be used together.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * XML-RPC
 *
 * Jetpack, the WordPress mobile app and pingbacks all need XML-RPC. A
 * client site that uses them should remove this block.
 */

// Refuses every method that needs a login, before any password check.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Removes the rest too (pingbacks, system.multicall, demo methods).
add_filter( 'xmlrpc_methods', '__return_empty_array' );

/**
 * Stop advertising the XML-RPC endpoint in response headers.
 *
 * @param array $headers HTTP headers WordPress is about to send.
 */
function tempo_remove_pingback_header( array $headers ): array {
	unset( $headers['X-Pingback'] );
	return $headers;
}
add_filter( 'wp_headers', 'tempo_remove_pingback_header' );

/*
 * Username discovery
 *
 * Bots look up real login names through /?author=1, author archives,
 * the REST users endpoint, the users sitemap and login error messages.
 */

/**
 * 404 every author archive, including /?author=N.
 *
 * The theme has no author template and links to no author archive, and
 * WordPress would otherwise redirect /?author=1 to /author/<login>/.
 * Runs before redirect_canonical() (template_redirect, priority 10).
 */
function tempo_disable_author_archives(): void {
	if ( ! is_author() ) {
		return;
	}

	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'tempo_disable_author_archives', 1 );

/**
 * Never canonical-redirect an author query to the /author/<login>/ URL.
 *
 * @param string|false $redirect_url URL WordPress would redirect to.
 */
function tempo_block_author_redirect( $redirect_url ) {
	if ( get_query_var( 'author' ) || get_query_var( 'author_name' ) ) {
		return false;
	}
	return $redirect_url;
}
add_filter( 'redirect_canonical', 'tempo_block_author_redirect' );

/**
 * Hide the REST users endpoints from logged-out visitors.
 *
 * Logged-in users keep them: the block editor's author picker needs them.
 *
 * @param array $endpoints Registered REST routes.
 */
function tempo_restrict_rest_users( array $endpoints ): array {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( str_starts_with( $route, '/wp/v2/users' ) ) {
			unset( $endpoints[ $route ] );
		}
	}

	return $endpoints;
}
add_filter( 'rest_endpoints', 'tempo_restrict_rest_users' );

/**
 * Drop the users sitemap, which lists every author archive URL.
 *
 * @param WP_Sitemaps_Provider|false $provider Sitemap provider.
 * @param string                     $name     Provider name.
 */
function tempo_remove_users_sitemap( $provider, string $name ) {
	return 'users' === $name ? false : $provider;
}
add_filter( 'wp_sitemaps_add_provider', 'tempo_remove_users_sitemap', 10, 2 );

/**
 * Remove the comment-author-<login> class from registered users' comments.
 *
 * @param string[] $classes Comment classes.
 */
function tempo_strip_comment_author_class( array $classes ): array {
	return array_values(
		array_filter(
			$classes,
			static fn( string $class_name ): bool => ! str_starts_with( $class_name, 'comment-author-' )
		)
	);
}
add_filter( 'comment_class', 'tempo_strip_comment_author_class' );

/**
 * Use one login error for a wrong username and a wrong password.
 *
 * WordPress's default messages say which was wrong, which confirms that
 * a username exists. Other login errors pass through unchanged.
 *
 * @param string $error Login error HTML.
 */
function tempo_generic_login_error( string $error ): string {
	global $errors;

	if ( ! is_wp_error( $errors ) ) {
		return $error;
	}

	$credential_errors = array( 'invalid_username', 'invalid_email', 'incorrect_password' );
	if ( ! array_intersect( $errors->get_error_codes(), $credential_errors ) ) {
		return $error;
	}

	return '<strong>' . esc_html__( 'Error:', 'tempo' ) . '</strong> ' . esc_html__( 'Incorrect username or password.', 'tempo' );
}
add_filter( 'login_errors', 'tempo_generic_login_error' );
