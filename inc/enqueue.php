<?php
/**
 * Global, always-on asset bundle. Component-specific assets are
 * enqueued conditionally in inc/components.php.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	function () {
		tempo_vite_enqueue_style( 'tempo-app', 'assets/css/app.css' );
		tempo_vite_enqueue_script( 'tempo-app', 'assets/js/app.js' );
	}
);

/**
 * Synchronous, blocking inline script — deliberately NOT part of the
 * Vite-built, deferred app.js bundle. It has to run before the browser
 * paints any <body> content, so assets/css/motion.css's hidden default
 * for .fade-in is already in effect at first paint. Without this,
 * .fade-in content would paint visible (its natural, no-JS-safe
 * default), then get hidden a moment later once the deferred bundle
 * runs — a visible flash/fade-out, not the intended fade-in. Adding
 * "js-fade-ready" is the only thing this script does; the deferred
 * assets/js/animate.js still does all the actual reveal work, keyed
 * off this same class (see its own comment for why).
 *
 * Also gates on prefers-reduced-motion here, as early as possible —
 * reduced-motion visitors never get this class, so .fade-in never
 * leaves its visible default for them at any point.
 */
add_action(
	'wp_head',
	function () {
		echo '<script>if(!window.matchMedia("(prefers-reduced-motion: reduce)").matches){document.documentElement.classList.add("js-fade-ready");}</script>' . "\n"; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- must run synchronously before <body> paints, can't go through the deferred/module Vite bundle.
	},
	1
);
