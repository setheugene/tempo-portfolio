<?php
/**
 * Media library — SVG upload support.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allow SVG uploads, restricted to admins — SVG markup can carry embedded
 * scripts, so lower-privilege roles (authors/contributors) stay unable to
 * upload one.
 */
add_filter(
	'upload_mimes',
	function ( array $mimes ): array {
		if ( current_user_can( 'manage_options' ) ) {
			$mimes['svg'] = 'image/svg+xml';
		}

		return $mimes;
	}
);

/**
 * WordPress' real-mime-type sniff (finfo) doesn't recognize SVGs, which
 * otherwise fails the upload with a "file type does not match extension"
 * error even for a well-formed file.
 */
add_filter(
	'wp_check_filetype_and_ext',
	function ( array $data, string $file, string $filename ): array {
		if ( current_user_can( 'manage_options' ) && str_ends_with( strtolower( $filename ), '.svg' ) ) {
			$data['ext']             = 'svg';
			$data['type']            = 'image/svg+xml';
			$data['proper_filename'] = $filename;
		}

		return $data;
	},
	10,
	3
);

/**
 * Attachment metadata generation skips SVGs (getimagesize() can't read
 * them), which leaves them without a width/height and shows a generic file
 * icon instead of the actual image in the media library grid.
 */
add_filter(
	'wp_generate_attachment_metadata',
	function ( $metadata, int $attachment_id ) {
		if ( 'image/svg+xml' !== get_post_mime_type( $attachment_id ) ) {
			return $metadata;
		}

		$file = get_attached_file( $attachment_id );
		$svg  = $file ? @simplexml_load_file( $file ) : false; // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- malformed SVG upload shouldn't fatal, metadata just stays empty.

		if ( ! $svg ) {
			return $metadata;
		}

		$attributes = $svg->attributes();

		if ( $attributes->width && $attributes->height ) {
			return array(
				'width'  => (int) $attributes->width,
				'height' => (int) $attributes->height,
			);
		}

		if ( $attributes->viewBox ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- viewBox is the SVG spec's attribute name, not ours to rename.
			$viewbox = explode( ' ', (string) $attributes->viewBox ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase

			if ( 4 === count( $viewbox ) ) {
				return array(
					'width'  => (int) $viewbox[2],
					'height' => (int) $viewbox[3],
				);
			}
		}

		return $metadata;
	},
	10,
	2
);
