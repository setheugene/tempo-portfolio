<?php
/**
 * Single post template.
 *
 * @package Tempo
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'mx-auto max-w-3xl px-4 py-16' ); ?>>
			<header>
				<h1 class="text-4xl font-bold"><?php the_title(); ?></h1>
				<p class="mt-2 text-sm text-muted-foreground"><?php tempo_posted_on(); ?></p>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<div class="mt-8">
					<?php the_post_thumbnail( 'tempo-wide', array( 'class' => 'w-full rounded-lg' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="tempo-prose mt-8">
				<?php the_content(); ?>
			</div>
		</article>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="mx-auto max-w-3xl px-4 pb-16">
				<?php comments_template(); ?>
			</div>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
