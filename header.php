<?php
/**
 * Site header: one fixed bar with the nav logo and the Primary menu
 * (inc/navigation.php). Below lg it collapses to the logo and a menu
 * button that opens a full-screen panel with the same menu as accordions.
 *
 * @package Tempo
 */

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

<header class="site-header theme-light fixed inset-x-0 top-0 z-40 border-b border-border-fill bg-background-fill text-foreground-fill">
	<?php // Height + the 1px border = --nav-height (assets/css/layout.css): 65px, 72px from lg. ?>
	<div class="tempo-nav-row tempo-container">
		<div class="flex h-16 items-center justify-between gap-8 lg:h-[71px]">
			<?php tempo_render_nav_logo(); ?>

			<?php if ( $primary_tree ) : ?>
				<nav class="hidden lg:block" aria-label="<?php esc_attr_e( 'Primary', 'tempo' ); ?>">
					<ul class="flex items-center gap-6">
						<?php foreach ( $primary_tree as $node ) : ?>
							<?php tempo_render_primary_nav_item( $node ); ?>
						<?php endforeach; ?>
					</ul>
				</nav>

				<button
					type="button"
					data-mobile-nav-toggle
					aria-expanded="false"
					aria-controls="mobile-nav-panel"
					class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-fill lg:hidden"
				>
					<span class="sr-only"><?php esc_html_e( 'Open menu', 'tempo' ); ?></span>
					<span class="h-5 w-5" data-mobile-nav-icon-open><?php echo tempo_get_ui_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted, theme-authored inline SVG. ?></span>
					<span class="hidden h-5 w-5" data-mobile-nav-icon-close><?php echo tempo_get_ui_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $primary_tree ) : ?>
		<!-- Mobile: full-screen panel, closed by default -->
		<div
			id="mobile-nav-panel"
			data-mobile-nav-panel
			data-state="closed"
			class="theme-light fixed inset-0 z-50 hidden flex-col overflow-y-auto bg-background-fill text-foreground-fill data-[state=open]:flex lg:hidden"
		>
			<div class="tempo-container border-b border-border-fill">
				<div class="flex h-16 items-center justify-between gap-8">
					<?php tempo_render_nav_logo(); ?>
					<button type="button" data-mobile-nav-close class="inline-flex h-10 w-10 items-center justify-center rounded-md border border-border-fill">
						<span class="sr-only"><?php esc_html_e( 'Close menu', 'tempo' ); ?></span>
						<span class="h-5 w-5"><?php echo tempo_get_ui_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
				</div>
			</div>

			<div class="tempo-container flex-1 pb-5 pt-2">
				<nav aria-label="<?php esc_attr_e( 'Primary', 'tempo' ); ?>" class="flex flex-col">
					<?php // Button-styled items sit at the bottom of the panel (mt-auto), 20px above the screen edge, with no divider above them. ?>
					<ul class="flex flex-1 flex-col divide-y divide-border-fill [&>:has(+[data-mobile-nav-button])]:border-b-0 [&>[data-mobile-nav-button]+[data-mobile-nav-button]]:mt-0">
						<?php foreach ( $primary_tree as $node ) : ?>
							<?php tempo_render_mobile_nav_item( $node ); ?>
						<?php endforeach; ?>
					</ul>
				</nav>
			</div>
		</div>
	<?php endif; ?>
</header>
