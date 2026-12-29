<?php
/**
 * ACF flexible-content layout for the Global Component component.
 *
 * Places a Global Component (inc/global-components.php) on the page:
 * its own rows render here, in order, as if they were this page's.
 * One field, so no tabs and no Style picker: each row inside the
 * Global Component has its own.
 *
 * Hidden from the picker on a Global Component's own edit screen, so
 * one can't nest another.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_global_component',
	'name'       => 'global-component',
	'label'      => __( 'Global Component', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		array(
			'key'           => 'field_tempo_global_component_component',
			'name'          => 'component',
			'label'         => __( 'Global Component', 'tempo' ),
			'instructions'  => __( 'Shows this Global Component here. Edits made under Global Components update every page that uses it.', 'tempo' ),
			'type'          => 'post_object',
			'post_type'     => array( TEMPO_GLOBAL_COMPONENT_POST_TYPE ),
			'post_status'   => array( 'publish' ),
			'return_format' => 'id',
			'allow_null'    => 1,
			'multiple'      => 0,
			'ui'            => 1,
		),
	),
);
