<?php
/**
 * Single post template (Figma node 2216:1814).
 *
 * Three sections, all .theme-spacing, so spacing.css's rules apply as
 * on any page:
 *
 *   1. Post header: category eyebrow, title, date. The featured image
 *      fills it under a fixed bg-black/50 overlay (never a token, see
 *      CLAUDE.md "Color tokens"); without one it's a flat dark band.
 *      Either way the copy is in the dark scope (white).
 *   2. Post body (accent): from lg, a 12-column grid with a 3-column
 *      sidebar ("Back to all articles" + "On this page" jump links to
 *      the content's H2s, sticky) and the content in the other 9. With
 *      jump links turned off (Post Options -> Show jump links) or no
 *      H2s to list, the same 9-column-wide content is centered and the
 *      back link sits above it. Below lg everything stacks.
 *   3. Related Articles (light): the Related Posts component's row
 *      (template-parts/related-posts.php), outside the <article>. Six
 *      posts sharing a category with this one, topped up with the most
 *      recent posts when there aren't six (inc/related-posts.php).
 *
 * Jump-link anchors and the toggle live in inc/blog.php; body styles
 * (post heading sizes, sticky offset, centered width) in
 * assets/css/single.css.
 *
 * @package Tempo
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while ( have_posts() ) :
		the_post();

		// the_content(), but captured, so the H2s can get ids first.
		$tempo_content = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core's the_content filter chain.
		$tempo_content = str_replace( ']]>', ']]&gt;', $tempo_content );
		$tempo_anchors = tempo_add_heading_anchors( $tempo_content );
		$tempo_toc     = tempo_post_shows_jump_links( get_the_ID() ) ? $tempo_anchors['headings'] : array();

		$tempo_categories = get_the_category();
		$tempo_back_link  = sprintf(
			'<a class="tempo-back-link" href="%1$s"><svg aria-hidden="true" focusable="false" width="12" height="8" viewBox="0 0 12 8" fill="none"><path d="M11.5 4H.5M4 .5.5 4 4 7.5" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"/></svg>%2$s</a>',
			esc_url( tempo_get_blog_url() ),
			esc_html__( 'Back to all articles', 'tempo' )
		);
		?>
		<article <?php post_class(); ?>>
			<?php // Always the dark scope, so the copy reads white on the overlay or the flat fallback. ?>
			<header class="theme-dark theme-spacing tempo-container relative isolate bg-background-fill text-foreground-fill">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php // .tempo-bleed: span the full width, not just the container's middle track. ?>
					<div class="tempo-bleed absolute inset-0 -z-10">
						<?php
						the_post_thumbnail(
							'tempo-wide',
							array(
								'class'         => 'h-full w-full object-cover',
								'alt'           => '', // Decorative: the title on top names the post.
								'sizes'         => '100vw',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
							)
						);
						?>
						<div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
					</div>
				<?php endif; ?>

				<div class="fade-in mx-auto w-full max-w-3xl text-center">
					<?php if ( $tempo_categories ) : ?>
						<p class="text-heading-1 font-heading text-heading-fill"><?php echo esc_html( $tempo_categories[0]->name ); ?></p>
					<?php endif; ?>
					<h1 class="text-heading-3 text-heading-fill"><?php the_title(); ?></h1>
					<p class="text-muted-foreground-fill">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					</p>
				</div>
			</header>

			<div class="theme-accent theme-spacing tempo-container bg-background-fill text-foreground-fill">
				<?php if ( $tempo_toc ) : ?>
					<div class="flex flex-col gap-12 lg:grid lg:grid-cols-12 lg:gap-8">
						<aside class="lg:col-span-3">
							<div class="tempo-post-sidebar flex flex-col gap-12 lg:sticky lg:gap-16">
								<?php echo $tempo_back_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped when built above. ?>

								<nav aria-labelledby="tempo-toc-label">
									<p id="tempo-toc-label" class="text-heading-fill"><?php esc_html_e( 'On this page:', 'tempo' ); ?></p>
									<ul role="list" class="m-0 flex list-none flex-col gap-3 p-0">
										<?php foreach ( $tempo_toc as $tempo_heading ) : ?>
											<li>
												<a class="tempo-toc-link" href="#<?php echo esc_attr( $tempo_heading['id'] ); ?>"><?php echo esc_html( $tempo_heading['text'] ); ?></a>
											</li>
										<?php endforeach; ?>
									</ul>
								</nav>
							</div>
						</aside>

						<div class="min-w-0 lg:col-span-9">
							<div class="tempo-prose tempo-post-content">
								<?php echo $tempo_anchors['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- post content, filtered by the_content. ?>
							</div>
						</div>
					</div>
				<?php else : ?>
					<div class="tempo-post-centered flex flex-col gap-12">
						<div>
							<?php echo $tempo_back_link; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped when built above. ?>
						</div>

						<div class="min-w-0">
							<div class="tempo-prose tempo-post-content">
								<?php echo $tempo_anchors['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- post content, filtered by the_content. ?>
							</div>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</article>

		<?php
		// Light, against the accent body above. Posts sharing a category
		// with this one, topped up with the most recent to make six.
		get_template_part(
			'template-parts/related-posts',
			null,
			array(
				'post_ids' => tempo_get_related_post_ids( 'related', array( 'post_id' => get_the_ID() ) ),
				'heading'  => __( 'Related Articles', 'tempo' ),
				'style'    => 'light',
			)
		);
		?>

	<?php endwhile; ?>
</main>

<?php
get_footer();
