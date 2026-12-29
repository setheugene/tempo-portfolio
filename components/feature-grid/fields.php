<?php
/**
 * ACF flexible-content layout for the Feature Grid component.
 *
 * The intro and each feature are one WYSIWYG apiece; a feature's icon
 * stays a separate image above its text.
 *
 * Tabs: Options (Style, Columns), Content (intro), Features (the
 * repeater; each feature's icon stays with its row rather than moving
 * to a Media tab).
 */
return array(
	'key'        => 'layout_tempo_feature_grid',
	'name'       => 'feature-grid',
	'label'      => __( 'Feature Grid', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'feature_grid', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'feature_grid' ),
		array(
			'key'           => 'field_tempo_feature_grid_columns',
			'name'          => 'columns',
			'label'         => __( 'Columns', 'tempo' ),
			'type'          => 'select',
			'choices'       => array(
				'2' => __( '2', 'tempo' ),
				'3' => __( '3', 'tempo' ),
				'4' => __( '4', 'tempo' ),
			),
			'default_value' => '3',
		),
		tempo_tab_field( 'feature_grid', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_feature_grid_content',
			'name'         => 'content',
			'label'        => __( 'Intro', 'tempo' ),
			'type'         => 'wysiwyg',
			'instructions' => __( 'Centered above the grid.', 'tempo' ),
			'media_upload' => 0,
		),
		tempo_tab_field( 'feature_grid', 'features', __( 'Features', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_feature_grid_features',
			'name'         => 'features',
			'label'        => __( 'Features', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Feature', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'           => 'field_tempo_feature_grid_feature_icon',
					'name'          => 'icon',
					'label'         => __( 'Icon', 'tempo' ),
					'type'          => 'image',
					'return_format' => 'id',
				),
				array(
					'key'          => 'field_tempo_feature_grid_feature_content',
					'name'         => 'content',
					'label'        => __( 'Content', 'tempo' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
				),
			),
		),
	),
);
