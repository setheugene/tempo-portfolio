<?php
/**
 * Core theme setup.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	function () {
		load_theme_textdomain( 'tempo', TEMPO_THEME_DIR . '/languages' );

		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'align-wide' );
		add_theme_support( 'customize-selective-refresh-widgets' );

		register_nav_menus(
			array(
				'primary'   => __( 'Primary Menu', 'tempo' ),
				'secondary' => __( 'Secondary Navigation', 'tempo' ),
				'footer_1'  => __( 'Footer Menu 1', 'tempo' ),
				'footer_2'  => __( 'Footer Menu 2', 'tempo' ),
			)
		);

		add_image_size( 'tempo-wide', 1600, 900, true );
		add_image_size( 'tempo-card', 800, 600, true );
	}
);
