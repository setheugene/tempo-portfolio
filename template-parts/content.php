<?php
/**
 * Post summary partial, used on the blog index and search results.
 *
 * @package Tempo
 */

?>
<article <?php post_class( 'mx-auto max-w-3xl px-4 py-8 border-b border-border' ); ?>>
	<header>
		<h2 class="text-2xl font-bold">
			<a class="no-underline duration-300 hover:underline" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<p class="mt-1 text-sm text-muted-foreground">
			<?php tempo_posted_on(); ?>
		</p>
	</header>

	<div class="mt-4 text-base leading-relaxed">
		<?php the_excerpt(); ?>
	</div>
</article>
