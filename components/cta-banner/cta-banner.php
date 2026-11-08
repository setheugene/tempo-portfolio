<?php
/**
 * Render for the CTA Banner component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$placement = get_sub_field( 'card_placement' );
$placement = $placement ? $placement : 'middle_center';

list( $v_placement, $h_placement ) = array_pad( explode( '_', $placement, 2 ), 2, 'center' );

// The card is the only child of an inset-0 flex overlay, so its own
// position within that overlay is what places it in one of the nine
// zones — no grid/absolute math needed per zone.
$align_v = match ( $v_placement ) {
	'top'    => 'items-start',
	'bottom' => 'items-end',
	default  => 'items-center',
};

$align_h = match ( $h_placement ) {
	'left'  => 'justify-start',
	'right' => 'justify-end',
	default => 'justify-center',
};

$content    = get_sub_field( 'content' );
$background = get_sub_field( 'background_image' );
$has_image  = ! empty( $background['image'] );

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $has_image ) {
	return;
}
?>
<section class="tempo-cta-banner theme-spacing relative isolate flex min-h-[calc(100vh-var(--nav-height))] max-h-[960px]" data-component="cta-banner">
	<?php
	tempo_render_image_crop(
		'background_image',
		'tempo-wide',
		array( 'class' => '-z-10' ),
		true
	);
	?>

	<?php if ( $content ) : ?>
		<div class="flex w-full <?php echo esc_attr( "{$align_v} {$align_h}" ); ?> p-6 md:p-12">
			<div class="fade-in theme-<?php echo esc_attr( $style ); ?> bg-background-fill text-foreground-fill tempo-prose w-full rounded-lg p-8 shadow-xl lg:w-1/2">
				<?php
				// apply_filters (not a raw echo) so shortcodes/embeds in the
				// WYSIWYG content still process, matching core the_content()
				// behavior.
				echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
				?>
			</div>
		</div>
	<?php endif; ?>
</section>
