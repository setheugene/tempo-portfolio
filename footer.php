<?php
/**
 * Site footer.
 *
 * @package Tempo
 */

?>
<footer class="site-footer border-t border-border">
	<div class="tempo-container py-8">
		<div class="flex flex-col items-center justify-between gap-4 text-sm text-muted-foreground md:flex-row">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'tempo' ); ?>
			</p>

			<nav aria-label="<?php esc_attr_e( 'Footer', 'tempo' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'flex gap-4',
						'fallback_cb'    => false,
					)
				);
				?>
			</nav>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
