<?php
/**
 * Blog index (the Posts page set under Settings -> Reading).
 * Layout lives in template-parts/blog-archive.php, shared by home.php and
 * category.php.
 *
 * @package Tempo
 */

get_header();

get_template_part( 'template-parts/blog-archive' );

get_footer();
