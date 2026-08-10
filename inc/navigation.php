<?php
/**
 * Primary/Secondary navigation: which nav-panel implementation is
 * active (see inc/nav-panel-mega.php / inc/nav-panel-simple.php), the
 * secondary-nav button-style ACF field + filter, and the Primary
 * menu's flat items -> nested tree used by header.php.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Which panel top-level Primary items with children get. A
 * developer-only choice made by swapping which file is required
 * below, not a site setting or a per-item choice — this theme doesn't
 * support mixing both panel types in the same nav. Both files define
 * the same tempo_render_nav_panel() function, so nothing else in this
 * file needs to know which is active. Whichever is active also
 * controls whether the CTA-card ACF fields show up on Primary menu
 * items (they're registered inside inc/nav-panel-mega.php, since
 * they're meaningless with the simple dropdown).
 */
require_once TEMPO_THEME_DIR . '/inc/nav-panel-mega.php';
// require_once TEMPO_THEME_DIR . '/inc/nav-panel-simple.php';

/**
 * Per-menu-item ACF field controlling Secondary Navigation link style,
 * scoped to that one nav menu location (ACF's nav_menu_item location
 * supports `value => 'location/<key>'`) so it only ever appears on
 * Secondary Navigation items. Primary Menu items' CTA-card fields are
 * a separate field group registered in inc/nav-panel-mega.php (see
 * above) rather than here, since they're only meaningful when that
 * panel is the active one.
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
 * Render one top-level Primary item for the desktop bottom (accent)
 * row: a plain link if it has no children, otherwise a click-trigger
 * plus its nav panel — see inc/nav-panel-mega.php / inc/nav-panel-simple.php
 * (whichever is required near the top of this file) for
 * tempo_render_nav_panel()'s implementation.
 *
 * @param array{item: WP_Post, children: array} $node
 */
function tempo_render_primary_nav_item( array $node ): void {
	$item         = $node['item'];
	$children     = $node['children'];
	$has_children = ! empty( $children );

	if ( ! $has_children ) {
		?>
		<li>
			<a href="<?php echo esc_url( $item->url ); ?>" target="<?php echo esc_attr( $item->target ? $item->target : '_self' ); ?>" class="duration-300 text-hyperlink-static-fill hover:text-hyperlink-hover-fill">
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
			class="flex items-center gap-1 duration-300 text-hyperlink-static-fill hover:text-hyperlink-hover-fill"
		>
			<?php echo esc_html( $item->title ); ?>
			<span class="h-4 w-4" aria-hidden="true"><?php echo tempo_get_ui_icon( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- trusted, theme-authored inline SVG. ?></span>
		</button>

		<?php tempo_render_nav_panel( $item, $children, $panel_id, $trigger_id ); ?>
	</li>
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
