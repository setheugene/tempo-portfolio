<?php
/**
 * Render for the Hero component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly.
 */

$headline      = get_sub_field( 'headline' );
$subheadline   = get_sub_field( 'subheadline' );
$background_id = get_sub_field( 'background_image' );
$alignment     = get_sub_field( 'alignment' );
$alignment     = $alignment ? $alignment : 'center';
$cta_text      = get_sub_field( 'cta_text' );
$cta_url       = get_sub_field( 'cta_url' );

// Nothing filled out at all — don't render an empty section.
if ( ! $headline && ! $subheadline && ! $background_id && ! ( $cta_text && $cta_url ) ) {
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

	<div data-hero-content class="fade-in mx-auto flex max-w-3xl flex-col <?php echo esc_attr( $align_classes ); ?> px-6 py-24">
		<h1 class="text-4xl font-bold md:text-6xl"><?php echo esc_html( $headline ); ?></h1>

		<?php if ( $subheadline ) : ?>
			<p class="mt-4 text-lg text-background/80"><?php echo esc_html( $subheadline ); ?></p>
		<?php endif; ?>

		<?php if ( $cta_text && $cta_url ) : ?>
			<a href="<?php echo esc_url( $cta_url ); ?>" class="tempo-btn tempo-btn-primary mt-8">
				<?php echo esc_html( $cta_text ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
