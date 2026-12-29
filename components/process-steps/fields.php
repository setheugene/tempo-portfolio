<?php
/**
 * ACF flexible-content layout for the Process Steps component.
 *
 * A full-bleed band: an intro panel (WYSIWYG content, topo lines, prev/next
 * arrows) on the left, then a horizontally scrolling strip of photo
 * cards, one per step. Steps are numbered automatically (.01, .02, ...)
 * from their order, so there's no number field.
 *
 * Tabs: Options (Style), Content (intro WYSIWYG), Steps.
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_process_steps',
	'name'       => 'process-steps',
	'label'      => __( 'Process Steps', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'process_steps', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field(
			'process_steps',
			array(
				'instructions'  => __( 'Color theme for the intro panel. Step cards always show white text over their darkened photo.', 'tempo' ),
				'default_value' => 'dark',
			)
		),
		tempo_tab_field( 'process_steps', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_process_steps_content',
			'name'         => 'content',
			'label'        => __( 'Content', 'tempo' ),
			'instructions' => __( 'Shown in the intro panel, above the arrows.', 'tempo' ),
			'type'         => 'wysiwyg',
		),
		tempo_tab_field( 'process_steps', 'steps', __( 'Steps', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_process_steps_steps',
			'name'         => 'steps',
			'label'        => __( 'Steps', 'tempo' ),
			'instructions' => __( 'Numbered automatically in this order.', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Step', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'          => 'field_tempo_process_steps_step_content',
					'name'         => 'content',
					'label'        => __( 'Content', 'tempo' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
					// Step cards are always dark, whatever the Style; preview
					// the editor that way (assets/js/admin/fields.js).
					'wrapper'      => array( 'class' => 'tempo-scope-fixed-dark' ),
				),
				array(
					'key'           => 'field_tempo_process_steps_step_image',
					'name'          => 'image',
					'label'         => __( 'Background Image', 'tempo' ),
					'instructions'  => __( 'Darkened behind the text. Portrait photos crop best.', 'tempo' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
			),
		),
	),
);
