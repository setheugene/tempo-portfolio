<?php
/**
 * Render for the Membership Cards component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * The cards are a wrapping, centered flex row with gap-8 both ways, so
 * any number of cards just flows onto more rows with the same spacing
 * (an incomplete last row is centered). Cards in one row stretch to the
 * tallest, and the button is pushed to the bottom of each, so buttons
 * line up across a row.
 *
 * Cards take the scope that contrasts with the section's Style
 * (tempo_contrast_scope()), rather than having their own picker.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'light';

$card_style = tempo_contrast_scope( $style );
$title_tag  = tempo_heading_tag( get_sub_field( 'card_title_tag' ), 'h3' );
$heading    = get_sub_field( 'heading' );

$cards = get_sub_field( 'cards' );
$cards = is_array( $cards ) ? $cards : array();

// Drop rows an editor added but never filled out. A button alone has
// nothing to show.
$cards = array_values(
	array_filter(
		$cards,
		static fn( $card ) => ! empty( $card['title'] ) || ! empty( $card['price'] ) || ! empty( $card['features'] )
	)
);

// Nothing filled out at all — don't render an empty section.
if ( ! $heading && ! $cards ) {
	return;
}

/**
 * Echo WYSIWYG content through the_content's filters, so shortcodes
 * and embeds still process, matching core the_content() behavior.
 *
 * @param string $html Raw WYSIWYG value.
 */
$tempo_membership_cards_wysiwyg = static function ( string $html ): void {
	echo apply_filters( 'the_content', $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
};
?>
<section
	class="tempo-membership-cards theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container bg-background-fill text-foreground-fill"
	data-component="membership-cards"
>
	<?php if ( $heading ) : ?>
		<div class="fade-in tempo-prose text-center <?php echo $cards ? 'mb-10' : ''; ?>">
			<?php $tempo_membership_cards_wysiwyg( $heading ); ?>
		</div>
	<?php endif; ?>

	<?php if ( $cards ) : ?>
		<ul role="list" class="mx-auto flex w-full max-w-5xl flex-wrap justify-center gap-8">
			<?php
			foreach ( $cards as $card ) :
				$button  = ! empty( $card['button']['url'] ) ? $card['button'] : null;
				$new_tab = $button && '_blank' === ( $card['button']['target'] ?? '' );
				?>
				<li class="theme-<?php echo esc_attr( $card_style ); ?> flex w-full flex-col rounded-md bg-background-fill px-6 py-7 text-foreground-fill md:w-[calc((100%-2rem)/2)] lg:w-[calc((100%-4rem)/3)]">
					<div class="fade-in flex flex-1 flex-col gap-24">
						<div class="flex flex-col gap-3">
							<?php if ( ! empty( $card['title'] ) || ! empty( $card['badge'] ) ) : ?>
								<div class="flex items-center justify-between gap-3">
									<?php if ( ! empty( $card['title'] ) ) : ?>
										<<?php echo esc_html( $title_tag ); ?> class="mb-0 font-sans text-paragraph-lg font-normal text-heading-fill"><?php echo esc_html( $card['title'] ); ?></<?php echo esc_html( $title_tag ); ?>>
									<?php endif; ?>

									<?php if ( ! empty( $card['badge'] ) ) : ?>
										<?php // leading-none + equal padding: at line-height 1, Inter's cap height sits exactly mid-box, so the label centers both ways. ?>
										<span class="ml-auto inline-flex shrink-0 items-center justify-center rounded-full bg-pill-fill px-2 py-1 text-center text-xs leading-none text-pill-foreground-fill"><?php echo esc_html( $card['badge'] ); ?></span>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<?php if ( ! empty( $card['price'] ) || ! empty( $card['features'] ) ) : ?>
								<div class="flex flex-col gap-6">
									<?php if ( ! empty( $card['price'] ) ) : ?>
										<p class="mb-0 font-heading text-heading-4 text-heading-fill"><?php echo esc_html( $card['price'] ); ?></p>
									<?php endif; ?>

									<?php if ( ! empty( $card['features'] ) ) : ?>
										<div class="tempo-prose">
											<?php $tempo_membership_cards_wysiwyg( $card['features'] ); ?>
										</div>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>

						<?php if ( $button ) : ?>
							<a
								href="<?php echo esc_url( $button['url'] ); ?>"
								class="tempo-btn tempo-btn-primary mt-auto w-full"
								<?php if ( $new_tab ) : ?>
									target="_blank" rel="noopener noreferrer"
								<?php endif; ?>
							><?php echo esc_html( ! empty( $button['title'] ) ? $button['title'] : __( 'Learn more', 'tempo' ) ); ?></a>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
