<?php
/**
 * Filters on default WordPress markup/behavior.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add a body class when a page has no components saved yet, useful
 * for styling an empty-state notice for editors.
 */
add_filter(
	'body_class',
	function ( array $classes ): array {
		if ( is_singular( 'page' ) && function_exists( 'have_rows' ) && ! have_rows( TEMPO_COMPONENTS_FIELD_NAME ) ) {
			$classes[] = 'tempo-no-components';
		}
		return $classes;
	}
);
