<?php
/**
 * Render for the Process Steps component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field() is available directly. Always escape output.
 *
 * A full-bleed band with no section padding: the step cards are
 * edge-to-edge photos, so like Hero it skips .theme-spacing (the Style
 * field only colors the intro panel). The cards sit in a native
 * horizontal scroll container with scroll-snap, so touch, trackpad and
 * keyboard scrolling work with no JS. process-steps.js only adds the
 * prev/next arrows: they're rendered hidden and shown once the strip
 * actually overflows.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'dark';

$content = get_sub_field( 'content' );

$steps = get_sub_field( 'steps' );
$steps = $steps ? $steps : array();

// Drop rows an editor added but never wrote anything in (an image on
// its own isn't a step), and reindex so the .01/.02 numbering has no gaps.
$steps = array_values(
	array_filter(
		$steps,
		static fn( $step ) => ! empty( $step['title'] ) || ! empty( $step['description'] )
	)
);

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $steps ) {
	return;
}

$track_id = wp_unique_id( 'tempo-process-steps-track-' );

$arrow_class = 'grid size-11 place-items-center rounded-full bg-slider-button-fill text-slider-button-foreground-fill transition-colors duration-300 not-aria-disabled:hover:bg-slider-button-hover-fill not-aria-disabled:hover:text-slider-button-foreground-hover-fill aria-disabled:cursor-default aria-disabled:opacity-40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground-fill';
?>
<section
	class="tempo-process-steps theme-<?php echo esc_attr( $style ); ?> relative flex flex-col overflow-clip bg-background-fill text-foreground-fill lg:flex-row"
	data-component="process-steps"
>
	<div class="relative isolate flex shrink-0 flex-col justify-between gap-10 overflow-clip p-6 md:p-10 lg:w-1/3 lg:max-w-[32rem]">
		<div class="tempo-process-steps-topo pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

		<?php if ( $content ) : ?>
			<div class="fade-in tempo-prose">
				<?php
				// apply_filters (not a raw echo) so shortcodes/embeds in the
				// WYSIWYG content still process, matching core the_content()
				// behavior.
				echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
				?>
			</div>
		<?php endif; ?>

		<?php if ( $steps ) : ?>
			<?php // Shown by process-steps.js once the strip overflows; useless without it. ?>
			<div class="flex gap-4" data-ps-controls hidden>
				<button type="button" class="<?php echo esc_attr( $arrow_class ); ?>" aria-controls="<?php echo esc_attr( $track_id ); ?>" data-ps-prev>
					<span class="sr-only"><?php esc_html_e( 'Previous step', 'tempo' ); ?></span>
					<svg class="size-11" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M17.556 29 12 22.5l5.556-6.5M12 22.5h20" />
					</svg>
				</button>
				<button type="button" class="<?php echo esc_attr( $arrow_class ); ?>" aria-controls="<?php echo esc_attr( $track_id ); ?>" data-ps-next>
					<span class="sr-only"><?php esc_html_e( 'Next step', 'tempo' ); ?></span>
					<svg class="size-11" viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true" focusable="false">
						<path d="M26.444 16 32 22.5 26.444 29M32 22.5H12" />
					</svg>
				</button>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $steps ) : ?>
		<div
			id="<?php echo esc_attr( $track_id ); ?>"
			class="tempo-process-steps-track min-w-0 flex-1 snap-x snap-mandatory overflow-x-auto overscroll-x-contain"
			role="region"
			aria-label="<?php esc_attr_e( 'Process steps', 'tempo' ); ?>"
			tabindex="0"
			data-ps-track
		>
			<ol role="list" class="flex w-max">
				<?php foreach ( $steps as $index => $step ) : ?>
					<?php // Always the dark scope: white text over a black-darkened photo, whatever the section Style. ?>
					<li class="theme-dark relative isolate flex min-h-[23rem] w-[85vw] max-w-[23.5rem] shrink-0 snap-start flex-col bg-background-fill p-6 text-foreground-fill" data-ps-card>
						<?php if ( ! empty( $step['image'] ) ) : ?>
							<?php
							echo wp_get_attachment_image(
								$step['image'],
								'large',
								false,
								array(
									'class'   => 'absolute inset-0 -z-10 size-full object-cover',
									'sizes'   => '(min-width: 640px) 376px, 85vw',
									'loading' => 'lazy',
									'alt'     => '',
								)
							);
							?>
							<div class="absolute inset-0 -z-10 bg-black/50" aria-hidden="true"></div>
						<?php endif; ?>

						<div class="fade-in flex flex-1 flex-col justify-between gap-8">
							<?php // Decorative: the <ol> already conveys the order to assistive tech. ?>
							<span class="font-heading text-heading-4 text-heading-fill" aria-hidden="true"><?php echo esc_html( sprintf( '.%02d', $index + 1 ) ); ?></span>

							<div>
								<?php if ( ! empty( $step['title'] ) ) : ?>
									<h3 class="text-heading-5 text-heading-fill"><?php echo esc_html( $step['title'] ); ?></h3>
								<?php endif; ?>

								<?php if ( ! empty( $step['description'] ) ) : ?>
									<p class="text-paragraph-lg"><?php echo esc_html( $step['description'] ); ?></p>
								<?php endif; ?>
							</div>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>
</section>
