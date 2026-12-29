<?php
/**
 * Render for the Hero component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly.
 *
 * The section itself has no .theme-* class (its background is a photo,
 * see CLAUDE.md), but the content wrapper is .theme-dark with no
 * background of its own: the text always sits on the black overlay or
 * the dark fallback, so links and buttons in the WYSIWYG need the dark
 * scope's colors to stay legible.
 */

$content       = get_sub_field( 'content' );
$background_id = get_sub_field( 'background_image' );
$alignment     = get_sub_field( 'alignment' );
$alignment     = $alignment ? $alignment : 'center';

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $background_id ) {
	return;
}

$align_classes = match ( $alignment ) {
	'left'  => 'items-start text-left',
	'right' => 'items-end text-right',
	default => 'items-center text-center',
};
?>
<section
	class="tempo-hero relative isolate flex min-h-[70vh] <?php echo esc_attr( $align_classes ); ?> bg-foreground text-background"
	data-component="hero"
>
	<?php if ( $background_id ) : ?>
		<?php
		echo wp_get_attachment_image(
			$background_id,
			'tempo-wide',
			false,
			array(
				'class'         => 'absolute inset-0 -z-10 h-full w-full object-cover',
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="absolute inset-0 -z-10 bg-black/50"></div>
	<?php endif; ?>

	<?php if ( $content ) : ?>
		<div data-hero-content class="theme-dark fade-in tempo-prose mx-auto w-full max-w-3xl px-6 py-24 text-foreground-fill">
			<?php
			// apply_filters (not a raw echo) so shortcodes/embeds still
			// process, matching core the_content() behavior.
			echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
			?>
		</div>
	<?php endif; ?>
</section>
