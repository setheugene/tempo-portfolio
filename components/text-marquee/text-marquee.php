<?php
/**
 * Render for the Text Marquee component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * The loop is pure CSS (see text-marquee.css): the track holds two
 * identical sets side by side and slides from -50% to 0, so the moment
 * the first set has fully scrolled in, the track snaps back to an
 * identical frame. That only stays seamless while one set is at least
 * as wide as the viewport, so a short term list is repeated within each
 * set until its estimated width clears $min_set_width.
 * The estimate is deliberately generous, since CSS alone can't measure
 * text width; overshooting only costs a few extra DOM nodes.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$rows  = get_sub_field( 'terms' );
$rows  = $rows ? $rows : array();
$terms = array();

// Drop rows an editor added but never filled out.
foreach ( $rows as $row ) {
	$text = isset( $row['text'] ) ? trim( (string) $row['text'] ) : '';
	if ( '' !== $text ) {
		$terms[] = $text;
	}
}

// Nothing filled out at all — don't render an empty strip.
if ( ! $terms ) {
	return;
}

// Width estimate for one pass through the terms, in px: heading-6 text
// (20px Sora semibold, roughly 12px per character) plus each term's
// trailing 32px gap + 12px dot + 32px gap.
$char_width = 12;
$item_extra = 32 + 12 + 32;
$pass_width = 0;
foreach ( $terms as $phrase ) {
	$pass_width += mb_strlen( $phrase ) * $char_width + $item_extra;
}

// Comfortably wider than a 2560px ultrawide viewport, since the per-character
// estimate above can run ~10% high or low depending on the copy.
$min_set_width = 3200;
$passes        = max( 1, (int) ceil( $min_set_width / $pass_width ) );

// Constant scroll speed regardless of how much text there is: duration
// scales with the distance one set travels.
$speed_px_per_s = 50;
$duration       = round( ( $pass_width * $passes ) / $speed_px_per_s, 1 );

/**
 * One set of terms. Only the first pass of the first set is exposed to
 * assistive tech; every repeat is aria-hidden and marked
 * data-marquee-repeat so the reduced-motion fallback can hide it.
 *
 * @param string[] $terms     The editor's terms.
 * @param int      $passes    How many times to repeat them in this set.
 * @param bool     $duplicate Whether this whole set is the looping copy.
 */
$render_set = static function ( array $terms, int $passes, bool $duplicate ): void {
	?>
	<ul class="tempo-marquee-set m-0 flex shrink-0 items-center gap-8 pe-8" <?php echo $duplicate ? 'aria-hidden="true" data-marquee-repeat' : ''; ?>>
		<?php for ( $pass = 0; $pass < $passes; $pass++ ) : ?>
			<?php foreach ( $terms as $phrase ) : ?>
				<li class="flex shrink-0 items-center gap-8" <?php echo ( ! $duplicate && $pass > 0 ) ? 'aria-hidden="true" data-marquee-repeat' : ''; ?>>
					<span class="text-heading-6 font-heading text-heading-fill whitespace-nowrap"><?php echo esc_html( $phrase ); ?></span>
					<span class="size-3 shrink-0 rounded-full bg-icon-fill" aria-hidden="true"></span>
				</li>
			<?php endforeach; ?>
		<?php endfor; ?>
	</ul>
	<?php
};
?>
<section class="tempo-text-marquee theme-<?php echo esc_attr( $style ); ?> bg-background-fill text-foreground-fill overflow-hidden py-3" data-component="text-marquee" style="--tempo-marquee-duration: <?php echo esc_attr( $duration ); ?>s;">
	<div class="tempo-marquee-track flex w-max">
		<?php
		$render_set( $terms, $passes, false );
		$render_set( $terms, $passes, true );
		?>
	</div>
</section>
