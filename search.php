<?php
/**
 * Search results template.
 *
 * @package Tempo
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php if ( have_posts() ) : ?>
		<h1 class="mx-auto max-w-3xl px-4 pt-16 text-2xl font-bold">
			<?php
			printf(
				/* translators: %s: search query */
				esc_html__( 'Search results for: %s', 'tempo' ),
				'<span>' . esc_html( get_search_query() ) . '</span>' // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			);
			?>
		</h1>

		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content', get_post_type() );
		endwhile;

		the_posts_pagination();
	else :
		get_template_part( 'template-parts/content', 'none' );
	endif;
	?>
</main>

<?php
get_footer();
