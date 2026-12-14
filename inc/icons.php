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
		'github'    => __( 'GitHub', 'tempo' ),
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
	// LinkedIn and GitHub come from the Figma footer (node 2160:1812) and
	// are drawn as full circular marks on a 32px grid.
	$attrs_32 = 'xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true" focusable="false"';

	return match ( $platform ) {
		'facebook'  => "<svg $attrs><path d=\"M22 12.06C22 6.51 17.52 2 12 2S2 6.51 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.51 1.49-3.9 3.77-3.9 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.89h2.78l-.44 2.91h-2.34V22c4.78-.76 8.44-4.92 8.44-9.94Z\"/></svg>",
		'instagram' => "<svg $attrs><path d=\"M12 2c2.72 0 3.06.01 4.12.06 1.06.05 1.79.22 2.43.47.66.26 1.21.6 1.76 1.15.55.55.9 1.1 1.15 1.76.25.64.42 1.37.47 2.43.05 1.06.06 1.4.06 4.12s-.01 3.06-.06 4.12c-.05 1.06-.22 1.79-.47 2.43a4.9 4.9 0 0 1-1.15 1.76 4.9 4.9 0 0 1-1.76 1.15c-.64.25-1.37.42-2.43.47-1.06.05-1.4.06-4.12.06s-3.06-.01-4.12-.06c-1.06-.05-1.79-.22-2.43-.47a4.9 4.9 0 0 1-1.76-1.15 4.9 4.9 0 0 1-1.15-1.76c-.25-.64-.42-1.37-.47-2.43C2.01 15.06 2 14.72 2 12s.01-3.06.06-4.12c.05-1.06.22-1.79.47-2.43.26-.66.6-1.21 1.15-1.76a4.9 4.9 0 0 1 1.76-1.15c.64-.25 1.37-.42 2.43-.47C8.94 2.01 9.28 2 12 2Zm0 3.15A6.85 6.85 0 1 0 12 18.85 6.85 6.85 0 0 0 12 5.15Zm0 11.3A4.45 4.45 0 1 1 12 7.55a4.45 4.45 0 0 1 0 8.9Zm7.13-11.57a1.6 1.6 0 1 1-3.2 0 1.6 1.6 0 0 1 3.2 0Z\"/></svg>",
		'x'         => "<svg $attrs><path d=\"M18.9 2H22l-7.6 8.7L23.3 22h-6.9l-5.4-6.6L4.8 22H1.7l8.1-9.3L1 2h7l4.9 6.1L18.9 2Zm-1.2 18h1.9L7.4 3.9H5.4L17.7 20Z\"/></svg>",
		'linkedin'  => "<svg $attrs_32><path d=\"M16 0C24.8366 0 32 7.16344 32 16C32 24.8366 24.8366 32 16 32C7.16344 32 0 24.8366 0 16C2.57703e-07 7.16344 7.16344 2.5772e-07 16 0ZM7.68066 24.1465H11.3066V13.252H7.68066V24.1465ZM20.209 12.9961C18.2841 12.9961 17.4217 14.0531 16.9404 14.7949V13.252H13.3145C13.3621 14.2717 13.3147 24.0982 13.3145 24.1465H16.9404V18.0625C16.9404 17.7369 16.9637 17.4118 17.0596 17.1787C17.3216 16.5283 17.9184 15.8547 18.9199 15.8545C20.2324 15.8545 20.7577 16.8536 20.7578 18.3174V24.1465H24.3838V17.8994C24.3836 14.5535 22.5948 12.9962 20.209 12.9961ZM9.51758 8C8.27741 8.00019 7.4668 8.81377 7.4668 9.88184C7.46682 10.9278 8.25354 11.7645 9.4707 11.7646H9.49414C10.7584 11.7646 11.5459 10.9279 11.5459 9.88184C11.5224 8.81364 10.758 8 9.51758 8Z\"/></svg>",
		'github'    => "<svg $attrs_32><path fill-rule=\"evenodd\" clip-rule=\"evenodd\" d=\"M16 0C7.16 0 0 7.3411 0 16.4047C0 23.6638 4.58 29.795 10.94 31.9687C11.74 32.1122 12.04 31.6201 12.04 31.1894C12.04 30.7998 12.02 29.508 12.02 28.1341C8 28.8928 6.96 27.1293 6.64 26.2065C6.46 25.7349 5.68 24.279 5 23.8893C4.44 23.5818 3.64 22.823 4.98 22.8025C6.24 22.782 7.14 23.9919 7.44 24.484C8.88 26.9652 11.18 26.268 12.1 25.8374C12.24 24.7711 12.66 24.0534 13.12 23.6433C9.56 23.2332 5.84 21.8183 5.84 15.5435C5.84 13.7594 6.46 12.283 7.48 11.1347C7.32 10.7246 6.76 9.04309 7.64 6.78745C7.64 6.78745 8.98 6.35682 12.04 8.46893C13.32 8.09982 14.68 7.91527 16.04 7.91527C17.4 7.91527 18.76 8.09982 20.04 8.46893C23.1 6.33632 24.44 6.78745 24.44 6.78745C25.32 9.04309 24.76 10.7246 24.6 11.1347C25.62 12.283 26.24 13.7389 26.24 15.5435C26.24 21.8388 22.5 23.2332 18.94 23.6433C19.52 24.1559 20.02 25.1402 20.02 26.6781C20.02 28.8723 20 30.6358 20 31.1894C20 31.6201 20.3 32.1327 21.1 31.9687C27.42 29.795 32 23.6433 32 16.4047C32 7.3411 24.84 0 16 0Z\"/></svg>",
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
