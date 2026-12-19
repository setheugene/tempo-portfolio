<?php
/**
 * Post card (Figma node 2191:1347): featured image, title, "Learn More"
 * arrow link. Renders the current post, so call it inside a loop:
 *
 *   get_template_part( 'template-parts/post-card', null, array( 'heading_level' => 'h2' ) );
 *
 * Reusable outside the blog archive (e.g. a future Post Grid
 * component). The card always renders in the dark scope, its own
 * .theme-dark surface, so it contrasts with the light/accent sections
 * it's designed to sit on.
 *
 * The whole card is one link: the title's <a> stretches over the card
 * through its ::after, so the "Learn More" label is visual only
 * (aria-hidden), not a second link to the same URL. Hovering anywhere
 * on the card zooms the image slightly and nudges the arrow
 * (.tempo-link-arrow-trigger, buttons.css).
 *
 * Args:
 *   heading_level  'h2' through 'h6'. Default 'h3' (a card under a
 *                  section heading); the archive grid has no heading of
 *                  its own, so it passes 'h2'.
 *   link_text      Label for the arrow link. Default "Learn More".
 *
 * @package Tempo
 */

$tempo_card_args = wp_parse_args(
	$args ?? array(),
	array(
		'heading_level' => 'h3',
		'link_text'     => __( 'Learn More', 'tempo' ),
	)
);

$tempo_card_heading = in_array( $tempo_card_args['heading_level'], array( 'h2', 'h3', 'h4', 'h5', 'h6' ), true )
	? $tempo_card_args['heading_level']
	: 'h3';
?>
<article <?php post_class( 'tempo-post-card tempo-link-arrow-trigger theme-dark group relative flex h-full flex-col gap-4 rounded-md bg-background-fill p-5 text-foreground-fill' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<?php // Hover zoom stays inside the rounded frame: overflow-hidden clips it. ?>
		<div class="isolate aspect-[8/5] overflow-hidden rounded-md">
			<?php
			the_post_thumbnail(
				'tempo-card',
				array(
					'class'   => 'h-full w-full object-cover transition-transform duration-500 ease-out motion-safe:group-hover:scale-105',
					'alt'     => '', // Decorative: the title right below names the post.
					'sizes'   => '(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw',
					'loading' => 'lazy',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<div class="fade-in flex flex-1 flex-col gap-4">
		<<?php echo esc_html( $tempo_card_heading ); ?> class="m-0 text-heading-6 text-heading-fill">
			<a
				class="text-inherit no-underline after:absolute after:inset-0 after:rounded-md focus-visible:outline-none focus-visible:after:outline-2 focus-visible:after:-outline-offset-4 focus-visible:after:outline-foreground-fill"
				href="<?php the_permalink(); ?>"
			><?php the_title(); ?></a>
		</<?php echo esc_html( $tempo_card_heading ); ?>>

		<?php if ( $tempo_card_args['link_text'] ) : ?>
			<span class="tempo-link-arrow mt-auto self-start font-normal" aria-hidden="true">
				<?php echo esc_html( $tempo_card_args['link_text'] ); ?>
			</span>
		<?php endif; ?>
	</div>
</article>
