<?php
/**
 * Related Posts row (Figma node 2244:1719): a heading with prev/next
 * arrows, then the post cards (template-parts/post-card.php) in a
 * native horizontal scroll container with scroll-snap, so touch,
 * trackpad and keyboard scrolling work with no JS.
 * components/related-posts/related-posts.js only adds the arrows,
 * which are rendered hidden and shown once the row actually overflows.
 * Any view that renders this must enqueue that component's CSS/JS
 * (inc/components.php does, for pages and single posts).
 *
 * Used by the Related Posts component and single.php. Pick the posts
 * with tempo_get_related_post_ids() (inc/related-posts.php):
 *
 *   get_template_part( 'template-parts/related-posts', null, array(
 *       'post_ids' => tempo_get_related_post_ids( 'related' ),
 *       'heading'  => __( 'Related Articles', 'tempo' ),
 *   ) );
 *
 * Args:
 *   post_ids     Post IDs in display order. Nothing renders when none
 *                of them is a published post.
 *   heading      Heading text. Optional.
 *   heading_tag  'h1'-'h6' or 'p'. Default 'h2'. Card titles go one
 *                level below it (h6 at most), or h2 with no heading or
 *                a 'p' one (which isn't in the outline).
 *   style        'light' | 'accent'. Default 'light'. Never dark: the
 *                cards are always dark (post-card.php).
 *
 * @package Tempo
 */

$tempo_rp = wp_parse_args(
	$args ?? array(),
	array(
		'post_ids'    => array(),
		'heading'     => '',
		'heading_tag' => 'h2',
		'style'       => 'light',
	)
);

$post_ids    = array_values( array_filter( array_map( 'absint', (array) $tempo_rp['post_ids'] ) ) );
$heading     = (string) $tempo_rp['heading'];
$heading_tag = tempo_heading_tag( $tempo_rp['heading_tag'], 'h2' );
$style       = in_array( $tempo_rp['style'], array( 'light', 'accent' ), true ) ? $tempo_rp['style'] : 'light';
$card_tag    = $heading && 'p' !== $heading_tag ? 'h' . min( 6, (int) substr( $heading_tag, 1 ) + 1 ) : 'h2';

if ( ! $post_ids ) {
	return;
}

$posts_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $post_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $post_ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

// No posts to show (none published, an empty category, nothing
// picked): the heading alone isn't worth a section.
if ( ! $posts_query->have_posts() ) {
	return;
}

$track_id    = wp_unique_id( 'tempo-related-posts-track-' );
$heading_id  = wp_unique_id( 'tempo-related-posts-heading-' );
$arrow_class = 'grid size-11 place-items-center rounded-full bg-slider-button-fill text-slider-button-foreground-fill transition-colors duration-300 not-aria-disabled:hover:bg-slider-button-hover-fill not-aria-disabled:hover:text-slider-button-foreground-hover-fill aria-disabled:cursor-default aria-disabled:opacity-40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground-fill';
?>
<section
	class="theme-<?php echo esc_attr( $style ); ?> theme-spacing bg-background-fill text-foreground-fill"
	data-component="related-posts"
>
	<div class="tempo-container">
		<div class="flex flex-col gap-8">
			<?php // Collapses (no empty 32px row) when there's no heading and the arrows stay hidden. ?>
			<div class="hidden flex-wrap items-center justify-between gap-x-8 gap-y-4 has-[>:not([hidden])]:flex">
				<?php if ( $heading ) : ?>
					<<?php echo esc_html( $heading_tag ); ?> id="<?php echo esc_attr( $heading_id ); ?>" class="fade-in m-0 text-heading-2 text-heading-fill"><?php echo esc_html( $heading ); ?></<?php echo esc_html( $heading_tag ); ?>>
				<?php endif; ?>

				<?php // Shown by related-posts.js once the row overflows; useless without it. ?>
				<div class="ml-auto flex shrink-0 gap-4" data-rp-controls hidden>
					<button type="button" class="<?php echo esc_attr( $arrow_class ); ?>" aria-controls="<?php echo esc_attr( $track_id ); ?>" data-rp-prev>
						<span class="sr-only"><?php esc_html_e( 'Previous posts', 'tempo' ); ?></span>
						<svg class="size-11" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M17.556 29 12 22.5l5.556-6.5M12 22.5h20" />
						</svg>
					</button>
					<button type="button" class="<?php echo esc_attr( $arrow_class ); ?>" aria-controls="<?php echo esc_attr( $track_id ); ?>" data-rp-next>
						<span class="sr-only"><?php esc_html_e( 'Next posts', 'tempo' ); ?></span>
						<svg class="size-11" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true" focusable="false">
							<path d="M26.444 16 32 22.5 26.444 29M32 22.5H12" />
						</svg>
					</button>
				</div>
			</div>

			<div
				id="<?php echo esc_attr( $track_id ); ?>"
				class="tempo-related-posts-track snap-x snap-mandatory overflow-x-auto overscroll-x-contain"
				role="region"
				<?php if ( $heading ) : ?>
					aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"
				<?php else : ?>
					aria-label="<?php esc_attr_e( 'Related posts', 'tempo' ); ?>"
				<?php endif; ?>
				tabindex="0"
				data-rp-track
			>
				<ul role="list" class="flex gap-8">
					<?php
					while ( $posts_query->have_posts() ) :
						$posts_query->the_post();
						?>
						<li class="w-[85%] shrink-0 snap-start md:w-[calc((100%-2rem)/2)] lg:w-[calc((100%-4rem)/3)]" data-rp-card>
							<?php get_template_part( 'template-parts/post-card', null, array( 'heading_level' => $card_tag ) ); ?>
						</li>
					<?php endwhile; ?>
				</ul>
			</div>
		</div>
	</div>
</section>
<?php
wp_reset_postdata();
