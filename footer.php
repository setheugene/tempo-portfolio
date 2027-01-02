<?php
/**
 * Site footer (Figma node 2247:1788). Always the dark scope: it has no
 * Style picker, unlike page components. Content comes from Theme
 * Options > Footer (logo, tagline, call to action, copyright) and
 * Information (social links). The middle column is the one Footer Menu
 * location, titled with the menu's Column Heading field (or its name),
 * its links split over two columns.
 *
 * @package Tempo
 */

$footer_logo_id     = tempo_option( 'footer_logo' );
$footer_tagline     = tempo_option( 'footer_tagline' );
$footer_cta_title   = tempo_option( 'footer_cta_title' );
$footer_cta_link    = tempo_option( 'footer_cta_link', array() );
$footer_cta_url     = is_array( $footer_cta_link ) ? ( $footer_cta_link['url'] ?? '' ) : '';
$footer_cta_label   = is_array( $footer_cta_link ) ? ( $footer_cta_link['title'] ?? '' ) : '';
$footer_cta_target  = is_array( $footer_cta_link ) ? ( $footer_cta_link['target'] ?? '' ) : '';
$social_links       = tempo_option( 'social_links', array() );
$copyright_override = tempo_option( 'copyright_override' );
$privacy_policy_url = get_privacy_policy_url();
$platform_labels    = tempo_get_social_platforms();

$footer_menu_location = 'footer_1';
$footer_menu_rows     = 0;

if ( has_nav_menu( $footer_menu_location ) ) {
	$footer_menu_ids   = get_nav_menu_locations();
	$footer_menu_items = wp_get_nav_menu_items( $footer_menu_ids[ $footer_menu_location ] );
	$footer_top_items  = is_array( $footer_menu_items )
		? array_filter( $footer_menu_items, static fn( $item ) => 0 === (int) $item->menu_item_parent )
		: array();

	// Links fill two columns top to bottom at every width, the first column taking the odd one.
	$footer_menu_rows = (int) ceil( count( $footer_top_items ) / 2 );
}
?>
<footer class="site-footer theme-dark relative overflow-clip bg-background-fill text-foreground-fill">
	<div class="tempo-footer-topo pointer-events-none absolute inset-0" aria-hidden="true"></div>

	<div class="tempo-container relative pt-16 pb-3 lg:pt-10">
		<div class="grid grid-cols-1 items-center gap-12 text-center lg:grid-cols-3 lg:gap-8">

			<div class="flex justify-center lg:justify-start lg:pl-8">
				<div class="flex flex-col items-center gap-2">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block" rel="home">
						<?php if ( $footer_logo_id ) : ?>
							<?php
							echo wp_get_attachment_image(
								$footer_logo_id,
								'medium',
								false,
								array(
									'class' => 'h-14 w-auto max-w-[280px]',
									'alt'   => get_bloginfo( 'name' ),
								)
							);
							?>
						<?php else : ?>
							<span class="font-heading text-heading-3 font-semibold tracking-[-0.05em] text-heading-fill"><?php bloginfo( 'name' ); ?></span>
						<?php endif; ?>
					</a>
					<?php if ( $footer_tagline ) : ?>
						<p class="text-center font-heading text-heading-6 text-heading-fill">
							<?php echo wp_kses( $footer_tagline, array( 'br' => array() ) ); ?>
						</p>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $footer_menu_rows ) : ?>
				<?php $menu_name = tempo_get_footer_menu_heading( $footer_menu_location, __( 'Footer Menu', 'tempo' ) ); ?>
				<nav class="mx-auto w-full max-w-sm text-left lg:max-w-none" aria-label="<?php echo esc_attr( $menu_name ); ?>">
					<h2 class="mb-3 border-b border-border-fill pb-1.5 font-sans text-paragraph-lg font-bold text-heading-fill"><?php echo esc_html( $menu_name ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => $footer_menu_location,
							'container'      => false,
							'depth'          => 1,
							'menu_class'     => 'grid grid-flow-col grid-cols-2 grid-rows-[repeat(var(--tempo-footer-menu-rows),auto)] gap-x-8 gap-y-3 [&_a]:duration-300',
							'items_wrap'     => '<ul id="%1$s" class="%2$s" style="--tempo-footer-menu-rows: ' . $footer_menu_rows . '">%3$s</ul>',
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<?php if ( $footer_cta_title || ( $footer_cta_url && $footer_cta_label ) ) : ?>
				<div class="mx-auto flex w-full max-w-sm flex-col items-center gap-5 lg:col-start-3 lg:mr-8 lg:max-w-[262px]">
					<?php if ( $footer_cta_title ) : ?>
						<h2 class="font-sans text-paragraph-lg font-bold text-heading-fill"><?php echo esc_html( $footer_cta_title ); ?></h2>
					<?php endif; ?>
					<?php if ( $footer_cta_url && $footer_cta_label ) : ?>
						<a
							href="<?php echo esc_url( $footer_cta_url ); ?>"
							class="tempo-btn tempo-btn-primary w-full"
							<?php if ( '_blank' === $footer_cta_target ) : ?>
								target="_blank" rel="noopener noreferrer"
							<?php endif; ?>
						>
							<?php echo esc_html( $footer_cta_label ); ?>
							<?php if ( '_blank' === $footer_cta_target ) : ?>
								<span class="sr-only"><?php esc_html_e( '(opens in a new tab)', 'tempo' ); ?></span>
							<?php endif; ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endif; ?>

		</div>

		<div class="mt-8 flex flex-col-reverse items-center justify-between gap-4 border-t border-border-fill py-6 md:flex-row">
			<p class="flex flex-col items-center gap-2 font-heading text-paragraph-sm md:flex-row md:gap-0">
				<span>
					<?php if ( $copyright_override ) : ?>
						<?php echo esc_html( $copyright_override ); ?>
					<?php else : ?>
						&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
					<?php endif; ?>
				</span>
				<span class="mx-3 hidden md:inline" aria-hidden="true">|</span>
				<span><?php esc_html_e( 'Built on Tempo theme', 'tempo' ); ?></span>
				<?php if ( $privacy_policy_url ) : ?>
					<span class="mx-3 hidden md:inline" aria-hidden="true">|</span>
					<a href="<?php echo esc_url( $privacy_policy_url ); ?>" class="duration-300"><?php esc_html_e( 'Privacy Policy', 'tempo' ); ?></a>
				<?php endif; ?>
			</p>

			<?php if ( ! empty( $social_links ) ) : ?>
				<ul class="flex items-center gap-3" role="list">
					<?php foreach ( $social_links as $social_link ) : ?>
						<?php
						$platform = $social_link['platform'] ?? '';
						$url      = $social_link['url'] ?? '';
						$icon     = $platform ? tempo_get_social_icon( $platform ) : '';

						if ( ! $icon || ! $url ) {
							continue;
						}

						$label = $platform_labels[ $platform ] ?? $platform;
						?>
						<li>
							<a
								href="<?php echo esc_url( $url ); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="block size-8 text-social-button-fill duration-300 hover:opacity-75 [&_svg]:size-full"
							>
								<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted, theme-authored inline SVG from tempo_get_social_icon(), not user input. ?>
								<span class="sr-only">
									<?php
									/* translators: %s: social platform name, e.g. LinkedIn. */
									echo esc_html( sprintf( __( '%s (opens in a new tab)', 'tempo' ), $label ) );
									?>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
