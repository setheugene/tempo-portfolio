<?php
/**
 * Render for the Simple Hero component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * Two modes, picked by the Background field:
 * - No image: the root carries the picked .theme-* scope, like any
 *   other Style-field component.
 * - Background image: the photo plus a fixed bg-black/50 overlay (never
 *   a token, see CLAUDE.md "Color tokens") replace the flat scope
 *   color, and the copy is forced into .theme-dark so it reads white
 *   on the overlay whatever Style says. The scope class goes on the
 *   content wrapper, not the root, so the root never matches
 *   spacing.css's same-scope halving rules: a photo next to a flat
 *   dark section is a visible seam and keeps the full 80px.
 */

$content         = get_sub_field( 'content' );
$background_type = get_sub_field( 'background_type' );
$background      = get_sub_field( 'background_image' );

// Gate on the Background choice, not just on an image being present:
// ACF can keep a conditionally hidden field's old value in the DB, so
// switching back to Color must ignore a previously uploaded image.
// No saved choice yet (a row from before the field existed) falls
// back to "image if one is set".
$has_image = ! empty( $background['image'] )
	&& ( 'image' === $background_type || ! $background_type );

// Nothing meaningful filled in: render nothing (CLAUDE.md "Optional
// fields, defensive rendering"). Style doesn't count as content, and a
// background image with no copy on it isn't a hero.
if ( ! $content ) {
	return;
}

$style = get_sub_field( 'style' );
$style = $style ? $style : 'dark';

$root_classes = $has_image
	? 'bg-black'
	: "theme-{$style} bg-background-fill text-foreground-fill";

$content_classes = $has_image ? 'theme-dark text-foreground-fill' : '';
?>
<section
	class="tempo-simple-hero <?php echo esc_attr( $root_classes ); ?> theme-spacing tempo-container relative isolate"
	data-component="simple-hero"
>
	<?php if ( $has_image ) : ?>
		<?php // .tempo-bleed: span all three .tempo-container tracks, not just the centered middle one. ?>
		<div class="tempo-bleed absolute inset-0 -z-10">
			<?php
			tempo_render_image_crop(
				'background_image',
				'tempo-wide',
				array(
					'loading'       => 'eager',
					'fetchpriority' => 'high',
				),
				true
			);
			?>
			<div class="absolute inset-0 bg-black/50" aria-hidden="true"></div>
		</div>
	<?php endif; ?>

	<div class="fade-in tempo-prose <?php echo esc_attr( $content_classes ); ?> mx-auto w-full max-w-xl text-center">
		<?php
		// apply_filters (not a raw echo) so shortcodes/embeds in the
		// WYSIWYG content still process, matching core the_content()
		// behavior.
		echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
		?>
	</div>
</section>
