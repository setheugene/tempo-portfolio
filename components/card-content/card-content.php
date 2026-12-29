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

$content     = get_sub_field( 'content' );
$cta_content = get_sub_field( 'cta_content' );

$steps = get_sub_field( 'steps' );
$steps = $steps ? $steps : array();

// Drop rows an editor added but never filled out, and reindex so the
// automatic 01./02./... numbering has no gaps.
$steps = array_values(
	array_filter(
		$steps,
		static fn( $step ) => ! empty( $step['content'] )
	)
);

// Nothing filled out at all — don't render an empty section.
if ( ! $content && ! $steps && ! $cta_content ) {
	return;
}

$card_class = 'theme-' . $card_style . ' bg-background-fill text-foreground-fill rounded-md';

/**
 * Echo WYSIWYG content through the_content's filters, so shortcodes
 * and embeds still process, matching core the_content() behavior.
 *
 * @param string $html Raw WYSIWYG value.
 */
$tempo_card_content_wysiwyg = static function ( string $html ): void {
	echo apply_filters( 'the_content', $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
};
?>
<section
	class="tempo-card-content theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate bg-background-fill text-foreground-fill"
	data-component="card-content"
>
	<?php // The outer layer spans the section; from lg the inner one sticks to the viewport so the lines stay put while the cards scroll (see card-content.css). ?>
	<div class="tempo-bleed pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
		<div class="tempo-card-content-topo"></div>
	</div>

	<?php if ( $content || $steps ) : ?>
		<div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
			<?php if ( $content ) : ?>
				<div class="tempo-card-content-intro fade-in tempo-prose <?php echo esc_attr( $card_class ); ?> p-6 lg:sticky lg:self-start">
					<?php $tempo_card_content_wysiwyg( $content ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $steps ) : ?>
				<ol role="list" class="flex flex-col gap-8 <?php echo $content ? 'lg:col-span-2 lg:pt-30' : 'lg:col-span-3'; ?>">
					<?php foreach ( $steps as $index => $step ) : ?>
						<li class="fade-in <?php echo esc_attr( $card_class ); ?> p-5 md:w-[calc(50%-1rem)] md:even:self-end">
							<div class="flex flex-col gap-8">
								<?php // Decorative: the <ol> already conveys the order to assistive tech. ?>
								<span aria-hidden="true"><?php echo esc_html( sprintf( '%02d.', $index + 1 ) ); ?></span>

								<div class="tempo-prose">
									<?php $tempo_card_content_wysiwyg( $step['content'] ); ?>
								</div>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $cta_content ) : ?>
		<?php // From md, a trailing button sits to the right of the text (card-content.css). ?>
		<div class="tempo-card-content-cta fade-in tempo-prose <?php echo esc_attr( $card_class ); ?> p-5 <?php echo ( $content || $steps ) ? 'mt-12 md:mt-20' : ''; ?>">
			<?php $tempo_card_content_wysiwyg( $cta_content ); ?>
		</div>
	<?php endif; ?>
</section>
