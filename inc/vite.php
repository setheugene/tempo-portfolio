<?php
/**
 * Vite dev/production asset resolution.
 *
 * This file is the single choke point that both the global bundle
 * (inc/enqueue.php) and per-component conditional enqueuing
 * (inc/components.php) flow through. In dev mode (when dist/hot
 * exists, written by the Vite dev server) assets are requested
 * straight from the Vite dev server with @vite/client for HMR. In
 * production, filenames are resolved from Vite's build manifest.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether the Vite dev server is currently running.
 */
function tempo_vite_is_dev(): bool {
	static $is_dev = null;

	if ( null === $is_dev ) {
		$is_dev = file_exists( TEMPO_THEME_DIR . '/dist/hot' );
	}

	return $is_dev;
}

/**
 * The Vite dev server origin, read from dist/hot.
 */
function tempo_vite_dev_server_url(): string {
	static $url = null;

	if ( null === $url ) {
		$contents = file_get_contents( TEMPO_THEME_DIR . '/dist/hot' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
		$trimmed  = trim( (string) $contents );
		$url      = $trimmed ? $trimmed : 'http://localhost:5173';
	}

	return $url;
}

/**
 * The parsed contents of dist/.vite/manifest.json, or an empty array
 * if the theme hasn't been built yet.
 */
function tempo_vite_manifest(): array {
	static $manifest = null;

	if ( null === $manifest ) {
		$path     = TEMPO_THEME_DIR . '/dist/.vite/manifest.json';
		$manifest = array();

		if ( file_exists( $path ) ) {
			$contents = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			$decoded  = json_decode( (string) $contents, true );
			$manifest = is_array( $decoded ) ? $decoded : array();
		}
	}

	return $manifest;
}

/**
 * Resolve a built asset's public URL from the manifest.
 *
 * @param string $entry Path to the source file, relative to the theme
 *                       root (e.g. 'assets/js/app.js'), matching how
 *                       it was passed into rollupOptions.input.
 */
function tempo_vite_asset_url( string $entry ): ?string {
	$manifest = tempo_vite_manifest();

	if ( ! isset( $manifest[ $entry ]['file'] ) ) {
		return null;
	}

	return TEMPO_THEME_URI . '/dist/' . $manifest[ $entry ]['file'];
}

/**
 * Enqueue a script by its source entry path, resolving dev vs. prod.
 *
 * @param string   $handle    Script handle.
 * @param string   $entry     Path relative to theme root, e.g. 'components/hero/hero.js'.
 * @param string[] $deps      Script dependencies.
 * @param bool     $in_footer Whether to print in the footer.
 */
function tempo_vite_enqueue_script( string $handle, string $entry, array $deps = array(), bool $in_footer = true ): void {
	// No $ver: dev-server URLs need none, and production filenames are
	// already content-hashed by Vite, so an appended ?ver= would be redundant.
	if ( tempo_vite_is_dev() ) {
		wp_enqueue_script( $handle, tempo_vite_dev_server_url() . '/' . $entry, $deps, null, $in_footer ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	} else {
		$url = tempo_vite_asset_url( $entry );
		if ( ! $url ) {
			return;
		}
		wp_enqueue_script( $handle, $url, $deps, null, $in_footer ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	}

	// Vite emits ES modules; tag the script accordingly.
	add_filter(
		'script_loader_tag',
		function ( $tag, $tag_handle ) use ( $handle ) {
			if ( $tag_handle !== $handle ) {
				return $tag;
			}
			$attrs = tempo_vite_is_dev() ? ' type="module" crossorigin' : ' type="module"';
			return str_replace( ' src=', $attrs . ' src=', $tag );
		},
		10,
		2
	);
}

/**
 * Enqueue a stylesheet by its source entry path, resolving dev vs. prod.
 *
 * @param string   $handle Style handle.
 * @param string   $entry  Path relative to theme root, e.g. 'components/hero/hero.css'.
 * @param string[] $deps   Style dependencies.
 */
function tempo_vite_enqueue_style( string $handle, string $entry, array $deps = array() ): void {
	// No $ver, for the same reason as tempo_vite_enqueue_script() above.
	if ( tempo_vite_is_dev() ) {
		wp_enqueue_style( $handle, tempo_vite_dev_server_url() . '/' . $entry, $deps, null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		return;
	}

	$url = tempo_vite_asset_url( $entry );
	if ( ! $url ) {
		return;
	}
	wp_enqueue_style( $handle, $url, $deps, null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
}

/**
 * Inject the Vite client for HMR when the dev server is running.
 *
 * @vite/client is Vite's own dev-only bootstrap script, not a theme
 * asset — it can't go through wp_enqueue_script() because it must load
 * as a bare ES module straight from the dev server, unversioned, before
 * any other module that depends on HMR.
 */
add_action(
	'wp_head',
	function () {
		if ( ! tempo_vite_is_dev() ) {
			return;
		}
		printf(
			'<script type="module" src="%s/@vite/client"></script>' . "\n", // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript
			esc_url( tempo_vite_dev_server_url() )
		);
	},
	1
);
