<?php
/**
 * Render for the Home Hero component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * Layer order, back to front: topo lines -> background-fill gradient
 * -> content + cutout image. Both decorative layers carry .tempo-bleed
 * so their containing block is the full-width grid area rather than
 * .tempo-container's centered middle track.
 *
 * Deliberately no .theme-spacing: the cutout image has to sit flush
 * on the section's bottom edge, which the shared 80px padding-block
 * would break. Vertical rhythm comes from the content column's own
 * padding instead.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$content  = get_sub_field( 'content' );
$image_id = get_sub_field( 'image' );

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $image_id ) {
	return;
}
?>
<section
	class="tempo-home-hero theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate overflow-hidden bg-background-fill text-foreground-fill"
	data-component="home-hero"
>
	<div class="tempo-home-hero-topo tempo-bleed pointer-events-none absolute -z-20" aria-hidden="true"></div>
	<div class="tempo-home-hero-fade tempo-bleed pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

	<div class="grid grid-cols-1 gap-x-8 md:grid-cols-12">
		<?php if ( $content ) : ?>
			<div class="fade-in tempo-prose self-center py-16 md:col-span-6 md:py-24 lg:py-28">
				<?php
				// apply_filters (not a raw echo) so shortcodes/embeds in the
				// WYSIWYG content still process, matching core the_content()
				// behavior.
				echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
				?>
			</div>
		<?php endif; ?>

		<?php if ( $image_id ) : ?>
			<div class="mx-auto w-full max-w-sm self-end md:col-span-5 md:col-start-7 md:max-w-none md:pt-12 <?php echo $content ? '' : 'pt-12'; ?>">
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'full',
					false,
					array(
						'class'         => 'block h-auto w-full',
						'sizes'         => '(min-width: 768px) 40vw, 384px',
						'loading'       => 'eager',
						'fetchpriority' => 'high',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
