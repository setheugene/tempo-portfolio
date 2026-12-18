<?php
/**
 * Blog archive body, shared by home.php (the Posts page) and
 * category.php. See inc/blog.php for where each part's content comes
 * from:
 *
 *   1. Blog Hero (a Simple Hero) from the Posts page, if filled in.
 *   2. Category filter, post card grid, pagination.
 *   3. The Posts page's Page Components, below the grid.
 *
 * Every section is a direct child of <main>, like on any other page, so
 * spacing.css's same-scope .theme-spacing halving still works across
 * the hero / grid / components seams.
 *
 * @package Tempo
 */

$tempo_blog_page_id = tempo_get_blog_page_id();

$tempo_grid_label = is_category()
	/* translators: %s: category name */
	? sprintf( __( 'Posts in %s', 'tempo' ), single_cat_title( '', false ) )
	: __( 'Posts', 'tempo' );
?>
<main id="primary" class="site-main">
	<?php
	if ( $tempo_blog_page_id ) {
		tempo_render_blog_hero( $tempo_blog_page_id );
	}
	?>

	<section
		class="tempo-blog-archive theme-accent theme-spacing tempo-container bg-background-fill text-foreground-fill"
		aria-label="<?php echo esc_attr( $tempo_grid_label ); ?>"
	>
		<div>
			<?php get_template_part( 'template-parts/category-filter' ); ?>

			<?php if ( have_posts() ) : ?>
				<ul role="list" class="m-0 grid gap-8 p-0 md:grid-cols-2 lg:grid-cols-3">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<li>
							<?php get_template_part( 'template-parts/post-card', null, array( 'heading_level' => 'h2' ) ); ?>
						</li>
					<?php endwhile; ?>
				</ul>

				<?php get_template_part( 'template-parts/pagination', null, array( 'class' => 'mt-16' ) ); ?>
			<?php else : ?>
				<p class="text-center"><?php esc_html_e( 'No posts yet.', 'tempo' ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<?php
	if ( $tempo_blog_page_id ) {
		tempo_render_components( TEMPO_COMPONENTS_FIELD_NAME, $tempo_blog_page_id );
	}
	?>
</main>
