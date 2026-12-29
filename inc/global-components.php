<?php
/**
 * Global Components: a reusable set of page components, built once and
 * placed on any number of pages. Editing one updates every page that
 * uses it.
 *
 * Three pieces:
 *
 * 1. The private `global_component` post type, registered below. Admin
 *    only: no front-end URL, archive, search results or REST route.
 * 2. The Page Components field, shown on this post type too
 *    (tempo_get_component_post_types() in inc/components.php), so a
 *    Global Component is built exactly like a page.
 * 3. The "Global Component" layout (components/global-component/),
 *    which a page uses to pick one. Its render file calls
 *    tempo_render_components() again with the picked post's ID, so the
 *    Global Component's rows render in place as true siblings of the
 *    page's own rows (.theme-spacing's adjacent-sibling rules still
 *    work across the boundary).
 *
 * See CLAUDE.md's "Global Components" section.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Post type key. Stored in the database with every Global Component, so
 * never rename it on a site with content (CLAUDE.md "Data-schema
 * warning").
 */
const TEMPO_GLOBAL_COMPONENT_POST_TYPE = 'global_component';

/**
 * The layout slug (folder name) of the picker layout. Used to keep it
 * out of a Global Component's own picker, so one can't nest another.
 */
const TEMPO_GLOBAL_COMPONENT_LAYOUT = 'global-component';

add_action(
	'init',
	function (): void {
		register_post_type(
			TEMPO_GLOBAL_COMPONENT_POST_TYPE,
			array(
				'labels'              => array(
					'name'                   => __( 'Global Components', 'tempo' ),
					'singular_name'          => __( 'Global Component', 'tempo' ),
					'menu_name'              => __( 'Global Components', 'tempo' ),
					'add_new'                => __( 'Add New', 'tempo' ),
					'add_new_item'           => __( 'Add New Global Component', 'tempo' ),
					'edit_item'              => __( 'Edit Global Component', 'tempo' ),
					'new_item'               => __( 'New Global Component', 'tempo' ),
					'search_items'           => __( 'Search Global Components', 'tempo' ),
					'not_found'              => __( 'No Global Components found.', 'tempo' ),
					'not_found_in_trash'     => __( 'No Global Components found in Trash.', 'tempo' ),
					'all_items'              => __( 'All Global Components', 'tempo' ),
					'item_published'         => __( 'Global Component published.', 'tempo' ),
					'item_updated'           => __( 'Global Component updated.', 'tempo' ),
					'item_reverted_to_draft' => __( 'Global Component reverted to draft.', 'tempo' ),
				),
				'description'         => __( 'Reusable sets of page components.', 'tempo' ),
				'public'              => false,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => false,
				'show_in_rest'        => false,
				'menu_position'       => 21, // Right below Pages (20).
				'menu_icon'           => 'dashicons-layout',
				'capability_type'     => 'page',
				'map_meta_cap'        => true,
				'hierarchical'        => false,
				// Title is only how editors find it in the picker. Revisions
				// so a change that reaches many pages at once can be undone.
				'supports'            => array( 'title', 'revisions' ),
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'delete_with_user'    => false,
			)
		);
	}
);

/**
 * The picked post's ID if it's a published Global Component, else 0.
 * Drafts, trashed and deleted ones render nothing rather than erroring,
 * so a page never breaks because its Global Component went away.
 *
 * @param mixed $value The layout's saved `component` value (an ID).
 */
function tempo_get_global_component_id( $value ): int {
	$id = is_numeric( $value ) ? (int) $value : 0;

	if ( ! $id || TEMPO_GLOBAL_COMPONENT_POST_TYPE !== get_post_type( $id ) || 'publish' !== get_post_status( $id ) ) {
		return 0;
	}

	return $id;
}

/**
 * Keep the "Global Component" layout out of the picker while editing a
 * Global Component, so they can't nest. tempo_render_components() also
 * refuses to render a post inside itself, so this is the editor-facing
 * half; that guard is the safety net.
 */
add_filter(
	'acf/load_field/key=field_tempo_page_components',
	function ( array $field ): array {
		if ( ! is_admin() || ! function_exists( 'get_current_screen' ) ) {
			return $field;
		}

		if ( TEMPO_GLOBAL_COMPONENT_POST_TYPE !== get_current_screen()?->post_type ) {
			return $field;
		}

		$field['layouts'] = array_filter(
			(array) $field['layouts'],
			fn ( $layout ) => TEMPO_GLOBAL_COMPONENT_LAYOUT !== ( $layout['name'] ?? '' )
		);

		return $field;
	}
);
