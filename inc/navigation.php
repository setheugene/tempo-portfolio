<?php
/**
 * Primary/Secondary navigation: per-menu-item ACF fields, the
 * secondary-nav button-style filter, and the Primary menu's flat
 * items -> nested tree + panel-type resolution used by header.php.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Developer-configured list of top-level Primary menu item titles that
 * get the full mega-menu panel instead of the default simple dropdown.
 * Intentionally NOT an ACF/site-settings field — the person building a
 * client site's navigation sets this in code, not wp-admin. Matches
 * the item's exact title as entered in Appearance -> Menus (not the
 * linked page's post_title), case-sensitive.
 */
const TEMPO_MEGA_MENU_ITEMS = array(
	'Services',
);

/**
 * Per-menu-item ACF fields, split into two field groups scoped to a
 * single registered nav menu location each (ACF's nav_menu_item
 * location supports `value => 'location/<key>'`) so link_style only
 * ever appears on Secondary Navigation items and the CTA-card fields
 * only ever appear on Primary Menu items.
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_nav_secondary',
				'title'    => __( 'Secondary Navigation Item Settings', 'tempo' ),
				'fields'   => array(
					array(
						'key'           => 'field_tempo_nav_link_style',
						'name'          => 'link_style',
						'label'         => __( 'Link Style', 'tempo' ),
						'type'          => 'select',
						'choices'       => array(
							'default'        => __( 'Default (plain link)', 'tempo' ),
							'primary_button' => __( 'Primary Button', 'tempo' ),
							'ghost_button'   => __( 'Ghost Button', 'tempo' ),
						),
						'default_value' => 'default',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'nav_menu_item',
							'operator' => '==',
							'value'    => 'location/secondary',
						),
					),
				),
			)
		);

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
						'instructions' => __( 'Only meaningful on a level-2 item under a mega-menu section (see TEMPO_MEGA_MENU_ITEMS in inc/navigation.php). When enabled, this item is pulled out of the dropdown list and rendered as the promotional card instead, using its own link/title as the card\'s destination. Any children of this item are ignored.', 'tempo' ),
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
 * Inject tempo-btn classes onto Secondary Navigation <a> tags whose
 * item has link_style set to primary_button/ghost_button. Scoped to
 * the `secondary` theme_location so this never runs against
 * primary/footer menu output.
 *
 * $args->tempo_mobile (a custom arg passed from header.php's mobile
 * wp_nav_menu() call) widens the button to full width when rendering
 * inside the mobile slide-out panel.
 */
add_filter(
	'nav_menu_link_attributes',
	function ( $atts, $item, $args ) {
		if ( empty( $args->theme_location ) || 'secondary' !== $args->theme_location ) {
			return $atts;
		}

		if ( ! function_exists( 'get_field' ) ) {
			return $atts;
		}

		$style = get_field( 'link_style', $item->ID, false );

		$class = match ( $style ) {
			'primary_button' => 'tempo-btn tempo-btn-primary',
			'ghost_button'   => 'tempo-btn tempo-btn-ghost',
			default          => '',
		};

		if ( '' === $class ) {
			return $atts;
		}

		if ( ! empty( $args->tempo_mobile ) ) {
			$class .= ' w-full justify-center';
		}

		$atts['class'] = isset( $atts['class'] ) ? trim( $atts['class'] . ' ' . $class ) : $class;

		return $atts;
	},
	10,
	3
);

/**
 * The Primary menu's flat wp_get_nav_menu_items() array, nested into
 * a tree by menu_item_parent. Request-cached (called from both the
 * desktop bottom row and the mobile accordion).
 *
 * @return array<int, array{item: WP_Post, children: array}>
 */
function tempo_get_primary_nav_tree(): array {
	static $tree = null;

	if ( null !== $tree ) {
		return $tree;
	}

	$locations = get_nav_menu_locations();

	if ( empty( $locations['primary'] ) ) {
		$tree = array();
		return $tree;
	}

	$items = wp_get_nav_menu_items( $locations['primary'] );

	if ( ! $items ) {
		$tree = array();
		return $tree;
	}

	$tree = tempo_build_nav_tree( $items );

	return $tree;
}

/**
 * Turn a flat wp_get_nav_menu_items() array into a nested tree.
 * Doesn't cap depth — the render functions below only ever walk to
 * level 3 (top-level / level-2 / level-3); any deeper nesting a
 * developer builds in Appearance -> Menus is simply never rendered.
 *
 * @param WP_Post[] $items
 * @return array<int, array{item: WP_Post, children: array}>
 */
function tempo_build_nav_tree( array $items ): array {
	$by_id = array();

	foreach ( $items as $item ) {
		$by_id[ $item->ID ] = array(
			'item'     => $item,
			'children' => array(),
		);
	}

	$tree = array();

	foreach ( $by_id as &$node ) {
		$parent_id = (int) $node['item']->menu_item_parent;

		if ( $parent_id && isset( $by_id[ $parent_id ] ) ) {
			$by_id[ $parent_id ]['children'][] = &$node;
		} else {
			$tree[] = &$node;
		}
	}
	unset( $node );

	return $tree;
}

/**
 * Which panel a top-level item with children gets. Items with no
 * children always return 'none' (plain link, no trigger chrome) —
 * even if their title happens to match TEMPO_MEGA_MENU_ITEMS, e.g.
 * after a client removes all of that item's children.
 */
function tempo_nav_panel_type( string $title, bool $has_children ): string {
	if ( ! $has_children ) {
		return 'none';
	}

	return in_array( $title, TEMPO_MEGA_MENU_ITEMS, true ) ? 'mega' : 'simple';
}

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
 * Render one top-level Primary item for the desktop bottom (accent)
 * row: a plain link if it has no children, otherwise a click-trigger
 * plus its simple-dropdown or mega panel.
 *
 * @param array{item: WP_Post, children: array} $node
 */
function tempo_render_primary_nav_item( array $node ): void {
	$item         = $node['item'];
	$children     = $node['children'];
	$has_children = ! empty( $children );
	$panel_type   = tempo_nav_panel_type( $item->title, $has_children );

	if ( 'none' === $panel_type ) {
		?>
		<li>
			<a href="<?php echo esc_url( $item->url ); ?>" target="<?php echo esc_attr( $item->target ? $item->target : '_self' ); ?>" class="hover:opacity-75">
				<?php echo esc_html( $item->title ); ?>
			</a>
		</li>
		<?php
		return;
	}

	$trigger_id = 'nav-trigger-' . $item->ID;
	$panel_id   = 'nav-panel-' . $item->ID;
	?>
	<li class="tempo-nav-item">
		<button
			type="button"
			id="<?php echo esc_attr( $trigger_id ); ?>"
			data-nav-trigger
			aria-expanded="false"
			aria-haspopup="true"
			aria-controls="<?php echo esc_attr( $panel_id ); ?>"
			class="flex items-center gap-1 hover:opacity-75"
		>
			<?php echo esc_html( $item->title ); ?>
			<span class="h-4 w-4" aria-hidden="true"><?php echo tempo_get_ui_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted, theme-authored inline SVG. ?></span>
		</button>

		<?php if ( 'mega' === $panel_type ) : ?>
			<?php tempo_render_mega_panel( $item, $children, $panel_id, $trigger_id ); ?>
		<?php else : ?>
			<?php tempo_render_simple_dropdown( $children, $panel_id, $trigger_id ); ?>
		<?php endif; ?>
	</li>
	<?php
}

/**
 * Simple dropdown: a plain vertical list of direct (level-2) children
 * only. No third level, no CTA card — that's what mega is for.
 *
 * @param array $children
 */
function tempo_render_simple_dropdown( array $children, string $panel_id, string $trigger_id ): void {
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
						class="block rounded-md px-3 py-2 text-sm hover:bg-muted-fill"
					>
						<?php echo esc_html( $child->title ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
}

/**
 * Full mega menu: left = level-2 items, middle = whichever level-2's
 * level-3 children are currently selected, right = CTA card (if any
 * level-2 item is flagged). Every level-2 item's level-3 group is
 * server-rendered up front (hidden but present) so JS only has to
 * toggle `hidden`/aria-current, no client-side re-render.
 *
 * @param array $level2_nodes
 */
function tempo_render_mega_panel( WP_Post $item, array $level2_nodes, string $panel_id, string $trigger_id ): void {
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
									class="block w-full rounded-md px-3 py-2 text-left font-semibold hover:bg-muted-fill aria-[current=true]:bg-muted-fill"
								>
									<?php echo esc_html( $col_item->title ); ?>
								</button>
							<?php else : ?>
								<a
									href="<?php echo esc_url( $col_item->url ); ?>"
									target="<?php echo esc_attr( $col_item->target ? $col_item->target : '_self' ); ?>"
									class="block rounded-md px-3 py-2 hover:bg-muted-fill"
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
											class="block rounded-md px-3 py-2 hover:bg-muted-fill"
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

/**
 * Render one Primary item for the mobile slide-out panel: a plain
 * link, or (if it has children) an accordion. No mega columns, no CTA
 * card treatment on mobile — a use_as_cta_card-flagged item just
 * renders as an ordinary link here so it stays reachable. Recurses to
 * render level-3 as a further-nested accordion.
 *
 * @param array{item: WP_Post, children: array} $node
 * @param int                                    $depth 2 or 3, only used to vary indentation.
 */
function tempo_render_mobile_nav_item( array $node, int $depth = 2 ): void {
	$item     = $node['item'];
	$children = $node['children'];
	$indent   = 2 === $depth ? '' : 'pl-4';

	if ( empty( $children ) ) {
		?>
		<li class="<?php echo esc_attr( $indent ); ?>">
			<a href="<?php echo esc_url( $item->url ); ?>" target="<?php echo esc_attr( $item->target ? $item->target : '_self' ); ?>" class="block py-3">
				<?php echo esc_html( $item->title ); ?>
			</a>
		</li>
		<?php
		return;
	}

	$panel_id = 'nav-accordion-' . $item->ID;
	?>
	<li class="<?php echo esc_attr( $indent ); ?>">
		<button
			type="button"
			data-nav-accordion-trigger
			aria-expanded="false"
			aria-controls="<?php echo esc_attr( $panel_id ); ?>"
			class="flex w-full items-center justify-between py-3 text-left"
		>
			<?php echo esc_html( $item->title ); ?>
			<span class="h-4 w-4" aria-hidden="true"><?php echo tempo_get_ui_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</button>
		<ul id="<?php echo esc_attr( $panel_id ); ?>" data-nav-accordion-panel hidden class="flex flex-col divide-y divide-border-fill border-t border-border-fill">
			<?php foreach ( $children as $child_node ) : ?>
				<?php tempo_render_mobile_nav_item( $child_node, $depth + 1 ); ?>
			<?php endforeach; ?>
		</ul>
	</li>
	<?php
}
