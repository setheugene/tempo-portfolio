<?php
/**
 * Shared "image with fixed-ratio crop/pan/zoom" ACF field.
 *
 * tempo_image_crop_field() is a group field (image upload + a JS-rendered
 * pan/zoom preview + three hidden numeric crop-state fields), instantiated
 * per component exactly like tempo_style_field() (inc/fields.php) — a PHP
 * factory returning a field array, not ACF's actual "Clone" field type.
 * tempo_render_image_crop() is the matching render-side helper.
 *
 * The crop is applied entirely in CSS on the front end (a fixed
 * aspect-ratio frame + transform/object-position) — no WP_Image_Editor,
 * no generated attachment files, no server-side regeneration.
 *
 * @package Tempo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a reusable "image + crop/pan/zoom" group field.
 *
 * @param string $slug       Component slug fragment, same convention as
 *                            tempo_style_field()'s $slug — keeps every
 *                            generated key unique across layouts.
 * @param string $field_name The group's own field name — schema-permanent,
 *                            same data-schema rule as any other field name
 *                            (see CLAUDE.md).
 * @param string $label      Admin label for the group field.
 * @param float  $ratio      Width ÷ height of the crop frame (e.g. 16/9,
 *                            or 1 for square). Fixed in code, never
 *                            editor-configurable — stashed on the field
 *                            array as a custom 'tempo_ratio' key so
 *                            tempo_render_image_crop() can re-derive it
 *                            from ACF's own field settings instead of a
 *                            second literal at the render call site.
 * @param bool   $required   Whether the image upload itself is required.
 */
function tempo_image_crop_field( string $slug, string $field_name, string $label, float $ratio, bool $required = false ): array {
	$key = "field_tempo_{$slug}_{$field_name}";

	return array(
		'key'         => $key,
		'name'        => $field_name,
		'label'       => $label,
		'type'        => 'group',
		'layout'      => 'block',
		'tempo_ratio' => $ratio,
		'wrapper'     => array(
			'class' => 'tempo-crop-group-field',
		),
		'sub_fields'  => array(
			array(
				'key'           => "{$key}_image",
				'name'          => 'image',
				'label'         => __( 'Image', 'tempo' ),
				'type'          => 'image',
				'required'      => $required ? 1 : 0,
				'return_format' => 'id',
				// 'large', not a smaller size — this is also the source
				// resolution the crop tool's own big draggable preview
				// reads (assets/js/admin/image-crop.js pulls the src
				// straight off this field's own <img>), so a low-res
				// preview_size here would blur the crop tool once
				// zoomed, not just this field's own thumbnail. The
				// small on-screen size of *this* field's own preview is
				// a CSS max-width (admin-image-crop.css), not a smaller
				// source image.
				'preview_size'  => 'large',
				'wrapper'       => array(
					'class' => 'tempo-crop-source-field',
				),
			),
			array(
				'key'       => "{$key}_crop_ui",
				'name'      => 'crop_ui',
				'label'     => __( 'Crop', 'tempo' ),
				'type'      => 'message',
				'message'   => '<div class="tempo-crop-mount" data-tempo-crop-mount data-ratio="' . esc_attr( (string) $ratio ) . '"></div>',
				'new_lines' => '',
				'esc_html'  => 0,
				'wrapper'   => array(
					'class' => 'tempo-crop-ui-field',
				),
			),
			array(
				'key'           => "{$key}_crop_zoom",
				'name'          => 'crop_zoom',
				'label'         => __( 'Crop Zoom', 'tempo' ),
				'type'          => 'number',
				'default_value' => 1,
				'min'           => 1,
				'max'           => 4,
				'step'          => 0.01,
				'wrapper'       => array(
					'class' => 'tempo-crop-value-field',
				),
			),
			array(
				'key'           => "{$key}_crop_x",
				'name'          => 'crop_x',
				'label'         => __( 'Crop X', 'tempo' ),
				'type'          => 'number',
				'default_value' => 50,
				'min'           => 0,
				'max'           => 100,
				'step'          => 0.01,
				'wrapper'       => array(
					'class' => 'tempo-crop-value-field',
				),
			),
			array(
				'key'           => "{$key}_crop_y",
				'name'          => 'crop_y',
				'label'         => __( 'Crop Y', 'tempo' ),
				'type'          => 'number',
				'default_value' => 50,
				'min'           => 0,
				'max'           => 100,
				'step'          => 0.01,
				'wrapper'       => array(
					'class' => 'tempo-crop-value-field',
				),
			),
		),
	);
}

/**
 * Render a tempo_image_crop_field() group's value as a fixed-aspect-ratio
 * frame with the image positioned per its saved pan/zoom state. Must be
 * called from inside the active flexible-content row (have_rows()/
 * the_row()), same implicit-context convention as a bare get_sub_field().
 *
 * @param string $field_name The group field's name, e.g. 'background_image'.
 * @param string $image_size Registered WP image size (or 'full') to render
 *                            — sized generously enough to cover the frame
 *                            at max zoom, not the true post-crop dimensions.
 * @param array  $atts       Extra <img> attributes merged in, same shape
 *                            wp_get_attachment_image() accepts. 'class' is
 *                            appended to the required framing classes.
 * @param bool   $fill       False (default): the wrapper is sized by the
 *                            field's own fixed aspect ratio — for images
 *                            that own their box (a card thumbnail, an
 *                            avatar). True: the wrapper instead absolutely
 *                            fills its positioned ancestor (`absolute
 *                            inset-0`) with no aspect-ratio box of its
 *                            own — for a full-bleed section background
 *                            whose actual on-screen ratio is decided by
 *                            responsive layout (viewport height, etc.),
 *                            not a fixed box. The field's ratio is still
 *                            used as the frame the editor composes
 *                            against in wp-admin either way; only the
 *                            front-end box-sizing differs.
 */
function tempo_render_image_crop( string $field_name, string $image_size = 'tempo-wide', array $atts = array(), bool $fill = false ): void {
	$crop = get_sub_field( $field_name );

	if ( empty( $crop['image'] ) ) {
		return;
	}

	$field_object = get_sub_field_object( $field_name );
	$ratio        = isset( $field_object['tempo_ratio'] ) ? (float) $field_object['tempo_ratio'] : 1.0;

	$zoom = isset( $crop['crop_zoom'] ) ? max( 1.0, (float) $crop['crop_zoom'] ) : 1.0;
	$x    = isset( $crop['crop_x'] ) ? min( 100.0, max( 0.0, (float) $crop['crop_x'] ) ) : 50.0;
	$y    = isset( $crop['crop_y'] ) ? min( 100.0, max( 0.0, (float) $crop['crop_y'] ) ) : 50.0;

	$extra_class = $atts['class'] ?? '';
	unset( $atts['class'] );

	$atts = wp_parse_args(
		$atts,
		array(
			'alt'     => '',
			'loading' => 'lazy',
		)
	);

	$atts['class'] = trim( 'absolute inset-0 h-full w-full object-cover ' . $extra_class );
	$atts['style'] = sprintf(
		'object-position: %1$s%% %2$s%%; transform-origin: %1$s%% %2$s%%; transform: scale(%3$s);',
		esc_attr( (string) $x ),
		esc_attr( (string) $y ),
		esc_attr( (string) $zoom )
	);

	$wrapper_class = 'tempo-crop-frame overflow-hidden ' . ( $fill ? 'absolute inset-0 h-full w-full' : 'relative' );
	$wrapper_style = $fill ? '' : sprintf( 'aspect-ratio: %s;', esc_attr( (string) $ratio ) );
	?>
	<div class="<?php echo esc_attr( trim( $wrapper_class ) ); ?>" style="<?php echo esc_attr( $wrapper_style ); ?>">
		<?php echo wp_get_attachment_image( (int) $crop['image'], $image_size, false, $atts ); ?>
	</div>
	<?php
}

/**
 * Load the admin-only JS/CSS that turns each tempo_image_crop_field()
 * group's image sub-field into a live drag-to-pan/scroll-to-zoom tool —
 * Page Components edit screens only, same gating as inc/fields.php's Style-field
 * assets.
 */
add_action(
	'admin_enqueue_scripts',
	function ( string $hook_suffix ): void {
		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		if ( ! in_array( get_current_screen()?->post_type, tempo_get_component_post_types(), true ) ) {
			return;
		}

		tempo_vite_enqueue_style( 'tempo-admin-image-crop', 'assets/css/admin-image-crop.css' );
		tempo_vite_enqueue_script( 'tempo-admin-image-crop', 'assets/js/admin/image-crop.js', array( 'acf-input', 'acf-pro-input' ), true );
	}
);
