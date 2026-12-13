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
 *
 * Split fields into tabs with tempo_tab_field(): Options (Style + other
 * component-wide settings), Content, Media, or whatever split fits.
 * See CLAUDE.md's "Field tabs" section.
 */
return array(
	'_draft'     => true,
	'key'        => 'layout_tempo___SLUG_UNDERSCORE__',
	'name'       => '__SLUG__',
	'label'      => __( '__LABEL__', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( '__SLUG_UNDERSCORE__', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( '__SLUG_UNDERSCORE__' ),
		tempo_tab_field( '__SLUG_UNDERSCORE__', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'   => 'field_tempo___SLUG_UNDERSCORE___headline',
			'name'  => 'headline',
			'label' => __( 'Headline', 'tempo' ),
			'type'  => 'text',
		),
	),
);
