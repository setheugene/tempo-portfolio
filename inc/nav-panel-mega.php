<?php
/**
 * Mega-menu nav panel — level-2 items in a left column, whichever
 * level-2 item's level-3 children are currently selected in a middle
 * column, and an optional CTA card in a right column.
 *
 * One of two interchangeable panel implementations (see
 * inc/nav-panel-simple.php) — inc/navigation.php requires exactly one
 * of the two, never both, and both define the same
 * tempo_render_nav_panel() signature so inc/navigation.php's call
 * site doesn't need to know which is active.
 *
 * Also registers the CTA-card ACF fields on Primary menu items, since
 * they're only meaningful when this panel is the one in use — if
 * inc/nav-panel-simple.php is active instead, these fields simply
 * never get registered, so they never show up in Appearance -> Menus.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_nav_primary',
				'title'    => __( 'Primary Navigation Item Settings', 'tempo' ),
				'fields'   => array(
					array(
						'key'          => 'field_tempo_nav_use_as_cta_card',
						'name'         => 'use_as_cta_card',
						'label'        => __( 'Use as CTA Card', 'tempo' ),
						'type'         => 'true_false',
						'instructions' => __( "Only meaningful on a level-2 item under a top-level item with children. When enabled, this item is pulled out of the dropdown list and rendered as the promotional card instead, using its own link/title as the card's destination. Any children of this item are ignored.", 'tempo' ),
						'ui'           => 1,
					),
					array(
						'key'               => 'field_tempo_nav_cta_card_image',
						'name'              => 'cta_card_image',
						'label'             => __( 'CTA Card Image', 'tempo' ),
						'type'              => 'image',
						'return_format'     => 'id',
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_tempo_nav_use_as_cta_card',
									'operator' => '==',
									'value'    => '1',
								),
							),
						),
					),
					array(
						'key'               => 'field_tempo_nav_cta_card_description',
						'name'              => 'cta_card_description',
						'label'             => __( 'CTA Card Description', 'tempo' ),
						'type'              => 'textarea',
						'rows'              => 3,
						'conditional_logic' => array(
							array(
								array(
									'field'    => 'field_tempo_nav_use_as_cta_card',
									'operator' => '==',
									'value'    => '1',
								),
							),
						),
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'nav_menu_item',
							'operator' => '==',
							'value'    => 'location/primary',
						),
					),
				),
			)
		);
	}
);

/**
 * Split a mega-menu top-level item's level-2 children into the
 * left-column list and (at most) one CTA card node. If more than one
 * sibling is flagged use_as_cta_card, the first (in menu order) wins
 * — the rest fall back into the normal column list as plain links,
 * their CTA fields simply unused.
 *
 * @param array $level2_nodes
 * @return array{0: array, 1: ?array} [$columns, $cta_node]
 */
function tempo_nav_extract_cta_card( array $level2_nodes ): array {
	if ( ! function_exists( 'get_field' ) ) {
		return array( $level2_nodes, null );
	}

	$columns = array();
	$cta     = null;

	foreach ( $level2_nodes as $node ) {
		$item = $node['item'];

		if ( ! $cta && get_field( 'use_as_cta_card', $item->ID, false ) ) {
			$cta = $node;
			continue;
		}

		$columns[] = $node;
	}

	return array( $columns, $cta );
}

/**
 * @param array $level2_nodes
 */
function tempo_render_nav_panel( WP_Post $item, array $level2_nodes, string $panel_id, string $trigger_id ): void {
	[ $columns, $cta_node ] = tempo_nav_extract_cta_card( $level2_nodes );
	?>
	<div
		id="<?php echo esc_attr( $panel_id ); ?>"
		data-nav-panel
		data-panel-type="mega"
		aria-labelledby="<?php echo esc_attr( $trigger_id ); ?>"
		hidden
		class="theme-light tempo-nav-mega bg-background-fill text-foreground-fill border-t border-border-fill"
	>
		<div class="tempo-container py-10">
			<div class="tempo-nav-mega-grid">

				<ul class="flex flex-col gap-1">
					<?php foreach ( $columns as $i => $col_node ) : ?>
						<?php
						$col_item   = $col_node['item'];
						$has_level3 = ! empty( $col_node['children'] );
						$group_id   = 'nav-mega-group-' . $item->ID . '-' . $col_item->ID;
						?>
						<li>
							<?php if ( $has_level3 ) : ?>
								<button
									type="button"
									data-mega-select="<?php echo esc_attr( $col_item->ID ); ?>"
									aria-controls="<?php echo esc_attr( $group_id ); ?>"
									aria-current="<?php echo esc_attr( 0 === $i ? 'true' : 'false' ); ?>"
									class="block w-full rounded-md px-3 py-2 text-left font-semibold duration-300 hover:bg-muted-fill aria-[current=true]:bg-muted-fill"
								>
									<?php echo esc_html( $col_item->title ); ?>
								</button>
							<?php else : ?>
								<a
									href="<?php echo esc_url( $col_item->url ); ?>"
									target="<?php echo esc_attr( $col_item->target ? $col_item->target : '_self' ); ?>"
									class="block rounded-md px-3 py-2 duration-300 hover:bg-muted-fill"
								>
									<?php echo esc_html( $col_item->title ); ?>
								</a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<div>
					<?php foreach ( $columns as $i => $col_node ) : ?>
						<?php
						$col_item = $col_node['item'];
						if ( empty( $col_node['children'] ) ) {
							continue;
						}
						$group_id = 'nav-mega-group-' . $item->ID . '-' . $col_item->ID;
						?>
						<div
							id="<?php echo esc_attr( $group_id ); ?>"
							data-mega-group="<?php echo esc_attr( $col_item->ID ); ?>"
							<?php echo 0 === $i ? '' : 'hidden'; ?>
						>
							<ul class="flex flex-col gap-1">
								<?php foreach ( $col_node['children'] as $grandchild_node ) : ?>
									<?php $grandchild = $grandchild_node['item']; ?>
									<li>
										<a
											href="<?php echo esc_url( $grandchild->url ); ?>"
											target="<?php echo esc_attr( $grandchild->target ? $grandchild->target : '_self' ); ?>"
											class="block rounded-md px-3 py-2 duration-300 hover:bg-muted-fill"
										>
											<?php echo esc_html( $grandchild->title ); ?>
										</a>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( $cta_node ) : ?>
					<?php
					$cta_item        = $cta_node['item'];
					$cta_image_id    = get_field( 'cta_card_image', $cta_item->ID );
					$cta_description = get_field( 'cta_card_description', $cta_item->ID );
					?>
					<a
						href="<?php echo esc_url( $cta_item->url ); ?>"
						target="<?php echo esc_attr( $cta_item->target ? $cta_item->target : '_self' ); ?>"
						class="tempo-nav-mega-cta flex flex-col overflow-hidden rounded-md bg-muted-fill"
					>
						<?php if ( $cta_image_id ) : ?>
							<?php
							echo wp_get_attachment_image(
								$cta_image_id,
								'tempo-card',
								false,
								array(
									'class' => 'h-40 w-full object-cover',
									'alt'   => '',
								)
							);
							?>
						<?php endif; ?>
						<div class="flex flex-col gap-2 p-4">
							<span class="font-semibold"><?php echo esc_html( $cta_item->title ); ?></span>
							<?php if ( $cta_description ) : ?>
								<span class="text-sm text-muted-foreground-fill"><?php echo esc_html( $cta_description ); ?></span>
							<?php endif; ?>
						</div>
					</a>
				<?php endif; ?>

			</div>
		</div>
	</div>
	<?php
}
