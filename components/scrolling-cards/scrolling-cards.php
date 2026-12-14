<?php
/**
 * Render for the Scrolling Cards component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * The sticky intro card is pure CSS: from lg up it's position: sticky
 * inside the same grid row as the card column, so it pins 40px below
 * the nav while the cards scroll past, and lets go when the row (the
 * last card) ends. Its height is the viewport minus the nav and 40px
 * above + 40px below (scrolling-cards.css). Nothing between it and
 * the viewport may set overflow (hidden/auto/scroll), or it would
 * become the sticky element's scroll container and the card would
 * never stick, so the section has no overflow-hidden.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$card_style = get_sub_field( 'card_style' );
$card_style = $card_style ? $card_style : 'dark';

$content = get_sub_field( 'content' );

// Download button: text + an ACF File field (array: 'url', 'filename',
// ...). It needs both to render.
$button_text = get_sub_field( 'button_text' );
$button_file = get_sub_field( 'button_file' );
$has_button  = $button_text && is_array( $button_file ) && ! empty( $button_file['url'] );
$has_intro   = $content || $has_button;

$cards = get_sub_field( 'cards' );
$cards = $cards ? $cards : array();

// Drop rows an editor added but never filled out.
$cards = array_values(
	array_filter(
		$cards,
		static fn( $card ) => ! empty( $card['content'] )
	)
);

// Nothing filled out at all — don't render an empty section.
if ( ! $has_intro && ! $cards ) {
	return;
}

$card_class = 'theme-' . $card_style . ' bg-background-fill text-foreground-fill rounded-md';
?>
<section
	class="tempo-scrolling-cards theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate bg-background-fill text-foreground-fill"
	data-component="scrolling-cards"
>
	<div class="tempo-scrolling-cards-topo tempo-bleed pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

	<div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
		<?php if ( $has_intro ) : ?>
			<?php // justify-between pins the button to the bottom once the card is viewport-tall (lg); gap-8 is the 32px minimum above it. ?>
			<div class="tempo-scrolling-cards-intro <?php echo esc_attr( $card_class ); ?> flex flex-col justify-between gap-8 p-6 sm:p-10 lg:sticky lg:col-span-5 lg:self-start">
				<?php if ( $content ) : ?>
					<div class="fade-in tempo-prose">
						<?php
						// apply_filters (not a raw echo) so shortcodes/embeds still
						// process, matching core the_content() behavior.
						echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
						?>
					</div>
				<?php endif; ?>

				<?php if ( $has_button ) : ?>
					<div class="fade-in">
						<?php
						// download saves the file instead of opening it. Browsers only
						// honor it for same-origin URLs, which Media Library files are
						// (an offloaded/CDN library would open the file instead).
						?>
						<a
							href="<?php echo esc_url( $button_file['url'] ); ?>"
							class="tempo-btn tempo-btn-primary"
							download="<?php echo esc_attr( ! empty( $button_file['filename'] ) ? $button_file['filename'] : '' ); ?>"
						><?php echo esc_html( $button_text ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $cards ) : ?>
			<div class="flex flex-col gap-10 <?php echo $has_intro ? 'lg:col-span-7' : 'lg:col-span-8 lg:col-start-3'; ?>">
				<?php foreach ( $cards as $card ) : ?>
					<div class="<?php echo esc_attr( $card_class ); ?> p-6 sm:p-8">
						<div class="fade-in tempo-prose">
							<?php
							// apply_filters (not a raw echo) so shortcodes/embeds still
							// process, matching core the_content() behavior.
							echo apply_filters( 'the_content', $card['content'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
							?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
