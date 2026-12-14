<?php
/**
 * Render for the Card Content component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * The sticky intro is pure CSS: from lg up it's position: sticky inside
 * the same grid row as the step list, so it pins below the nav while
 * the steps scroll past, and lets go when the row (the last step) ends.
 * Nothing between it and the viewport may set overflow (hidden/auto/
 * scroll), or it would become the sticky element's scroll container
 * and the card would never stick. That's why the section has no
 * overflow-hidden, unlike home-hero.php.
 *
 * Each card (intro, steps, CTA) carries .fade-in itself, so the whole
 * card fades up rather than just its text. The cards sit on top of the
 * section's background, which stays solid; only the section root and
 * the topo layer are never faded.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'accent';

$card_style = get_sub_field( 'card_style' );
$card_style = $card_style ? $card_style : 'dark';

$headline    = get_sub_field( 'headline' );
$intro       = get_sub_field( 'intro' );
$cta_heading = get_sub_field( 'cta_heading' );
$cta_text    = get_sub_field( 'cta_text' );
$cta_url     = get_sub_field( 'cta_url' );
$has_button  = $cta_text && $cta_url;

$steps = get_sub_field( 'steps' );
$steps = $steps ? $steps : array();

// Drop rows an editor added but never filled out, and reindex so the
// automatic 01./02./... numbering has no gaps.
$steps = array_values(
	array_filter(
		$steps,
		static fn( $step ) => ! empty( $step['title'] ) || ! empty( $step['description'] )
	)
);

// Nothing filled out at all — don't render an empty section.
if ( ! $headline && ! $intro && ! $steps && ! $cta_heading && ! $has_button ) {
	return;
}

$card_class = 'theme-' . $card_style . ' bg-background-fill text-foreground-fill rounded-md';
?>
<section
	class="tempo-card-content theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate bg-background-fill text-foreground-fill"
	data-component="card-content"
>
	<?php // The outer layer spans the section; from lg the inner one sticks to the viewport so the lines stay put while the cards scroll (see card-content.css). ?>
	<div class="tempo-bleed pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
		<div class="tempo-card-content-topo"></div>
	</div>

	<?php if ( $headline || $intro || $steps ) : ?>
		<div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
			<?php if ( $headline || $intro ) : ?>
				<div class="tempo-card-content-intro fade-in <?php echo esc_attr( $card_class ); ?> p-6 lg:sticky lg:self-start">
					<div>
						<?php if ( $headline ) : ?>
							<h2 class="text-heading-3 text-heading-fill"><?php echo esc_html( $headline ); ?></h2>
						<?php endif; ?>

						<?php if ( $intro ) : ?>
							<p><?php echo nl2br( esc_html( $intro ) ); ?></p>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $steps ) : ?>
				<ol role="list" class="flex flex-col gap-8 <?php echo ( $headline || $intro ) ? 'lg:col-span-2 lg:pt-30' : 'lg:col-span-3'; ?>">
					<?php foreach ( $steps as $index => $step ) : ?>
						<li class="fade-in <?php echo esc_attr( $card_class ); ?> p-5 md:w-[calc(50%-1rem)] md:even:self-end">
							<div class="flex flex-col gap-8">
								<?php // Decorative: the <ol> already conveys the order to assistive tech. ?>
								<span aria-hidden="true"><?php echo esc_html( sprintf( '%02d.', $index + 1 ) ); ?></span>

								<div>
									<?php if ( ! empty( $step['title'] ) ) : ?>
										<h3 class="text-heading-5 text-heading-fill mb-4 last:mb-0"><?php echo esc_html( $step['title'] ); ?></h3>
									<?php endif; ?>

									<?php if ( ! empty( $step['description'] ) ) : ?>
										<p class="text-paragraph-lg"><?php echo esc_html( $step['description'] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $cta_heading || $has_button ) : ?>
		<div class="fade-in <?php echo esc_attr( $card_class ); ?> p-5 <?php echo ( $headline || $intro || $steps ) ? 'mt-12 md:mt-20' : ''; ?>">
			<div class="flex flex-col items-start gap-5 md:flex-row md:items-center md:justify-between">
				<?php if ( $cta_heading ) : ?>
					<p class="text-heading-5 font-heading mb-0"><?php echo esc_html( $cta_heading ); ?></p>
				<?php endif; ?>

				<?php if ( $has_button ) : ?>
					<a href="<?php echo esc_url( $cta_url ); ?>" class="tempo-btn tempo-btn-primary mt-0 shrink-0">
						<?php echo esc_html( $cta_text ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
