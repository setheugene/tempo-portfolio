<?php
/**
 * ACF flexible-content layout for the Feature Grid component.
 *
 * Tabs: Options (Style, Columns), Content (headline/subheadline),
 * Features (the repeater; each feature's icon stays with its row
 * rather than moving to a Media tab).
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
			'key'   => 'field_tempo_feature_grid_headline',
			'name'  => 'headline',
			'label' => __( 'Headline', 'tempo' ),
			'type'  => 'text',
		),
		array(
			'key'   => 'field_tempo_feature_grid_subheadline',
			'name'  => 'subheadline',
			'label' => __( 'Subheadline', 'tempo' ),
			'type'  => 'textarea',
			'rows'  => 2,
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
					'key'   => 'field_tempo_feature_grid_feature_title',
					'name'  => 'title',
					'label' => __( 'Title', 'tempo' ),
					'type'  => 'text',
				),
				array(
					'key'   => 'field_tempo_feature_grid_feature_description',
					'name'  => 'description',
					'label' => __( 'Description', 'tempo' ),
					'type'  => 'textarea',
					'rows'  => 3,
				),
			),
		),
	),
);
