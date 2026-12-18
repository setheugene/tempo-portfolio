<?php
/**
 * Render for the Timeline component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * Server-rendered markup is the no-JS / small-screen layout: a normal
 * section with every entry stacked in the card, no dot bar.
 * timeline.js adds .is-pinned (from md/768px, 2+ entries, and only if the
 * longest entry fits the card), which pins the whole stage (topo
 * lines, intro and card) below the nav at full screen height, shows
 * the dot bar, and steps through the entries while a spacer after the
 * stage scrolls past. Nothing between the stage and the viewport may
 * set overflow (hidden/auto/scroll) or position: sticky stops working,
 * so the section has no overflow-hidden.
 */

$intro = get_sub_field( 'intro' );

// Download button: text + an ACF File field (array: 'url', 'filename',
// ...). It needs both to render.
$button_text = get_sub_field( 'button_text' );
$button_file = get_sub_field( 'button_file' );
$has_button  = $button_text && is_array( $button_file ) && ! empty( $button_file['url'] );

$rows = get_sub_field( 'rows' );
$rows = is_array( $rows ) ? $rows : array();

// Drop entries an editor added but never filled out.
$rows = array_values(
	array_filter(
		$rows,
		static fn( $row ) => ! empty( $row['logo'] ) || ! empty( $row['dates'] ) || ! empty( $row['title'] ) || ! empty( $row['content'] )
	)
);

// Nothing filled out at all — don't render an empty section. The
// button alone isn't a timeline.
if ( ! $intro && ! $rows ) {
	return;
}

$uid = wp_unique_id( 'tempo-timeline-' );
?>
<section
	class="tempo-timeline theme-dark theme-spacing relative isolate bg-background-fill text-foreground-fill"
	data-component="timeline"
>
	<?php
	// The stage is what pins. Unpinned it's static, so the topo lines
	// cover the whole section; pinned (sticky) it becomes their
	// containing block, so they pin along with the intro and card.
	?>
	<div class="tempo-timeline-stage tempo-container" data-tl-stage>
		<div class="tempo-timeline-topo tempo-bleed pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

		<div class="tempo-timeline-inner flex flex-col">
			<?php if ( $intro ) : ?>
				<div class="tempo-timeline-intro fade-in tempo-prose mx-auto mb-10 max-w-3xl shrink-0 text-center">
					<?php
					// apply_filters (not a raw echo) so shortcodes/embeds still
					// process, matching core the_content() behavior.
					echo apply_filters( 'the_content', $intro ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
					?>
				</div>
			<?php endif; ?>

			<?php if ( $rows || $has_button ) : ?>
				<div class="tempo-timeline-card theme-light rounded-md bg-background-fill p-6 text-foreground-fill sm:p-10" data-tl-card mx-[150px]>
					<?php if ( count( $rows ) > 1 ) : ?>
						<ol class="tempo-timeline-bar mb-10" role="list" aria-label="<?php esc_attr_e( 'Timeline', 'tempo' ); ?>" data-tl-bar>
							<?php foreach ( $rows as $i => $row ) : ?>
								<?php
								$dot_label = trim(
									implode(
										', ',
										array_filter( array( $row['title'] ?? '', $row['dates'] ?? '' ) )
									)
								);
								$dot_label = $dot_label ? $dot_label : sprintf(
									/* translators: %d: timeline entry number. */
									__( 'Entry %d', 'tempo' ),
									$i + 1
								);
								?>
								<li class="tempo-timeline-dot-item">
									<button
										type="button"
										class="tempo-timeline-dot"
										aria-controls="<?php echo esc_attr( $uid . '-' . $i ); ?>"
										aria-label="<?php echo esc_attr( $dot_label ); ?>"
										data-tl-dot
									></button>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>

					<?php if ( $rows ) : ?>
						<div class="tempo-timeline-slides fade-in" data-tl-slides>
							<?php foreach ( $rows as $i => $row ) : ?>
								<article class="tempo-timeline-slide" id="<?php echo esc_attr( $uid . '-' . $i ); ?>" data-tl-slide>
									<?php if ( ! empty( $row['logo'] ) || ! empty( $row['dates'] ) ) : ?>
										<div class="flex flex-wrap items-center justify-between gap-x-8 gap-y-4">
											<?php if ( ! empty( $row['logo'] ) ) : ?>
												<?php
												echo wp_get_attachment_image(
													$row['logo'],
													'medium',
													false,
													array( 'class' => 'h-[41px] w-auto max-w-[200px] object-contain object-left' )
												);
												?>
											<?php endif; ?>
											<?php if ( ! empty( $row['dates'] ) ) : ?>
												<p class="font-heading text-heading-1 text-heading-fill <?php echo empty( $row['logo'] ) ? '' : 'ml-auto'; ?>"><?php echo esc_html( $row['dates'] ); ?></p>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<?php if ( ! empty( $row['title'] ) ) : ?>
										<h3 class="text-heading-5 text-foreground-fill mt-5 first:mt-0"><?php echo esc_html( $row['title'] ); ?></h3>
									<?php endif; ?>

									<?php if ( ! empty( $row['content'] ) ) : ?>
										<div class="tempo-prose mt-10 first:mt-0">
											<?php
											echo apply_filters( 'the_content', $row['content'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
											?>
										</div>
									<?php endif; ?>
								</article>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( $has_button ) : ?>
						<div class="<?php echo $rows ? 'mt-12' : ''; ?>">
							<?php
							// download saves the file instead of opening it. Browsers only
							// honor it for same-origin URLs, which Media Library files are
							// (an offloaded/CDN library would open the file instead).
							?>
							<a
								href="<?php echo esc_url( $button_file['url'] ); ?>"
								class="tempo-btn tempo-btn-primary"
								download="<?php echo esc_attr( ! empty( $button_file['filename'] ) ? $button_file['filename'] : '' ); ?>"
							><?php echo esc_html( $button_text ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
