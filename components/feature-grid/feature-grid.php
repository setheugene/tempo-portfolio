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

$content = get_sub_field( 'content' );

$columns = get_sub_field( 'columns' );
$columns = $columns ? $columns : '3';

$features = get_sub_field( 'features' );
$features = $features ? $features : array();

// Drop rows an editor added but never actually filled out.
$features = array_filter(
	$features,
	static fn( $feature ) => ! empty( $feature['icon'] ) || ! empty( $feature['content'] )
);

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $features ) {
	return;
}

$columns_class = match ( $columns ) {
	'2'     => 'sm:grid-cols-2',
	'4'     => 'sm:grid-cols-2 lg:grid-cols-4',
	default => 'sm:grid-cols-2 lg:grid-cols-3',
};

/**
 * Echo WYSIWYG content through the_content's filters, so shortcodes
 * and embeds still process, matching core the_content() behavior.
 *
 * @param string $html Raw WYSIWYG value.
 */
$tempo_feature_grid_wysiwyg = static function ( string $html ): void {
	echo apply_filters( 'the_content', $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
};
?>
<section class="tempo-feature-grid theme-spacing theme-<?php echo esc_attr( $style ); ?> bg-background-fill text-foreground-fill tempo-container" data-component="feature-grid">
	<?php if ( $content ) : ?>
		<div class="fade-in tempo-prose mx-auto max-w-2xl text-center <?php echo $features ? 'mb-12' : ''; ?>">
			<?php $tempo_feature_grid_wysiwyg( $content ); ?>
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

					<?php if ( ! empty( $feature['content'] ) ) : ?>
						<div class="fade-in tempo-prose <?php echo empty( $feature['icon'] ) ? '' : 'mt-4'; ?>">
							<?php $tempo_feature_grid_wysiwyg( $feature['content'] ); ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
