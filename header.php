<?php
/**
 * Site header.
 *
 * @package Tempo
 */

$nav_logo_id  = tempo_option( 'nav_logo' );
$primary_tree = tempo_get_primary_nav_tree();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-primary focus:px-4 focus:py-2 focus:text-primary-foreground" href="#primary">
	<?php esc_html_e( 'Skip to content', 'tempo' ); ?>
</a>

<header class="site-header fixed inset-x-0 top-0 z-40 border-b border-border-fill">

	<!-- Desktop (>= lg): top row, theme-light -->
	<div class="theme-light bg-background-fill text-foreground-fill hidden lg:block">
		<div class="tempo-container py-4">
			<div class="flex items-center justify-between">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block">
					<?php if ( $nav_logo_id ) : ?>
						<?php
						echo wp_get_attachment_image(
							$nav_logo_id,
							'medium',
							false,
							array(
								'class' => 'h-10 w-auto max-w-[180px]',
								'alt'   => get_bloginfo( 'name' ),
							)
						);
						?>
					<?php else : ?>
						<span class="text-lg font-bold text-foreground-fill"><?php bloginfo( 'name' ); ?></span>
					<?php endif; ?>
				</a>

				<nav aria-label="<?php esc_attr_e( 'Secondary', 'tempo' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'secondary',
							'container'      => false,
							'items_wrap'     => '<ul class="flex items-center gap-4 text-sm font-medium">%3$s</ul>',
							'fallback_cb'    => false,
						)
					);
					?>
				</nav>
			</div>
		</div>
	</div>

	<!-- Desktop (>= lg): bottom row, theme-accent, centered Primary menu -->
	<div class="tempo-nav-row theme-accent bg-background-fill hidden lg:block">
		<div class="tempo-container py-3">
			<nav aria-label="<?php esc_attr_e( 'Primary', 'tempo' ); ?>">
				<ul class="flex items-center justify-center gap-8 text-sm font-medium text-foreground-fill">
					<?php foreach ( $primary_tree as $node ) : ?>
						<?php tempo_render_primary_nav_item( $node ); ?>
					<?php endforeach; ?>
				</ul>
			</nav>
		</div>
	</div>

	<!-- Mobile (< lg): compact bar -->
	<div class="theme-light bg-background-fill text-foreground-fill lg:hidden">
		<div class="tempo-container py-3">
			<div class="flex items-center justify-between">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block">
					<?php if ( $nav_logo_id ) : ?>
						<?php
						echo wp_get_attachment_image(
							$nav_logo_id,
							'medium',
							false,
							array(
								'class' => 'h-8 w-auto max-w-[140px]',
								'alt'   => get_bloginfo( 'name' ),
							)
						);
						?>
					<?php else : ?>
						<span class="text-base font-bold text-foreground-fill"><?php bloginfo( 'name' ); ?></span>
					<?php endif; ?>
				</a>

				<button
					type="button"
					data-mobile-nav-toggle
					aria-expanded="false"
					aria-controls="mobile-nav-panel"
					class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-fill"
				>
					<span class="sr-only"><?php esc_html_e( 'Open menu', 'tempo' ); ?></span>
					<span class="h-5 w-5" data-mobile-nav-icon-open><?php echo tempo_get_ui_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted, theme-authored inline SVG. ?></span>
					<span class="hidden h-5 w-5" data-mobile-nav-icon-close><?php echo tempo_get_ui_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</div>
		</div>
	</div>

	<!-- Mobile: slide-out panel, closed by default -->
	<div
		id="mobile-nav-panel"
		data-mobile-nav-panel
		data-state="closed"
		class="theme-light fixed inset-0 z-50 hidden overflow-y-auto bg-background-fill text-foreground-fill data-[state=open]:block lg:hidden"
	>
		<div class="tempo-container py-3">
			<div class="flex items-center justify-between">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block">
					<?php if ( $nav_logo_id ) : ?>
						<?php
						echo wp_get_attachment_image(
							$nav_logo_id,
							'medium',
							false,
							array(
								'class' => 'h-8 w-auto max-w-[140px]',
								'alt'   => get_bloginfo( 'name' ),
							)
						);
						?>
					<?php else : ?>
						<span class="text-base font-bold text-foreground-fill"><?php bloginfo( 'name' ); ?></span>
					<?php endif; ?>
				</a>
				<button type="button" data-mobile-nav-close class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-fill">
					<span class="sr-only"><?php esc_html_e( 'Close menu', 'tempo' ); ?></span>
					<span class="h-5 w-5"><?php echo tempo_get_ui_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			</div>
		</div>

		<div class="tempo-container pb-10 pt-2">
			<nav aria-label="<?php esc_attr_e( 'Primary', 'tempo' ); ?>">
				<ul class="flex flex-col divide-y divide-border-fill border-b border-border-fill">
					<?php foreach ( $primary_tree as $node ) : ?>
						<?php tempo_render_mobile_nav_item( $node ); ?>
					<?php endforeach; ?>
				</ul>
			</nav>

			<nav class="mt-6" aria-label="<?php esc_attr_e( 'Secondary', 'tempo' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'secondary',
						'container'      => false,
						'items_wrap'     => '<ul class="flex flex-col gap-3">%3$s</ul>',
						'fallback_cb'    => false,
						'tempo_mobile'   => true,
					)
				);
				?>
			</nav>
		</div>
	</div>

</header>
