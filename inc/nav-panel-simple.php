<?php
/**
 * Simple dropdown nav panel — a plain vertical list of a top-level
 * Primary item's direct (level-2) children only. No third level, no
 * CTA card.
 *
 * One of two interchangeable panel implementations (see
 * inc/nav-panel-mega.php) — inc/navigation.php requires exactly one
 * of the two, never both, and both define the same
 * tempo_render_nav_panel() signature so inc/navigation.php's call
 * site doesn't need to know which is active.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param array $children
 */
function tempo_render_nav_panel( WP_Post $item, array $children, string $panel_id, string $trigger_id ): void {
	?>
	<div
		id="<?php echo esc_attr( $panel_id ); ?>"
		data-nav-panel
		data-panel-type="simple"
		aria-labelledby="<?php echo esc_attr( $trigger_id ); ?>"
		hidden
		class="theme-light tempo-nav-dropdown bg-background-fill text-foreground-fill border border-border-fill p-2"
	>
		<ul class="flex flex-col">
			<?php foreach ( $children as $child_node ) : ?>
				<?php $child = $child_node['item']; ?>
				<li>
					<a
						href="<?php echo esc_url( $child->url ); ?>"
						target="<?php echo esc_attr( $child->target ? $child->target : '_self' ); ?>"
						class="block rounded-md px-3 py-2 text-heading-fill duration-300 hover:bg-muted-fill"
					>
						<?php echo esc_html( $child->title ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}
