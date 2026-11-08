<?php
/**
 * ACF flexible-content layout for the Feature Grid component.
 *
 * Edit the sub_fields below to match what this component needs, then
 * prefix every field key with field_tempo_feature_grid_ to
 * avoid key collisions with other components.
 *
 * While you're still building this component, keep '_draft' => true
 * below so it doesn't appear in the client's "Add Component" picker.
 * Remove that line when it's ready to ship.
 */
return array(
	'key'        => 'layout_tempo_feature_grid',
	'name'       => 'feature-grid',
	'label'      => __( 'Feature Grid', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_style_field( 'feature_grid' ),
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
