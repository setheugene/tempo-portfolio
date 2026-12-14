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
function tempo_render_image_crop( $field, $size = 'full', $attr = array(), $cover = false ) {
	$value = get_sub_field( $field );
	$url   = is_array( $value ) ? ( $value['image'] ?? '' ) : $value;
	if ( ! $url ) {
		return;
	}
	$attr['class'] = trim( ( $attr['class'] ?? '' ) . ( $cover ? ' absolute inset-0 h-full w-full object-cover' : '' ) );
	echo wp_get_attachment_image( $url, $size, false, $attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- stub output, attributes escaped above.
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
</body>
</html>
