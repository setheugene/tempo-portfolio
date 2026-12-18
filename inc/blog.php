<?php
/**
 * Blog archive (posts page + category archives).
 *
 * The archive is home.php / category.php -> template-parts/blog-archive.php:
 *
 *   1. A Simple Hero, read from the Posts page's own "Blog Hero" fields.
 *      Skipped entirely when its content is empty.
 *   2. The post grid (template-parts/post-card.php) with the category
 *      filter and pagination (template-parts/pagination.php).
 *   3. The Posts page's normal Page Components field, so editors can
 *      stack any components below the grid.
 *
 * Both fields live on the page set under Settings -> Reading -> Posts
 * page. Category archives have no page of their own, so they reuse the
 * posts page's hero and bottom components; the filter pills show which
 * category is active.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const TEMPO_BLOG_HERO_FIELD_NAME = 'blog_hero';

/**
 * The page whose fields the current blog archive view renders: the
 * Posts page, on the blog index and category archives. 0 everywhere
 * else, and when no Posts page is assigned.
 */
function tempo_get_blog_page_id(): int {
	if ( ! is_home() && ! is_category() ) {
		return 0;
	}

	$page_id = (int) get_option( 'page_for_posts' );

	return ( $page_id && 'page' === get_post_type( $page_id ) ) ? $page_id : 0;
}

/**
 * Re-key a field definition tree so it can be registered a second time
 * without colliding with the original. ACF local field keys are global,
 * so reusing a component's fields.php in another field group needs its
 * own key prefix (field keys and conditional-logic references alike).
 *
 * @param array  $fields Field array (nested arrays walked).
 * @param string $from   Key fragment to replace, e.g. 'simple_hero'.
 * @param string $to     Replacement fragment, e.g. 'blog_hero'.
 */
function tempo_rekey_fields( array $fields, string $from, string $to ): array {
	foreach ( $fields as $prop => $value ) {
		if ( is_array( $value ) ) {
			$fields[ $prop ] = tempo_rekey_fields( $value, $from, $to );
		} elseif ( is_string( $value ) && in_array( $prop, array( 'key', 'field' ), true ) ) {
			$fields[ $prop ] = str_replace( "field_tempo_{$from}_", "field_tempo_{$to}_", $value );
		}
	}

	return $fields;
}

/**
 * "Blog Hero" on the Posts page: the Simple Hero component's own fields
 * (components/simple-hero/fields.php, re-keyed), wrapped in a plain ACF
 * group field. Nothing to add or remove: the fields are just there.
 *
 * A group (not loose top-level fields) because have_rows() on a group
 * gives the same sub-field context a flexible-content row does, so
 * components/simple-hero/simple-hero.php renders it unchanged. Its
 * `tempo-field-scope` wrapper class lets assets/js/admin/fields.js
 * treat it like a component row for the WYSIWYG Style preview.
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$components = tempo_get_registered_components();
		if ( ! isset( $components['simple-hero'] ) ) {
			return;
		}

		$layout = include $components['simple-hero']['fields'];
		if ( empty( $layout['sub_fields'] ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'        => 'group_tempo_blog_archive',
				'title'      => __( 'Blog Hero', 'tempo' ),
				'fields'     => array(
					array(
						'key'          => 'field_tempo_blog_hero',
						'name'         => TEMPO_BLOG_HERO_FIELD_NAME,
						'label'        => '',
						'instructions' => __( 'Shown above the post grid on the blog and its category pages. Leave Content empty for no hero. Components added below appear under the grid.', 'tempo' ),
						'type'         => 'group',
						'layout'       => 'block',
						'wrapper'      => array(
							'class' => 'tempo-field-scope',
						),
						'sub_fields'   => tempo_rekey_fields( $layout['sub_fields'], 'simple_hero', 'blog_hero' ),
					),
				),
				'location'   => array(
					array(
						array(
							'param'    => 'page_type',
							'operator' => '==',
							'value'    => 'posts_page',
						),
					),
				),
				// Above the Page Components group (menu_order 0).
				'menu_order' => -1,
			)
		);
	}
);

/**
 * Whether the Blog Hero has anything to show. Mirrors simple-hero.php's
 * own bail-out: no content, no hero (Style and a background image alone
 * don't count).
 *
 * @param int $page_id The Posts page.
 */
function tempo_blog_hero_has_content( int $page_id ): bool {
	if ( ! function_exists( 'get_field' ) ) {
		return false;
	}

	$hero = get_field( TEMPO_BLOG_HERO_FIELD_NAME, $page_id );

	return ! empty( $hero['content'] );
}

/**
 * Render the Blog Hero through the Simple Hero template, or nothing at
 * all when its content is empty.
 *
 * @param int $page_id The Posts page.
 */
function tempo_render_blog_hero( int $page_id ): void {
	$components = tempo_get_registered_components();

	if ( ! isset( $components['simple-hero'] ) || ! tempo_blog_hero_has_content( $page_id ) ) {
		return;
	}

	while ( have_rows( TEMPO_BLOG_HERO_FIELD_NAME, $page_id ) ) {
		the_row();
		include $components['simple-hero']['render'];
	}
}

/**
 * Nine posts per archive page: three full rows of the three-column
 * grid, per the Figma frame. Overrides Settings -> Reading's "Blog
 * pages show at most" on these views only.
 */
add_action(
	'pre_get_posts',
	function ( WP_Query $query ): void {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}

		if ( $query->is_home() || $query->is_category() ) {
			$query->set( 'posts_per_page', 9 );
		}
	}
);

/*
 * -----------------------------------------------------------------------
 * Single post (single.php): optional "On this page" jump links.
 * -----------------------------------------------------------------------
 */

const TEMPO_JUMP_LINKS_FIELD_NAME = 'show_jump_links';

/**
 * "Show jump links" toggle on posts. On by default: a post with no H2s
 * gets no jump links either way, so the toggle only matters for a post
 * that has headings but where the editor doesn't want the list.
 */
add_action(
	'acf/init',
	function () {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_tempo_post_options',
				'title'    => __( 'Post Options', 'tempo' ),
				'fields'   => array(
					array(
						'key'           => 'field_tempo_post_show_jump_links',
						'name'          => TEMPO_JUMP_LINKS_FIELD_NAME,
						'label'         => __( 'Show jump links', 'tempo' ),
						'instructions'  => __( 'Lists the post\'s H2 headings beside the content as "On this page" links. Off, the content is centered. To shorten a link or leave a heading out, click in the heading and use the Jump link button in the toolbar.', 'tempo' ),
						'type'          => 'true_false',
						'ui'            => 1,
						'default_value' => 1,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'post',
						),
					),
				),
				'position' => 'side',
			)
		);
	}
);

/**
 * Whether a post wants jump links. True when ACF isn't active or the
 * post predates the field (no saved value), matching the field's
 * default.
 *
 * @param int $post_id Post ID.
 */
function tempo_post_shows_jump_links( int $post_id ): bool {
	if ( ! function_exists( 'get_field' ) ) {
		return true;
	}

	$value = get_field( TEMPO_JUMP_LINKS_FIELD_NAME, $post_id );

	return null === $value || (bool) $value;
}

/**
 * Per-heading jump link settings, in the Classic Editor's post content
 * editor only: a "Jump link" toolbar button, enabled while the cursor
 * is in an H2, sets two attributes on that <h2> in the saved HTML
 * (assets/js/admin/tinymce-jump-link.js):
 *   data-jump-label  short link text (absent = the heading text)
 *   data-jump-hide   present = leave the heading out of the list
 * Never rename them on a site with posts: they're saved in content.
 * Both survive kses for every role (core allows data-* attributes).
 *
 * Loaded from source, unbuilt, like tinymce-formats.js (inc/editor.php),
 * so assets/ must keep shipping (see the deploy workflow's excludes).
 */
function tempo_is_post_edit_screen(): bool {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	return $screen && 'post' === $screen->base && 'post' === $screen->post_type;
}

add_filter(
	'mce_external_plugins',
	function ( array $plugins ): array {
		if ( tempo_is_post_edit_screen() ) {
			$plugins['tempo_jump_link'] = get_theme_file_uri( 'assets/js/admin/tinymce-jump-link.js' );
		}

		return $plugins;
	}
);

/**
 * The button goes at the end of the post content editor's first
 * toolbar row, the row with the Paragraph/Heading dropdown. 'content' is the Classic Editor's post content editor id; ACF
 * WYSIWYGs use 'acf_content', so they never get it.
 */
add_filter(
	'mce_buttons',
	function ( array $buttons, string $editor_id ): array {
		if ( 'content' === $editor_id && tempo_is_post_edit_screen() ) {
			$buttons[] = 'tempo_jump_link';
		}

		return $buttons;
	},
	10,
	2
);

/**
 * Make the post content editor look like the post page: the same
 * classes single.php puts around the content, on the TinyMCE iframe's
 * <body>. inc/editor.php already loads app.css + admin-fields.css into
 * every TinyMCE iframe; these classes switch on Inter body text and
 * prose styles (body.tempo-prose, admin-fields.css), the post heading
 * sizes (single.css's .tempo-post-content), and the accent section's
 * colors (.theme-accent), the same as the post body on the front end.
 * If single.php's body section changes scope, change it here too.
 */
add_filter(
	'tiny_mce_before_init',
	function ( array $settings, string $editor_id ): array {
		if ( 'content' === $editor_id && tempo_is_post_edit_screen() ) {
			$settings['body_class'] = trim( ( $settings['body_class'] ?? '' ) . ' tempo-prose tempo-post-content theme-accent' );
		}

		return $settings;
	},
	10,
	2
);

/**
 * Give every H2 in rendered post content an id, and list them for the
 * jump links. An id the editor already set (the block editor's
 * Advanced -> HTML anchor) is kept; otherwise one is made from the
 * heading text, suffixed -2, -3, ... when two headings share a slug.
 *
 * A heading's link text is its Jump link label if set, otherwise the
 * heading text; a heading set to hidden still gets an id (deep links
 * keep working) but isn't listed. The data attributes carrying those
 * settings are removed from the output.
 *
 * Only H2s: they're the post's sections. H3 and below would turn the
 * list into a nested outline the sidebar has no design for.
 *
 * @param string $html Post content, after the_content filters.
 * @return array{html: string, headings: array<int, array{id: string, text: string}>}
 */
function tempo_add_heading_anchors( string $html ): array {
	$headings = array();
	$used     = array();

	$html = preg_replace_callback(
		'#<h2(\s[^>]*)?>(.*?)</h2>#is',
		function ( array $found ) use ( &$headings, &$used ): string {
			$attrs = $found[1] ?? '';
			$text  = trim( html_entity_decode( wp_strip_all_tags( $found[2] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );

			// Jump link settings (the editor's Jump link button, above).
			$hide  = (bool) preg_match( '#\sdata-jump-hide(?:=(["\'])[^"\']*\1)?#i', $attrs );
			$label = preg_match( '#\sdata-jump-label=(["\'])(.*?)\1#i', $attrs, $label_match )
				? trim( html_entity_decode( $label_match[2], ENT_QUOTES | ENT_HTML5, 'UTF-8' ) )
				: '';
			$attrs = preg_replace( '#\sdata-jump-(?:hide|label)(?:=(["\'])[^"\']*\1)?#i', '', $attrs );

			if ( '' === $text ) {
				return '<h2' . $attrs . '>' . $found[2] . '</h2>';
			}

			if ( preg_match( '#\sid\s*=\s*(["\'])(.*?)\1#i', $attrs, $id_match ) && '' !== $id_match[2] ) {
				$id = $id_match[2];
			} else {
				$base = sanitize_title( $text );
				$base = '' !== $base ? $base : 'section';
				$id   = $base;
				$n    = 2;

				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n;
					++$n;
				}

				$attrs = ' id="' . esc_attr( $id ) . '"' . $attrs;
			}

			$used[ $id ] = true;

			if ( ! $hide ) {
				$headings[] = array(
					'id'   => $id,
					'text' => '' !== $label ? $label : $text,
				);
			}

			return '<h2' . $attrs . '>' . $found[2] . '</h2>';
		},
		$html
	);

	return array(
		'html'     => (string) $html,
		'headings' => $headings,
	);
}

/**
 * Where "Back to all articles" goes: the Posts page, or the site home
 * when posts are shown on the front page.
 */
function tempo_get_blog_url(): string {
	$page_id = (int) get_option( 'page_for_posts' );

	return $page_id ? (string) get_permalink( $page_id ) : home_url( '/' );
}
