<?php
/**
 * Render for the Image Stack component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field() is available directly. Always escape output.
 *
 * The photos are a loose pile: each is centered in the stack area and
 * then nudged and rotated by a preset taken from the Figma frame
 * (cycling past six photos), with the first photo on top. The pile is
 * fully laid out in PHP/CSS, so without JS it's a static stack.
 * image-stack.js adds the dragging (photos can go partly past the
 * section's edges, where overflow-clip hides them) and
 * keyboard moves; it only ever sets each photo's --is-dx/--is-dy and
 * z-index.
 *
 * The stack area is its own stacking context below the card (z-0 vs.
 * z-10), so however high a dragged photo's z-index climbs, it always
 * slides under the content card, never over it. The "drag" cue sits
 * beside the <ul> in the same wrapper, so it stays above the photos
 * the same way. The <ul> needs m-0: spacing.css gives a list that isn't
 * its parent's last child a bottom margin, so removing the cue would
 * otherwise make the pile jump.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'accent';

$card_style = get_sub_field( 'card_style' );
$card_style = $card_style ? $card_style : 'dark';

$content = get_sub_field( 'content' );

$images = get_sub_field( 'images' );
$images = $images ? array_values( array_filter( (array) $images ) ) : array();

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $images ) {
	return;
}

/*
 * Per pile position, top first, from the Figma frame: x/y offset (% of
 * the stack area), rotation (deg) and a size factor. A photo's base
 * size is 80% of the area wide if landscape, 90% tall if portrait
 * (85.75 = 90% of the area's height in width %, since its aspect ratio
 * is 402:383, set in the markup); the factor scales that, so photos
 * lower in the pile vary in size like Figma's. Width is capped so no
 * photo is taller than the area (95.3 = 100% height in width %).
 */
$presets = array(
	array( 0, 0, 0, 1 ),
	array( -1, -1, -7.83, 1 ),
	array( 0, -1, 0, 1 ),
	array( -1, -1, 5.79, 1.15 ),
	array( 15, 1, -8.93, 0.9 ),
	array( -22, 3, -7.62, 0.81 ),
);

$hint_id = wp_unique_id( 'tempo-image-stack-hint-' );
?>
<section
	class="tempo-image-stack theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate overflow-clip bg-background-fill text-foreground-fill"
	data-component="image-stack"
>
	<div class="flex flex-col items-center justify-center gap-16 lg:flex-row">
		<?php if ( $content ) : ?>
			<div class="theme-<?php echo esc_attr( $card_style ); ?> relative z-10 w-full rounded-md bg-background-fill px-6 py-8 text-foreground-fill sm:px-10 lg:max-w-[31.25rem]">
				<div class="fade-in tempo-prose">
					<?php
					// apply_filters (not a raw echo) so shortcodes/embeds in the
					// WYSIWYG content still process, matching core the_content()
					// behavior.
					echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
					?>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $images ) : ?>
			<?php // Screen-reader hint for the keyboard moves image-stack.js adds. ?>
			<p id="<?php echo esc_attr( $hint_id ); ?>" class="sr-only"><?php esc_html_e( 'Drag a photo, or use the arrow keys, to move it and see the photos underneath.', 'tempo' ); ?></p>

			<div class="relative z-0 w-full max-w-[25rem] shrink-0">
				<ul role="list" class="relative z-0 m-0 aspect-[402/383] w-full" aria-label="<?php esc_attr_e( 'Photos', 'tempo' ); ?>" data-is-stack data-is-hint="<?php echo esc_attr( $hint_id ); ?>">
					<?php foreach ( $images as $index => $image_id ) : ?>
						<?php
						list( $x, $y, $rotate, $scale ) = $presets[ $index % count( $presets ) ];

						$src   = wp_get_attachment_image_src( $image_id, 'large' );
						$ratio = ( $src && $src[1] && $src[2] ) ? $src[1] / $src[2] : 2 / 3;
						$width = min( min( 80, 85.75 * $ratio ) * $scale, 95.3 * $ratio );

						$item_style = sprintf(
							'--is-x:%1$s%%;--is-y:%2$s%%;--is-r:%3$sdeg;width:%4$s%%;z-index:%5$d',
							$x,
							$y,
							$rotate,
							round( $width, 2 ),
							count( $images ) - $index
						);
						?>
						<li class="tempo-image-stack-photo" style="<?php echo esc_attr( $item_style ); ?>" data-is-photo>
							<?php
							echo wp_get_attachment_image(
								$image_id,
								'large',
								false,
								array(
									'class'     => 'block h-auto w-full select-none',
									'sizes'     => '(min-width: 640px) 320px, 80vw',
									'loading'   => 'lazy',
									'draggable' => 'false',
								)
							);
							?>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php
				/*
				 * "Drag" cue over the pile. Hidden until image-stack.js has
				 * enhanced the stack (no drag without JS) and the pile scrolls
				 * into view; gone for good once the visitor first points at or
				 * focuses the stack. Each letter is its own span so the CSS
				 * ripple can stagger them. aria-hidden: the sr-only hint above
				 * already says this.
				 */
				$drag_letters = mb_str_split( __( 'drag', 'tempo' ) );
				?>
				<p class="tempo-image-stack-drag pointer-events-none absolute top-1/2 left-1/2 z-10 m-0 -translate-x-1/2 -translate-y-1/2 rounded-full bg-pill-fill px-3.5 py-1 font-heading text-paragraph text-pill-foreground-fill" aria-hidden="true" data-is-drag-label>
					<?php foreach ( $drag_letters as $letter_index => $letter ) : ?>
						<span style="--i:<?php echo (int) $letter_index; ?>"><?php echo esc_html( $letter ); ?></span>
					<?php endforeach; ?>
				</p>
			</div>
		<?php endif; ?>
	</div>
</section>
