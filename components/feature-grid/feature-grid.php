<?php
/**
 * Render for the Feature Grid component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$headline    = get_sub_field( 'headline' );
$subheadline = get_sub_field( 'subheadline' );

$columns = get_sub_field( 'columns' );
$columns = $columns ? $columns : '3';

$features = get_sub_field( 'features' );
$features = $features ? $features : array();

// Drop rows an editor added but never actually filled out.
$features = array_filter(
	$features,
	static fn( $feature ) => ! empty( $feature['icon'] ) || ! empty( $feature['title'] ) || ! empty( $feature['description'] )
);

// Nothing filled out at all — don't render an empty section.
if ( ! $headline && ! $subheadline && ! $features ) {
	return;
}

$columns_class = match ( $columns ) {
	'2'     => 'sm:grid-cols-2',
	'4'     => 'sm:grid-cols-2 lg:grid-cols-4',
	default => 'sm:grid-cols-2 lg:grid-cols-3',
};
?>
<section class="tempo-feature-grid theme-spacing theme-<?php echo esc_attr( $style ); ?> bg-background-fill text-foreground-fill tempo-container" data-component="feature-grid">
	<?php if ( $headline || $subheadline ) : ?>
		<div class="fade-in mx-auto mb-12 max-w-2xl text-center">
			<?php if ( $headline ) : ?>
				<h2 class="text-3xl font-bold md:text-4xl"><?php echo esc_html( $headline ); ?></h2>
			<?php endif; ?>

			<?php if ( $subheadline ) : ?>
				<p class="mt-4 text-lg text-muted-foreground-fill"><?php echo esc_html( $subheadline ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $features ) : ?>
		<div class="grid grid-cols-1 gap-8 <?php echo esc_attr( $columns_class ); ?>">
			<?php foreach ( $features as $feature ) : ?>
				<div class="flex flex-col items-start">
					<?php if ( ! empty( $feature['icon'] ) ) : ?>
						<?php
						echo wp_get_attachment_image(
							$feature['icon'],
							'full',
							false,
							array(
								'class'   => 'h-12 w-12 object-contain',
								'alt'     => '',
								'loading' => 'lazy',
							)
						);
						?>
					<?php endif; ?>

					<div class="fade-in <?php echo empty( $feature['icon'] ) ? '' : 'mt-4'; ?>">
						<?php if ( ! empty( $feature['title'] ) ) : ?>
							<h3 class="text-xl font-semibold">
								<?php echo esc_html( $feature['title'] ); ?>
							</h3>
						<?php endif; ?>

						<?php if ( ! empty( $feature['description'] ) ) : ?>
							<p class="mt-2 text-muted-foreground-fill"><?php echo esc_html( $feature['description'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
