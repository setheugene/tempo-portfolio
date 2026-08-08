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
