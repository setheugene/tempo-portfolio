<?php
/**
 * ACF flexible-content layout for the __LABEL__ component.
 *
 * Edit the sub_fields below to match what this component needs, then
 * prefix every field key with field_tempo___SLUG_UNDERSCORE___ to
 * avoid key collisions with other components.
 *
 * While you're still building this component, keep '_draft' => true
 * below so it doesn't appear in the client's "Add Component" picker.
 * Remove that line when it's ready to ship.
 */
return array(
	'_draft'     => true,
	'key'        => 'layout_tempo___SLUG_UNDERSCORE__',
	'name'       => '__SLUG__',
	'label'      => __( '__LABEL__', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		array(
			'key'   => 'field_tempo___SLUG_UNDERSCORE___headline',
			'name'  => 'headline',
			'label' => __( 'Headline', 'tempo' ),
			'type'  => 'text',
		),
	),
);
