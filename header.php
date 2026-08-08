<?php
/**
 * Site header.
 *
 * @package Tempo
 */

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

<header class="site-header border-b border-border">
	<div class="tempo-container py-4">
		<div class="flex items-center justify-between">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-lg font-bold text-foreground no-underline">
				<?php bloginfo( 'name' ); ?>
			</a>

			<button
				type="button"
				data-nav-toggle
				aria-expanded="false"
				aria-controls="primary-menu"
				class="rounded-md border border-border px-3 py-2 text-sm font-medium md:hidden"
			>
				<?php esc_html_e( 'Menu', 'tempo' ); ?>
			</button>

			<nav id="primary-menu" data-nav data-state="closed" aria-label="<?php esc_attr_e( 'Primary', 'tempo' ); ?>" class="hidden data-[state=open]:block md:block">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'flex gap-6 text-sm font-medium',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</div>
</header>
