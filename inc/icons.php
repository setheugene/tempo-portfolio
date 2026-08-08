<?php
/**
 * Inline SVG social icons. Icons use fill="currentColor" so they
 * automatically pick up whatever text-*-fill color is active in
 * their surrounding .theme-* scope (see assets/css/theme-scopes.css)
 * — no per-icon color classes needed.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Supported social platforms. Single source of truth, reused for both
 * the ACF select field's choices (inc/options.php) and accessible
 * link labels (footer.php) so the two can't drift apart.
 *
 * @return array<string, string> Platform slug => human-readable label.
 */
function tempo_get_social_platforms(): array {
	return array(
		'facebook'  => __( 'Facebook', 'tempo' ),
		'instagram' => __( 'Instagram', 'tempo' ),
		'x'         => __( 'X (Twitter)', 'tempo' ),
		'linkedin'  => __( 'LinkedIn', 'tempo' ),
		'youtube'   => __( 'YouTube', 'tempo' ),
		'tiktok'    => __( 'TikTok', 'tempo' ),
		'pinterest' => __( 'Pinterest', 'tempo' ),
	);
}

/**
 * Get inline SVG markup for a social platform icon.
 *
 * @param string $platform One of the keys from tempo_get_social_platforms().
 * @return string Raw <svg>...</svg> markup, or '' if unrecognized.
 */
function tempo_get_social_icon( string $platform ): string {
	$attrs = 'xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"';

	return match ( $platform ) {
		'facebook'  => "<svg $attrs><path d=\"M22 12.06C22 6.51 17.52 2 12 2S2 6.51 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.9 3.77-3.9 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.89h2.78l-.44 2.91h-2.34V22c4.78-.76 8.44-4.92 8.44-9.94Z\"/></svg>",
		'instagram' => "<svg $attrs><path d=\"M12 2c2.72 0 3.06.01 4.12.06 1.06.05 1.79.22 2.43.47.66.26 1.21.6 1.76 1.15.55.55.9 1.1 1.15 1.76.25.64.42 1.37.47 2.43.05 1.06.06 1.4.06 4.12s-.01 3.06-.06 4.12c-.05 1.06-.22 1.79-.47 2.43a4.9 4.9 0 0 1-1.15 1.76 4.9 4.9 0 0 1-1.76 1.15c-.64.25-1.37.42-2.43.47-1.06.05-1.4.06-4.12.06s-3.06-.01-4.12-.06c-1.06-.05-1.79-.22-2.43-.47a4.9 4.9 0 0 1-1.76-1.15 4.9 4.9 0 0 1-1.15-1.76c-.25-.64-.42-1.37-.47-2.43C2.01 15.06 2 14.72 2 12s.01-3.06.06-4.12c.05-1.06.22-1.79.47-2.43.26-.66.6-1.21 1.15-1.76a4.9 4.9 0 0 1 1.76-1.15c.64-.25 1.37-.42 2.43-.47C8.94 2.01 9.28 2 12 2Zm0 3.15A6.85 6.85 0 1 0 12 18.85 6.85 6.85 0 0 0 12 5.15Zm0 11.3A4.45 4.45 0 1 1 12 7.55a4.45 4.45 0 0 1 0 8.9Zm7.13-11.57a1.6 1.6 0 1 1-3.2 0 1.6 1.6 0 0 1 3.2 0Z\"/></svg>",
		'x'         => "<svg $attrs><path d=\"M18.9 2H22l-7.6 8.7L23.3 22h-6.9l-5.4-6.6L4.8 22H1.7l8.1-9.3L1 2h7l4.9 6.1L18.9 2Zm-1.2 18h1.9L7.4 3.9H5.4L17.7 20Z\"/></svg>",
		'linkedin'  => "<svg $attrs><path d=\"M4.98 3.5C4.98 4.88 3.9 6 2.5 6S0 4.88 0 3.5 1.12 1 2.5 1s2.48 1.12 2.48 2.5ZM.24 8.24h4.5V23H.24V8.24ZM8.5 8.24h4.31v2.01h.06c.6-1.13 2.06-2.32 4.24-2.32 4.53 0 5.37 2.98 5.37 6.86V23h-4.5v-6.36c0-1.52-.03-3.47-2.11-3.47-2.12 0-2.44 1.65-2.44 3.36V23H8.5V8.24Z\"/></svg>",
		'youtube'   => "<svg $attrs><path d=\"M23.5 6.19a3 3 0 0 0-2.11-2.13C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.39.56A3 3 0 0 0 .5 6.19 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.81 3 3 0 0 0 2.11 2.13c1.89.56 9.39.56 9.39.56s7.5 0 9.39-.56a3 3 0 0 0 2.11-2.13A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.81ZM9.6 15.6V8.4l6.3 3.6-6.3 3.6Z\"/></svg>",
		'tiktok'    => "<svg $attrs><path d=\"M16.6 2h-3.3v13.9a2.87 2.87 0 1 1-2.03-2.75V9.77a6.2 6.2 0 1 0 5.33 6.13V8.3a8.2 8.2 0 0 0 4.9 1.6V6.6a4.9 4.9 0 0 1-4.9-4.6Z\"/></svg>",
		'pinterest' => "<svg $attrs><path d=\"M12 2C6.48 2 2 6.35 2 11.7c0 4.1 2.6 7.6 6.24 9-.09-.77-.16-1.95.03-2.79.18-.76 1.16-4.83 1.16-4.83s-.3-.58-.3-1.45c0-1.36.8-2.37 1.79-2.37.84 0 1.25.62 1.25 1.36 0 .83-.54 2.07-.82 3.22-.23.96.49 1.75 1.46 1.75 1.75 0 3.1-1.82 3.1-4.45 0-2.33-1.7-3.96-4.13-3.96-2.81 0-4.46 2.08-4.46 4.23 0 .84.33 1.74.73 2.23a.29.29 0 0 1 .07.28c-.08.32-.25 1-.29 1.15-.04.19-.15.23-.35.14-1.3-.6-2.11-2.5-2.11-4.02 0-3.27 2.38-6.28 6.87-6.28 3.61 0 6.42 2.57 6.42 6.01 0 3.58-2.26 6.47-5.4 6.47-1.05 0-2.04-.55-2.38-1.19l-.65 2.46c-.24.9-.87 2.03-1.3 2.72.98.3 2.01.46 3.09.46 5.52 0 10-4.35 10-9.7C22 6.35 17.52 2 12 2Z\"/></svg>",
		default     => '',
	};
}

/**
 * Inline SVG UI (chrome) icons — hamburger/close/chevron. Deliberately
 * separate from tempo_get_social_icon(): these are stroke-based line
 * icons (not solid glyphs), so they share the currentColor convention
 * but not a single match() arm list.
 *
 * @param string $name One of 'menu', 'close', 'chevron-down'.
 * @return string Raw <svg>...</svg> markup, or '' if unrecognized.
 */
function tempo_get_ui_icon( string $name ): string {
	$attrs = 'xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';

	return match ( $name ) {
		'menu'         => "<svg $attrs><line x1=\"3\" y1=\"6\" x2=\"21\" y2=\"6\"/><line x1=\"3\" y1=\"12\" x2=\"21\" y2=\"12\"/><line x1=\"3\" y1=\"18\" x2=\"21\" y2=\"18\"/></svg>",
		'close'        => "<svg $attrs><line x1=\"6\" y1=\"6\" x2=\"18\" y2=\"18\"/><line x1=\"18\" y1=\"6\" x2=\"6\" y2=\"18\"/></svg>",
		'chevron-down' => "<svg $attrs><polyline points=\"6 9 12 15 18 9\"/></svg>",
		default        => '',
	};
}
