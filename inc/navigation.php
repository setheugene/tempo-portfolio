<?php
/**
 * Primary navigation: which nav-panel implementation is active (see
 * inc/nav-panel-mega.php / inc/nav-panel-simple.php), the per-item
 * Link Style ACF field, the nav logo, and the Primary menu's flat
 * items -> nested tree used by header.php.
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
// require_once TEMPO_THEME_DIR . '/inc/nav-panel-mega.php';
require_once TEMPO_THEME_DIR . '/inc/nav-panel-simple.php';

/**
 * Per-menu-item Link Style, scoped to the Primary menu location (ACF's
 * nav_menu_item location supports `value => 'location/<key>'`). Every
 * button option the theme has (buttons.css) plus a plain default. Only
 * top-level items without sub-items use it; dropdown triggers and
 * dropdown links always render plain. The mega panel's CTA-card fields
 * are a separate group (inc/nav-panel-mega.php).
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_nav_item_style',
				'title'    => __( 'Navigation Item Settings', 'tempo' ),
				'fields'   => array(
					array(
						'key'           => 'field_tempo_nav_link_style',
						'name'          => 'link_style',
						'label'         => __( 'Link Style', 'tempo' ),
						'instructions'  => __( 'For top-level items without sub-items. Ignored on dropdown items.', 'tempo' ),
						'type'          => 'select',
						'choices'       => array(
							'default'        => __( 'Default (plain link)', 'tempo' ),
							'primary_button' => __( 'Primary Button', 'tempo' ),
							'ghost_button'   => __( 'Ghost Button', 'tempo' ),
							'arrow_link'     => __( 'Arrow Link', 'tempo' ),
						),
						'default_value' => 'default',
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

		/*
		 * Menu-level (not item-level) settings for the footer link
		 * menu. Shown under Appearance -> Menus' "Menu Settings" once
		 * the menu is assigned to Footer Menu. Read by
		 * tempo_get_footer_menu_heading().
		 */
		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_nav_footer_menu',
				'title'    => __( 'Footer Column Settings', 'tempo' ),
				'fields'   => array(
					array(
						'key'          => 'field_tempo_nav_footer_heading',
						'name'         => 'footer_heading',
						'label'        => __( 'Column Heading', 'tempo' ),
						'instructions' => __( 'Shown above this menu\'s links in the footer. Leave blank to use the menu name.', 'tempo' ),
						'type'         => 'text',
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'nav_menu',
							'operator' => '==',
							'value'    => 'location/footer_1',
						),
					),
				),
			)
		);
	}
);

/**
 * The button classes for a menu item's Link Style, or '' for a plain link.
 */
function tempo_get_nav_link_style_class( WP_Post $item ): string {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	return match ( get_field( 'link_style', $item->ID, false ) ) {
		'primary_button' => 'tempo-btn tempo-btn-primary',
		'ghost_button'   => 'tempo-btn tempo-btn-ghost',
		'arrow_link'     => 'tempo-link-arrow',
		default          => '',
	};
}

/**
 * The site name as a folding text wordmark: every letter after each
 * word's first one (and the spaces between words) is its own
 * .tempo-wordmark-fold span, so assets/js/wordmark.js can collapse the
 * name down to its initials ("Seth Wills" -> "SW") once the visitor
 * scrolls a little way down the page (full name at the very top), and
 * assets/css/navigation.css can spring it back open on hover/focus.
 *
 * The visible letters are aria-hidden and a .sr-only copy carries the
 * link's accessible name, so assistive tech never reads it letter by
 * letter or as just the initials. Without JS it simply stays the full
 * name.
 */
function tempo_render_nav_wordmark(): void {
	$name  = get_bloginfo( 'name' );
	$chars = mb_str_split( $name );

	// Each word's first letter is an initial that stays visible; every
	// other character (spaces included) folds away.
	$letters = array();
	$folds   = 0;
	foreach ( $chars as $index => $char ) {
		$is_space      = '' === trim( $char );
		$is_word_start = 0 === $index || '' === trim( $chars[ $index - 1 ] );
		$is_initial    = ! $is_space && $is_word_start;

		$letters[] = array(
			'char' => $char,
			'fold' => $is_initial ? null : $folds++,
		);
	}
	?>
	<span
		class="tempo-wordmark font-heading text-heading-5 font-semibold tracking-[-0.09em] text-heading-fill"
		style="--n: <?php echo (int) $folds; ?>"
		data-wordmark
	>
		<span class="sr-only"><?php echo esc_html( $name ); ?></span>
		<span aria-hidden="true">
			<?php
			foreach ( $letters as $letter ) {
				if ( null === $letter['fold'] ) {
					echo esc_html( $letter['char'] );
					continue;
				}

				printf(
					'<span class="tempo-wordmark-fold" style="--i: %d">%s</span>',
					(int) $letter['fold'],
					esc_html( $letter['char'] )
				);
			}
			?>
		</span>
	</span>
	<?php
}

/**
 * The home link: Theme Options > Nav Settings > Logo, or the site name
 * as a folding text wordmark (tempo_render_nav_wordmark()) if no logo
 * is set.
 */
function tempo_render_nav_logo(): void {
	$logo_id = tempo_option( 'nav_logo' );
	?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tempo-wordmark-link inline-flex shrink-0 items-center" rel="home">
		<?php if ( $logo_id ) : ?>
			<?php
			echo wp_get_attachment_image(
				$logo_id,
				'medium',
				false,
				array(
					'class' => 'h-8 w-auto max-w-[140px] lg:h-10 lg:max-w-[200px]',
					'alt'   => get_bloginfo( 'name' ),
				)
			);
			?>
		<?php else : ?>
			<?php tempo_render_nav_wordmark(); ?>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * The Primary menu's flat wp_get_nav_menu_items() array, nested into
 * a tree by menu_item_parent. Request-cached (called from both the
 * desktop bar and the mobile accordion).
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
 * Render one top-level Primary item for the desktop bar: a link (plain
 * or in its Link Style) if it has no children, otherwise a click-trigger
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
		$style_class = tempo_get_nav_link_style_class( $item );
		?>
		<?php // Buttons sit 32px from the links before them (Figma); links are 24px apart. ?>
		<li class="<?php echo str_contains( $style_class, 'tempo-btn' ) ? 'ml-2' : ''; ?>">
			<a href="<?php echo esc_url( $item->url ); ?>" target="<?php echo esc_attr( $item->target ? $item->target : '_self' ); ?>" class="<?php echo esc_attr( $style_class ? $style_class : 'duration-300 text-heading-fill hover:text-hyperlink-hover-fill' ); ?>">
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
			class="flex items-center gap-1 duration-300 text-heading-fill hover:text-hyperlink-hover-fill"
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
		// Link Style only applies to top-level items, same as desktop.
		$style_class = 2 === $depth ? tempo_get_nav_link_style_class( $item ) : '';
		$is_button   = str_contains( $style_class, 'tempo-btn' );
		if ( $is_button ) {
			$style_class .= ' w-full';
		}
		// Buttons are pushed to the bottom of the panel (see the list's classes in header.php).
		$li_class = $is_button ? 'mt-auto border-b-0 pt-3' : ( $style_class ? 'py-3' : $indent );
		?>
		<li class="<?php echo esc_attr( $li_class ); ?>"<?php echo $is_button ? ' data-mobile-nav-button' : ''; ?>>
			<a href="<?php echo esc_url( $item->url ); ?>" target="<?php echo esc_attr( $item->target ? $item->target : '_self' ); ?>" class="<?php echo esc_attr( $style_class ? $style_class : 'block py-3 text-heading-fill' ); ?>">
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
			class="flex w-full items-center justify-between py-3 text-left text-heading-fill"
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
