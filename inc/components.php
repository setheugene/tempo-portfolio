<?php
/**
 * Component auto-discovery, ACF flexible-content registration,
 * rendering, and conditional per-component asset enqueuing.
 *
 * A folder under components/ becomes a usable page component the
 * moment it contains both fields.php and <slug>.php — nothing else
 * needs to be registered by hand. fields.php may return an
 * '_draft' => true entry to keep a component out of the "Add
 * Component" picker while it's still being built.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TEMPO_COMPONENTS_FIELD_NAME = 'page_components';

/**
 * Post types that get the Page Components field: pages, and Global
 * Components (inc/global-components.php), which are built the same way.
 * Also gates the admin-only field assets (inc/fields.php,
 * inc/image-crop.php), so add a post type here and it gets both.
 *
 * @return string[]
 */
function tempo_get_component_post_types(): array {
	return array( 'page', TEMPO_GLOBAL_COMPONENT_POST_TYPE );
}

/**
 * Discover every valid component folder under components/.
 *
 * @return array<string, array{slug: string, fields: string, render: string, css: string, js: string}>
 */
function tempo_get_registered_components(): array {
	static $components = null;

	if ( null !== $components ) {
		return $components;
	}

	$components = array();

	foreach ( glob( TEMPO_THEME_DIR . '/components/*', GLOB_ONLYDIR ) as $dir ) {
		$slug        = basename( $dir );
		$fields_file = "$dir/fields.php";
		$render_file = "$dir/$slug.php";

		if ( ! file_exists( $fields_file ) || ! file_exists( $render_file ) ) {
			continue;
		}

		$components[ $slug ] = array(
			'slug'   => $slug,
			'fields' => $fields_file,
			'render' => $render_file,
			'css'    => "components/$slug/$slug.css",
			'js'     => "components/$slug/$slug.js",
		);
	}

	return $components;
}

/**
 * Register the single "Page Components" flexible-content field,
 * with one layout per discovered (non-draft) component.
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$layouts = array();

		foreach ( tempo_get_registered_components() as $component ) {
			$layout = include $component['fields'];

			if ( ! is_array( $layout ) || ! empty( $layout['_draft'] ) ) {
				continue;
			}
			unset( $layout['_draft'] );

			$layouts[] = $layout;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_page_components',
				'title'    => __( 'Page Components', 'tempo' ),
				'fields'   => array(
					array(
						'key'          => 'field_tempo_page_components',
						'name'         => TEMPO_COMPONENTS_FIELD_NAME,
						'label'        => __( 'Components', 'tempo' ),
						'type'         => 'flexible_content',
						'button_label' => __( 'Add Component', 'tempo' ),
						'layouts'      => $layouts,
					),
				),
				// One OR group per post type.
				'location' => array_map(
					fn ( string $post_type ) => array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => $post_type,
						),
					),
					tempo_get_component_post_types()
				),
			)
		);
	}
);

/**
 * The components field replaces the default block editor content
 * area on pages, so hide it to avoid two competing content areas.
 */
add_action(
	'init',
	function () {
		remove_post_type_support( 'page', 'editor' );
	},
	20
);

/**
 * Render every row of a components field in order.
 *
 * @param string    $field_name Flexible-content field name.
 * @param int|false $post_id    Post to read the field from. False (the
 *                              default) means the current post; pass an
 *                              ID where the global post isn't the page
 *                              that owns the field (e.g. the blog
 *                              archive, which reads the Posts page's,
 *                              or a Global Component's rows, see
 *                              components/global-component/).
 */
function tempo_render_components( string $field_name = TEMPO_COMPONENTS_FIELD_NAME, int|false $post_id = false ): void {
	// Posts whose rows are rendering right now, outermost first. A
	// Global Component renders this function again for another post, so
	// a post already on this stack would loop forever. The picker hides
	// the layout on Global Components (inc/global-components.php); this
	// is the safety net for content saved some other way.
	static $rendering = array();

	$owner_id = $post_id ? $post_id : (int) get_the_ID();

	if ( in_array( $owner_id, $rendering, true ) || ! have_rows( $field_name, $post_id ) ) {
		return;
	}

	$rendering[] = $owner_id;
	$components  = tempo_get_registered_components();

	while ( have_rows( $field_name, $post_id ) ) {
		the_row();
		$layout = get_row_layout();

		if ( ! isset( $components[ $layout ] ) ) {
			continue; // Layout was renamed/removed since this content was saved.
		}

		include $components[ $layout ]['render'];
	}

	array_pop( $rendering );
}

/**
 * The distinct component slugs a post's Page Components rows use,
 * including the rows of any Global Component it places (each one's rows
 * render on this page, so their CSS/JS has to load here too).
 *
 * @param int   $post_id Post to read.
 * @param int[] $seen    Posts already read, so a Global Component that
 *                       somehow contains itself can't loop.
 * @return string[]
 */
function tempo_get_used_component_slugs( int $post_id, array $seen = array() ): array {
	if ( in_array( $post_id, $seen, true ) ) {
		return array();
	}
	$seen[] = $post_id;

	// Raw (unformatted) value: cheaper than get_field()'s default
	// formatting and safe outside the main loop. Raw rows are keyed by
	// field key, not name.
	$rows = get_field( TEMPO_COMPONENTS_FIELD_NAME, $post_id, false );

	if ( ! is_array( $rows ) ) {
		return array();
	}

	$slugs = array();

	foreach ( $rows as $row ) {
		$slug = $row['acf_fc_layout'] ?? '';

		if ( TEMPO_GLOBAL_COMPONENT_LAYOUT === $slug ) {
			$global_id = tempo_get_global_component_id( $row['field_tempo_global_component_component'] ?? 0 );

			if ( $global_id ) {
				$slugs = array_merge( $slugs, tempo_get_used_component_slugs( $global_id, $seen ) );
			}
			continue; // The layout itself has no CSS/JS.
		}

		if ( $slug ) {
			$slugs[] = $slug;
		}
	}

	return array_values( array_unique( $slugs ) );
}

/**
 * Enqueue CSS/JS only for the components actually used on the
 * current view — never a bundle for every component the theme knows
 * about. Covers singular pages, the blog archive, which renders the
 * Posts page's Page Components field and its Blog Hero (a Simple Hero,
 * see inc/blog.php), and single posts, whose template always ends with
 * a Related Posts row (single.php).
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		$blog_page_id = tempo_get_blog_page_id();
		$post_id      = is_singular( 'page' ) ? get_queried_object_id() : $blog_page_id;
		$used_slugs   = is_singular( 'post' ) ? array( 'related-posts' ) : array();

		if ( $post_id ) {
			$used_slugs = array_merge( $used_slugs, tempo_get_used_component_slugs( $post_id ) );
		}

		if ( $blog_page_id && tempo_blog_hero_has_content( $blog_page_id ) ) {
			$used_slugs[] = 'simple-hero';
		}

		$used_slugs = array_unique( $used_slugs );
		$registered = tempo_get_registered_components();

		foreach ( $used_slugs as $slug ) {
			if ( ! isset( $registered[ $slug ] ) ) {
				continue;
			}

			$component = $registered[ $slug ];

			if ( file_exists( TEMPO_THEME_DIR . '/' . $component['css'] ) ) {
				tempo_vite_enqueue_style( "tempo-component-{$slug}", $component['css'], array( 'tempo-app' ) );
			}

			if ( file_exists( TEMPO_THEME_DIR . '/' . $component['js'] ) ) {
				tempo_vite_enqueue_script( "tempo-component-{$slug}", $component['js'], array(), true );
			}
		}
	}
);
