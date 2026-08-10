<?php
/**
 * Site footer.
 *
 * @package Tempo
 */

$footer_logo_id     = tempo_option( 'footer_logo' );
$social_links       = tempo_option( 'social_links', array() );
$address            = tempo_option( 'address' );
$phone              = tempo_option( 'phone' );
$email              = tempo_option( 'email' );
$copyright_override = tempo_option( 'copyright_override' );
$privacy_policy_url = get_privacy_policy_url();
$platform_labels    = tempo_get_social_platforms();
?>
<footer class="site-footer">

	<div class="theme-dark bg-background-fill text-foreground-fill">
		<div class="tempo-container py-16">
			<div class="grid grid-cols-1 gap-12 md:grid-cols-[3fr_2fr_2fr_2fr]">

				<div class="flex flex-col items-center gap-4">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block">
						<?php if ( $footer_logo_id ) : ?>
							<?php
							echo wp_get_attachment_image(
								$footer_logo_id,
								'medium',
								false,
								array(
									'class' => 'h-12 w-auto max-w-[200px]',
									'alt'   => get_bloginfo( 'name' ),
								)
							);
							?>
						<?php else : ?>
							<span class="text-lg font-bold text-foreground-fill"><?php bloginfo( 'name' ); ?></span>
						<?php endif; ?>
					</a>

					<?php if ( ! empty( $social_links ) ) : ?>
						<ul class="flex items-center gap-4">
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
										class="block h-5 w-5 text-foreground-fill duration-300 hover:opacity-75"
										aria-label="<?php echo esc_attr( $label ); ?>"
									>
										<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted, theme-authored inline SVG from tempo_get_social_icon(), not user input. ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<div class="text-center md:text-left">
					<h2 class="text-sm font-semibold uppercase tracking-wide text-muted-foreground-fill">
						<?php esc_html_e( 'Location', 'tempo' ); ?>
					</h2>
					<div class="mt-4 space-y-2 text-sm">
						<?php if ( $address ) : ?>
							<p class="whitespace-pre-line"><?php echo esc_html( $address ); ?></p>
						<?php endif; ?>
						<?php if ( $phone ) : ?>
							<p>
								<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="duration-300 hover:underline">
									<?php echo esc_html( $phone ); ?>
								</a>
							</p>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<p>
								<a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>" class="duration-300 hover:underline">
									<?php echo esc_html( antispambot( $email ) ); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>
				</div>

				<div class="text-center md:text-left">
					<h2 class="text-sm font-semibold uppercase tracking-wide text-muted-foreground-fill">
						<?php echo esc_html( tempo_get_nav_menu_name( 'footer_1', __( 'Menu', 'tempo' ) ) ); ?>
					</h2>
					<nav class="mt-4" aria-label="<?php esc_attr_e( 'Footer Menu 1', 'tempo' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer_1',
								'container'      => false,
								'menu_class'     => 'flex flex-col items-center gap-2 text-sm md:items-start',
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				</div>

				<div class="text-center md:text-left">
					<h2 class="text-sm font-semibold uppercase tracking-wide text-muted-foreground-fill">
						<?php echo esc_html( tempo_get_nav_menu_name( 'footer_2', __( 'Menu', 'tempo' ) ) ); ?>
					</h2>
					<nav class="mt-4" aria-label="<?php esc_attr_e( 'Footer Menu 2', 'tempo' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer_2',
								'container'      => false,
								'menu_class'     => 'flex flex-col items-center gap-2 text-sm md:items-start',
								'fallback_cb'    => false,
							)
						);
						?>
					</nav>
				</div>

			</div>
		</div>
	</div>

	<div class="theme-light bg-background-fill text-foreground-fill border-t border-border-fill">
		<div class="tempo-container py-6">
			<div class="flex flex-col items-center justify-between gap-2 text-sm text-muted-foreground-fill md:flex-row">
				<p>
					<?php if ( $copyright_override ) : ?>
						<?php echo esc_html( $copyright_override ); ?>
					<?php else : ?>
						&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
						<?php esc_html_e( 'All rights reserved.', 'tempo' ); ?>
					<?php endif; ?>
					<?php if ( $privacy_policy_url ) : ?>
						<span aria-hidden="true">&middot;</span>
						<a href="<?php echo esc_url( $privacy_policy_url ); ?>" class="duration-300 hover:underline">
							<?php esc_html_e( 'Privacy Policy', 'tempo' ); ?>
						</a>
					<?php endif; ?>
				</p>
				<p>
					<a href="https://sethwills.com" target="_blank" rel="noopener noreferrer" class="duration-300 hover:underline">
						<?php echo esc_html( 'Designed & Developed by Seth Wills' ); ?>
						<span class="sr-only">(<?php esc_html_e( 'opens in a new tab', 'tempo' ); ?>)</span>
					</a>
				</p>
			</div>
		</div>
	</div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
