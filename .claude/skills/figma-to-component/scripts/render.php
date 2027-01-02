<?php
/**
 * Renders one component's template to a standalone HTML page, outside
 * WordPress, using field values from a JSON fixture. Used by
 * preview.mjs; can also be run directly:
 *
 *   php render.php <slug> <fixture.json>  > page.html
 *
 * The page links the BUILT CSS (dist/, so run `npm run build` first)
 * with root-relative URLs, so it must be served from the theme root
 * (preview.mjs does that). CSS masks/backgrounds don't load over
 * file://.
 *
 * Fixture format: a JSON object of sub-field values, exactly what
 * get_sub_field() should return (repeaters as arrays of row objects).
 * Optional keys:
 *   "_above" / "_below"  scope of the neighbor section rendered above/
 *                        below ("light" | "dark" | "accent" | null to
 *                        omit), default "light" — lets you check the
 *                        .theme-spacing halving rules.
 *   "_options"           values for tempo_option().
 *   "_posts"             posts for the WP_Query/loop stubs, an array of
 *                        { "title", "image" (URL), "url" }. The query
 *                        returns the first posts_per_page of them.
 * Image fields: give a URL string instead of an attachment ID; the
 * wp_get_attachment_image() stub renders it as a plain <img>.
 *
 * Only the WordPress/ACF/theme functions components commonly call are
 * stubbed below. If a template calls something else, add a stub here
 * (guarded with function_exists) rather than editing the component.
 */

// The theme folder is web-accessible; this is a CLI dev tool only.
if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

if ( $argc < 3 ) {
	fwrite( STDERR, "Usage: php render.php <slug> <fixture.json>\n" );
	exit( 1 );
}

$tempo_root     = dirname( __DIR__, 4 );
$tempo_slug     = $argv[1];
$tempo_template = "{$tempo_root}/components/{$tempo_slug}/{$tempo_slug}.php";
$tempo_fixture  = json_decode( (string) file_get_contents( $argv[2] ), true );

if ( ! is_file( $tempo_template ) ) {
	fwrite( STDERR, "No template at {$tempo_template}\n" );
	exit( 1 );
}
if ( ! is_array( $tempo_fixture ) ) {
	fwrite( STDERR, "Fixture {$argv[2]} is not a JSON object\n" );
	exit( 1 );
}

$tempo_manifest_path = "{$tempo_root}/dist/.vite/manifest.json";
if ( ! is_file( $tempo_manifest_path ) ) {
	fwrite( STDERR, "No dist/.vite/manifest.json — run `npm run build` first\n" );
	exit( 1 );
}
$tempo_manifest = json_decode( (string) file_get_contents( $tempo_manifest_path ), true );

$tempo_css = array();
foreach ( array( 'assets/css/app.css', "components/{$tempo_slug}/{$tempo_slug}.css" ) as $tempo_entry ) {
	if ( isset( $tempo_manifest[ $tempo_entry ]['file'] ) ) {
		$tempo_css[] = '/dist/' . $tempo_manifest[ $tempo_entry ]['file'];
	}
}

// The component's own built JS (arrows, toggles), so behavior shows in
// screenshots. animate.js is left out on purpose (see the <style> below).
$tempo_js_entry = "components/{$tempo_slug}/{$tempo_slug}.js";
$tempo_js       = isset( $tempo_manifest[ $tempo_js_entry ]['file'] ) ? '/dist/' . $tempo_manifest[ $tempo_js_entry ]['file'] : '';

$GLOBALS['tempo_preview_fields'] = $tempo_fixture;

// --- Stubs -----------------------------------------------------------

function __( $text ) {
	return $text;
}
function esc_html__( $text ) {
	return esc_html( $text );
}
function esc_attr__( $text ) {
	return esc_attr( $text );
}
function esc_html_e( $text ) {
	echo esc_html( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the esc_html() stub.
}
function esc_attr_e( $text ) {
	echo esc_attr( $text ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by the esc_attr() stub.
}
function wp_unique_id( $prefix = '' ) {
	static $id = 0;
	return $prefix . ( ++$id );
}
function esc_html( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}
function esc_attr( $text ) {
	return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
}
function esc_url( $url ) {
	return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' );
}
function wp_kses_post( $html ) {
	return (string) $html;
}
function get_sub_field( $name ) {
	return $GLOBALS['tempo_preview_fields'][ $name ] ?? null;
}
function tempo_option( $name, $fallback = '' ) {
	$value = $GLOBALS['tempo_preview_fields']['_options'][ $name ] ?? null;
	return $value ? $value : $fallback;
}
function apply_filters( $tag, $value ) {
	// Rough wpautop: wrap blank-line-separated text in <p> unless the
	// content already has block markup (WYSIWYG output usually does).
	if ( 'the_content' === $tag && is_string( $value ) && ! preg_match( '/<(p|h[1-6]|ul|ol|div)\b/i', $value ) ) {
		$paras = preg_split( '/\n\s*\n/', trim( $value ) );
		return '<p>' . implode( "</p>\n<p>", array_map( 'nl2br', $paras ) ) . '</p>';
	}
	return $value;
}
function wp_get_attachment_image_src( $image ) {
	if ( ! is_string( $image ) || '' === $image ) {
		return false;
	}
	$size = @getimagesize( $image ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- unreachable URL just means no size.
	return $size ? array( $image, $size[0], $size[1], false ) : array( $image, 0, 0, false );
}
function wp_get_attachment_image_url( $image ) {
	return is_string( $image ) ? $image : '';
}
function wp_get_attachment_image( $image, $size = 'full', $icon = false, $attr = array() ) {
	if ( ! is_string( $image ) || '' === $image ) {
		return '';
	}
	$attr = array_merge( array( 'alt' => '' ), (array) $attr, array( 'src' => $image ) );
	$html = '<img';
	foreach ( $attr as $key => $value ) {
		$html .= ' ' . $key . '="' . esc_attr( $value ) . '"';
	}
	return $html . '>';
}
function tempo_heading_tag( $value, $fallback = 'h2' ) {
	return is_string( $value ) && preg_match( '/^(h[1-6]|p)$/', $value ) ? $value : $fallback;
}
function tempo_contrast_scope( $style ) {
	return 'dark' === $style ? 'light' : 'dark';
}
function tempo_render_image_crop( $field, $size = 'full', $attr = array(), $cover = false ) {
	$value = get_sub_field( $field );
	$url   = is_array( $value ) ? ( $value['image'] ?? '' ) : $value;
	if ( ! $url ) {
		return;
	}
	$attr['class'] = trim( ( $attr['class'] ?? '' ) . ( $cover ? ' absolute inset-0 h-full w-full object-cover' : '' ) );
	echo wp_get_attachment_image( $url, $size, false, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- stub output, attributes escaped above.
}

// --- Post loop stubs (WP_Query, template parts, the_* tags) ----------

$GLOBALS['tempo_preview_post'] = null;

function absint( $value ) {
	return abs( (int) $value );
}
function is_singular( $post_types = '' ) {
	return false;
}
function get_queried_object_id() {
	return 0;
}
function wp_parse_args( $args, $defaults = array() ) {
	return array_merge( $defaults, (array) $args );
}
/** Minimal WP_Query: serves the fixture's "_posts". */
class WP_Query {
	private $posts;
	private $index = 0;
	public function __construct( $args = array() ) {
		$posts       = $GLOBALS['tempo_preview_fields']['_posts'] ?? array();
		$limit       = (int) ( $args['posts_per_page'] ?? 10 );
		$this->posts = $limit > 0 ? array_slice( $posts, 0, $limit ) : $posts;
	}
	public function have_posts() {
		return $this->index < count( $this->posts );
	}
	public function the_post() {
		$GLOBALS['tempo_preview_post'] = $this->posts[ $this->index++ ];
	}
}
/** Stand-in IDs, one per fixture post (count caps it); WP_Query serves the posts. */
function tempo_get_related_post_ids( $source, $opts = array() ) {
	$total = count( $GLOBALS['tempo_preview_fields']['_posts'] ?? array() );
	$count = (int) ( $opts['count'] ?? 6 );
	return $total ? range( 1, $count > 0 ? min( $count, $total ) : $total ) : array();
}
function wp_reset_postdata() {
	$GLOBALS['tempo_preview_post'] = null;
}
function get_template_part( $slug, $name = null, $args = array() ) {
	include $GLOBALS['tempo_root'] . "/{$slug}.php";
}
function post_class( $classes = '' ) {
	echo 'class="' . esc_attr( 'post type-post ' . $classes ) . '"';
}
function has_post_thumbnail() {
	return ! empty( $GLOBALS['tempo_preview_post']['image'] );
}
function the_post_thumbnail( $size = 'full', $attr = array() ) {
	echo wp_get_attachment_image( $GLOBALS['tempo_preview_post']['image'] ?? '', $size, false, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- stub output, attributes escaped.
}
function the_permalink() {
	echo esc_url( $GLOBALS['tempo_preview_post']['url'] ?? '#' );
}
function the_title() {
	echo esc_html( $GLOBALS['tempo_preview_post']['title'] ?? '' );
}

// --- Page ------------------------------------------------------------

/**
 * A plain neighbor section, so .theme-spacing's same-scope halving and
 * the color seams can be checked.
 */
function tempo_preview_neighbor( $scope, $label ) {
	if ( ! $scope ) {
		return;
	}
	printf(
		'<section class="theme-%1$s theme-spacing tempo-container bg-background-fill text-foreground-fill"><p>%2$s (%1$s)</p></section>',
		esc_attr( $scope ),
		esc_html( $label )
	);
}

$tempo_above = array_key_exists( '_above', $tempo_fixture ) ? $tempo_fixture['_above'] : 'light';
$tempo_below = array_key_exists( '_below', $tempo_fixture ) ? $tempo_fixture['_below'] : 'light';
?>
<!doctype html>
<html lang="en" class="js-fade-ready">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html( $tempo_slug ); ?> preview</title>
<?php foreach ( $tempo_css as $tempo_href ) : ?>
<link rel="stylesheet" href="<?php echo esc_url( $tempo_href ); ?>">
<?php endforeach; ?>
<style>
	/* Show .fade-in content immediately; the reveal is animate.js's job, not under test here. */
	.fade-in { opacity: 1 !important; transform: none !important; }
	/* Stand-in for header.php: same fixed position and --nav-height, no real menu. */
	.preview-nav { position: fixed; inset: 0 0 auto; z-index: 40; height: var(--nav-height); background: #fff; border-bottom: 1px solid #ccc; display: flex; align-items: center; padding-inline: 16px; font: 12px/1 monospace; }
</style>
</head>
<body>
<div class="preview-nav site-header">stand-in nav (height: var(--nav-height))</div>
<main class="site-main">
<?php
tempo_preview_neighbor( $tempo_above, 'Section above' );
include $tempo_template;
tempo_preview_neighbor( $tempo_below, 'Section below' );
?>
<div style="height: 100vh"></div>
</main>
<?php if ( $tempo_js ) : ?>
<script type="module" src="<?php echo esc_url( $tempo_js ); ?>"></script>
<?php endif; ?>
</body>
</html>
