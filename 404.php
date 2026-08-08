<?php
/**
 * 404 template.
 *
 * @package Tempo
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="mx-auto max-w-3xl px-4 py-24 text-center">
		<h1 class="text-4xl font-bold"><?php esc_html_e( 'Page not found', 'tempo' ); ?></h1>
		<p class="mt-4 text-muted-foreground">
			<?php esc_html_e( "The page you're looking for doesn't exist or has moved.", 'tempo' ); ?>
		</p>

		<div class="mt-8">
			<?php get_search_form(); ?>
		</div>
	</div>
</main>

<?php
get_footer();
