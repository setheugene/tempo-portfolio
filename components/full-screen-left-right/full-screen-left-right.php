<?php
/**
 * Render for the Full Screen Left Right component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * Deliberately no .theme-spacing and no .tempo-container: the image
 * has to run edge to edge (viewport side, top and bottom), which the
 * shared 80px padding-block would break — same reasoning as Home
 * Hero. The 80px rhythm comes from the content column's own padding
 * instead. The content's height sets the section's height; the image
 * fills its half with object-cover (tempo_render_image_crop()'s fill
 * mode), so it never forces the section taller.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$image_position = get_sub_field( 'image_position' );
$image_position = 'left' === $image_position ? 'left' : 'right';

$content   = get_sub_field( 'content' );
$image     = get_sub_field( 'image' );
$has_image = ! empty( $image['image'] );

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $has_image ) {
	return;
}

// Below md the image always follows the content (DOM order); from md
// "left" pulls it into the first grid column.
$image_class = 'left' === $image_position ? 'md:order-first' : '';

// With no copy beside it there's nothing to give the image a height on
// desktop, so it keeps its 16:9 frame at every width.
$image_class .= $content ? ' md:aspect-auto' : ' md:col-span-2';
?>
<section class="tempo-full-screen-left-right theme-<?php echo esc_attr( $style ); ?> grid grid-cols-1 bg-background-fill text-foreground-fill md:grid-cols-2" data-component="full-screen-left-right">
	<?php if ( $content ) : ?>
		<div class="self-center px-8 py-12 md:p-12 lg:p-20">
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

	<?php if ( $has_image ) : ?>
		<div class="relative aspect-video <?php echo esc_attr( trim( $image_class ) ); ?>">
			<?php
			tempo_render_image_crop(
				'image',
				'tempo-wide',
				array( 'sizes' => $content ? '(min-width: 768px) 50vw, 100vw' : '100vw' ),
				true
			);
			?>
		</div>
	<?php endif; ?>
</section>
