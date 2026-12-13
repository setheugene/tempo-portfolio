<?php
/**
 * Render for the Vertical Marquee component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field() is available directly. Always escape output.
 *
 * Left column: the marquee. The outlined row and its check circle are
 * fixed in the vertical centre of the viewport; the list moves behind
 * them. vertical-marquee.js only ever changes the list's --vm-index
 * (which row is centred) and clones rows so the loop is seamless. The
 * positioning and the slide itself are CSS (vertical-marquee.css).
 * Without JS the first line just sits in the outlined row.
 *
 * Right column: from lg up the photo backdrop bleeds from the column's
 * left edge to the viewport's right edge and the full section height
 * (the column turns position: static, so the backdrop's absolute
 * positioning resolves against the section). Below lg it's a rounded
 * panel behind the card, inside the container.
 */

$style = get_sub_field( 'style' );
$style = $style ? $style : 'dark';

$card_style = get_sub_field( 'card_style' );
$card_style = $card_style ? $card_style : 'light';

$items = get_sub_field( 'items' );
$items = $items ? $items : array();

// Keep only the text of rows an editor actually filled in.
$items = array_values(
	array_filter(
		array_map( static fn( $item ) => trim( (string) ( $item['text'] ?? '' ) ), $items ),
		'strlen'
	)
);

$image_id = get_sub_field( 'image' );
$content  = get_sub_field( 'content' );

// Nothing filled out at all — don't render an empty section.
if ( ! $items && ! $image_id && ! $content ) {
	return;
}

$has_panel = $image_id || $content;
?>
<section
	class="tempo-vertical-marquee theme-spacing theme-<?php echo esc_attr( $style ); ?> tempo-container relative isolate overflow-clip bg-background-fill text-foreground-fill"
	data-component="vertical-marquee"
>
	<div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
		<?php if ( $items ) : ?>
			<div class="tempo-vertical-marquee-viewport relative <?php echo $has_panel ? '' : 'lg:col-span-2'; ?>">
				<div class="tempo-vertical-marquee-mask absolute inset-0 overflow-hidden">
					<ul role="list" class="tempo-vertical-marquee-list" data-vm-list>
						<?php foreach ( $items as $index => $text ) : ?>
							<li class="tempo-vertical-marquee-item flex items-center px-5 font-heading text-heading-6 text-heading-fill"<?php echo 0 === $index ? ' data-vm-active' : ''; ?>>
								<span class="tempo-vertical-marquee-text"><?php echo esc_html( $text ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>

				<?php // The fixed outlined row and check circle. Decorative: the list itself carries the text. ?>
				<div class="tempo-vertical-marquee-frame pointer-events-none absolute inset-x-0 top-1/2 flex -translate-y-1/2 items-center rounded-md border border-foreground-fill px-5" aria-hidden="true">
					<svg class="tempo-vertical-marquee-check size-5 shrink-0 text-heading-fill" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" data-vm-check>
						<circle cx="10" cy="10" r="9.5" />
						<path d="M6 10.4 8.6 13 14 7.4" stroke-width="1.5" pathLength="1" />
					</svg>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( $has_panel ) : ?>
			<div class="relative flex items-center p-6 sm:p-10 lg:static lg:px-0 lg:py-10 lg:pl-16 <?php echo $items ? '' : 'lg:col-start-2'; ?>">
				<div class="tempo-vertical-marquee-backdrop absolute inset-0 -z-10 overflow-hidden rounded-md lg:inset-y-0 lg:right-0 lg:left-[calc(50%+1rem)] lg:rounded-none<?php echo $image_id ? ' has-image' : ''; ?>">
					<?php
					if ( $image_id ) {
						echo wp_get_attachment_image(
							$image_id,
							'large',
							false,
							array(
								'class'   => 'absolute inset-0 size-full object-cover',
								'sizes'   => '(min-width: 1024px) 50vw, 100vw',
								'loading' => 'lazy',
							)
						);
					}
					?>
					<div class="tempo-vertical-marquee-topo absolute inset-0" aria-hidden="true"></div>
				</div>

				<?php if ( $content ) : ?>
					<div class="theme-<?php echo esc_attr( $card_style ); ?> w-full max-w-lg rounded-md bg-background-fill p-6 text-foreground-fill sm:p-10">
						<div class="fade-in tempo-prose">
							<?php
							// apply_filters (not a raw echo) so shortcodes/embeds still
							// process, matching core the_content() behavior.
							echo apply_filters( 'the_content', $content ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped, WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- invoking core's the_content filter chain, not declaring a new hook.
							?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
