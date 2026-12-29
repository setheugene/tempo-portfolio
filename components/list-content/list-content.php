<?php
/**
 * Render for the List Content component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 *
 * The topo lines sit on the section; the card is a solid
 * background-fill surface on top of them, so the lines only show
 * around it. The card heading runs full width across the top of the
 * card, inside the intro block so no divider falls between it and the
 * intro columns. The intro row and every list row share one column
 * template from lg up, so the intro's right column lines up with the
 * rows' descriptions.
 *
 * A linked row uses a stretched link: the <a> wraps only the title
 * (so its accessible name is the title, not the whole row) and its
 * ::after covers the row, making the full row clickable. The arrow is
 * decorative and nudges right on hover via the row's group class
 * (list-content.css).
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'accent';

$heading          = get_sub_field( 'heading' );
$card_heading     = get_sub_field( 'card_heading' );
$card_heading_tag = tempo_heading_tag( get_sub_field( 'card_heading_tag' ), 'h3' );
$intro_left       = get_sub_field( 'intro_left' );
$intro_right      = get_sub_field( 'intro_right' );
$item_tag         = tempo_heading_tag( get_sub_field( 'item_heading_tag' ), 'h3' );
$has_intro        = $card_heading || $intro_left || $intro_right;

$items = get_sub_field( 'items' );
$items = is_array( $items ) ? $items : array();

// Drop rows an editor added but never filled out (a link alone has
// nothing to show), and reindex so the 01/02/... numbering has no gaps.
$items = array_values(
	array_filter(
		$items,
		static fn( $item ) => ! empty( $item['heading'] ) || ! empty( $item['description'] )
	)
);

// Nothing filled out at all — don't render an empty section.
if ( ! $heading && ! $has_intro && ! $items ) {
	return;
}

// Shared by the intro row and the list rows: title | description | arrow.
// The arrow column has a fixed width (from lg: 32px arrow + 24px right
// padding) so rows with and without an arrow resolve the fr columns
// identically, so every description starts at the same x. A row
// without a link has no arrow, and its description runs on through the
// arrow column to the card's edge. Below lg the arrow sits beside the
// title and the description runs full width under both.
$columns = 'grid grid-cols-[minmax(0,1fr)_2.75rem] gap-x-5 md:gap-x-8 gap-y-5 lg:grid-cols-[minmax(0,634fr)_minmax(0,357fr)_3.5rem]';

/**
 * Echo WYSIWYG content through the_content's filters, so shortcodes
 * and embeds still process, matching core the_content() behavior.
 *
 * @param string $content Raw WYSIWYG value.
 */
$tempo_list_content_wysiwyg = static function ( string $content ): void {
	echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
};
?>
<section
	class="tempo-list-content theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate overflow-clip bg-background-fill text-foreground-fill"
	data-component="list-content"
>
	<div class="tempo-list-content-topo tempo-bleed pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>

	<?php if ( $heading ) : ?>
		<div class="fade-in tempo-prose text-center <?php echo ( $has_intro || $items ) ? 'mb-7' : ''; ?>">
			<?php $tempo_list_content_wysiwyg( $heading ); ?>
		</div>
	<?php endif; ?>

	<?php if ( $has_intro || $items ) : ?>
		<div class="flex flex-col divide-y divide-border-fill rounded-md bg-background-fill p-6 md:p-8">
			<?php if ( $has_intro ) : ?>
				<div class="pb-8 last:pb-0">
					<?php if ( $card_heading ) : ?>
						<<?php echo esc_html( $card_heading_tag ); ?> class="fade-in text-heading-1 text-keyphrase-fill <?php echo ( $intro_left || $intro_right ) ? 'mb-4' : ''; ?>"><?php echo esc_html( $card_heading ); ?></<?php echo esc_html( $card_heading_tag ); ?>>
					<?php endif; ?>

					<?php if ( $intro_left || $intro_right ) : ?>
						<div class="<?php echo esc_attr( $columns ); ?> items-center">
							<?php if ( $intro_left ) : ?>
								<div class="fade-in tempo-prose col-span-2 lg:col-span-1">
									<?php $tempo_list_content_wysiwyg( $intro_left ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $intro_right ) : ?>
								<div class="fade-in tempo-prose col-span-2 <?php echo $intro_left ? '' : 'lg:col-start-2'; ?>">
									<?php $tempo_list_content_wysiwyg( $intro_right ); ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $items ) : ?>
				<ol role="list" class="flex flex-col divide-y divide-border-fill">
					<?php
					foreach ( $items as $index => $item ) :
						$item_link  = ! empty( $item['link']['url'] ) ? $item['link'] : null;
						$new_tab    = $item_link && '_blank' === ( $item_link['target'] ?? '' );
						$item_class = ( $has_intro || $index > 0 ) ? 'pt-8' : '';
						?>
						<li class="tempo-list-content-item <?php echo $item_link ? 'relative' : ''; ?> pb-8 last:pb-0 <?php echo esc_attr( $item_class ); ?>">
							<div class="fade-in <?php echo esc_attr( $columns ); ?>">
								<div class="<?php echo $item_link ? '' : 'col-span-2'; ?> flex flex-col items-start gap-3 md:flex-row md:gap-8 lg:col-span-1">
									<?php // Decorative: the <ol> already conveys the order to assistive tech. ?>
									<span class="text-heading-6 font-heading w-[35px] shrink-0 text-keyphrase-fill" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $index + 1 ) ); ?></span>

									<?php if ( ! empty( $item['heading'] ) ) : ?>
										<<?php echo esc_html( $item_tag ); ?> class="text-heading-4 text-heading-fill">
											<?php if ( $item_link ) : ?>
												<a
													href="<?php echo esc_url( $item_link['url'] ); ?>"
													class="tempo-list-content-link text-heading-fill no-underline hover:text-heading-fill"
													<?php if ( $new_tab ) : ?>
														target="_blank" rel="noopener noreferrer"
													<?php endif; ?>
												><?php echo nl2br( esc_html( $item['heading'] ) ); ?></a>
											<?php else : ?>
												<?php echo nl2br( esc_html( $item['heading'] ) ); ?>
											<?php endif; ?>
										</<?php echo esc_html( $item_tag ); ?>>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $item['description'] ) ) : ?>
									<?php // Without a link there's no arrow, so from lg the description also takes the arrow column, out to the card's right edge. ?>
									<p class="text-paragraph-lg col-span-2 <?php echo $item_link ? 'lg:col-span-1' : 'lg:col-span-2'; ?>"><?php echo nl2br( esc_html( $item['description'] ) ); ?></p>
								<?php endif; ?>

								<?php if ( $item_link ) : ?>
									<span class="col-start-2 row-start-1 flex items-center justify-end pr-3 text-keyphrase-fill lg:col-start-3 lg:self-stretch lg:pr-6" aria-hidden="true">
										<svg class="tempo-list-content-arrow h-5 w-8" viewBox="0 0 34 22.6575" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M23.1111 21.3287L32 11.3287L23.1111 1.32873M32 11.3287H0" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/>
										</svg>
									</span>
								<?php endif; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ol>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
