<?php
/**
 * Render for the Text Block component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop.
 */

$content = get_sub_field( 'content' );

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
<div
	class="tempo-text-block tempo-prose mx-auto <?php echo esc_attr( "$width_class $align_class" ); ?> px-4 py-16"
	data-component="text-block"
>
	<?php
	// apply_filters (not a raw echo) so shortcodes/embeds in the
	// WYSIWYG content still process, matching core the_content()
	// behavior.
	echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
	?>
</div>
