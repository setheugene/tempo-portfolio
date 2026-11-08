<?php
/**
 * Render for the Text Block component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$content = get_sub_field( 'content' );

// Content is the only real reason this component exists — nothing to
// show without it.
if ( ! $content ) {
	return;
}

$width = get_sub_field( 'width' );
$width = $width ? $width : 'normal';

$alignment = get_sub_field( 'alignment' );
$alignment = $alignment ? $alignment : 'left';

$width_class = match ( $width ) {
	'narrow' => 'max-w-2xl',
	'wide'   => 'max-w-5xl',
	default  => 'max-w-3xl',
};
$align_class = 'center' === $alignment ? 'text-center' : 'text-left';
?>
<section
	class="tempo-text-block theme-spacing theme-<?php echo esc_attr( $style ); ?> bg-background-fill text-foreground-fill"
	data-component="text-block"
>
	<div class="fade-in tempo-prose mx-auto <?php echo esc_attr( "$width_class $align_class" ); ?> px-4">
		<?php
		// apply_filters (not a raw echo) so shortcodes/embeds in the
		// WYSIWYG content still process, matching core the_content()
		// behavior.
		echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
		?>
	</div>
</section>
