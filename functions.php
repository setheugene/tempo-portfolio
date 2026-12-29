<?php
/**
 * Tempo theme bootstrap.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TEMPO_VERSION', '0.1.0' );
define( 'TEMPO_THEME_DIR', get_template_directory() );
define( 'TEMPO_THEME_URI', get_template_directory_uri() );

foreach (
	array(
		'inc/setup.php',
		'inc/vite.php',
		'inc/acf.php',
		'inc/fields.php',
		'inc/image-crop.php',
		'inc/icons.php',
		'inc/options.php',
		'inc/navigation.php',
		'inc/global-components.php',
		'inc/components.php',
		'inc/blog.php',
		'inc/related-posts.php',
		'inc/media.php',
		'inc/editor.php',
		'inc/enqueue.php',
		'inc/template-tags.php',
		'inc/template-functions.php',
		'inc/cleanup.php',
		'inc/comments.php',
		'inc/security.php',
	) as $tempo_file
) {
	$tempo_path = TEMPO_THEME_DIR . '/' . $tempo_file;
	if ( file_exists( $tempo_path ) ) {
		require_once $tempo_path;
	}
}
unset( $tempo_file, $tempo_path );
