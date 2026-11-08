<?php
/**
 * Render for the Left Right component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$image_id = get_sub_field( 'image' );

$image_position = get_sub_field( 'image_position' );
$image_position = $image_position ? $image_position : 'left';

$headline = get_sub_field( 'headline' );
$content  = get_sub_field( 'content' );

// Nothing filled out at all — don't render an empty section.
if ( ! $image_id && ! $headline && ! $content ) {
	return;
}

$row_class = 'right' === $image_position ? 'md:flex-row-reverse' : 'md:flex-row';
?>
<section class="tempo-image-text theme-spacing theme-<?php echo esc_attr( $style ); ?> bg-background-fill text-foreground-fill tempo-container" data-component="image-text">
	<div class="flex flex-col items-center gap-8 <?php echo esc_attr( $row_class ); ?>">
		<?php if ( $image_id ) : ?>
			<div class="w-full md:w-1/2">
				<?php
				echo wp_get_attachment_image(
					$image_id,
					'tempo-card',
					false,
					array(
						'class'   => 'h-auto w-full rounded-lg object-cover',
						'loading' => 'lazy',
					)
				);
				?>
			</div>
		<?php endif; ?>

		<div class="fade-in w-full md:w-1/2">
			<?php if ( $headline ) : ?>
				<h2 class="text-3xl font-bold md:text-4xl"><?php echo esc_html( $headline ); ?></h2>
			<?php endif; ?>

			<?php if ( $content ) : ?>
				<div class="tempo-prose mt-4">
					<?php
					// apply_filters (not a raw echo) so shortcodes/embeds in the
					// WYSIWYG content still process, matching core the_content()
					// behavior.
					echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
					?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
