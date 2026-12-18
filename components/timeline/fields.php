<?php
/**
 * ACF flexible-content layout for the Timeline component.
 *
 * A pinned white card with a dot timeline across the top: one dot per
 * repeater row. Scrolling fills the line and steps through the rows
 * (timeline.js). A download button (text + file) sits under the
 * slides and stays put on every slide.
 *
 * No Style field: the section is always dark with topo lines and the
 * card always light, per the design.
 *
 * Tabs: Content (intro + download button), Timeline (the rows).
 *
 * Set '_draft' => true below to hide this component from the client's
 * "Add Component" picker.
 */
return array(
	'_draft'     => false,
	'key'        => 'layout_tempo_timeline',
	'name'       => 'timeline',
	'label'      => __( 'Timeline', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'timeline', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_timeline_intro',
			'name'         => 'intro',
			'label'        => __( 'Intro', 'tempo' ),
			'type'         => 'wysiwyg',
			'instructions' => __( 'Centered above the card, on the dark background.', 'tempo' ),
			'media_upload' => 0,
			// The section is always dark; preview the editor that way
			// (assets/js/admin/fields.js).
			'wrapper'      => array( 'class' => 'tempo-scope-fixed-dark' ),
		),
		array(
			'key'           => 'field_tempo_timeline_button_text',
			'name'          => 'button_text',
			'label'         => __( 'Download Button Text', 'tempo' ),
			'type'          => 'text',
			'default_value' => __( 'Download full resume', 'tempo' ),
			'instructions'  => __( 'Sits under the timeline content and stays the same on every slide.', 'tempo' ),
		),
		array(
			'key'           => 'field_tempo_timeline_button_file',
			'name'          => 'button_file',
			'label'         => __( 'Download File', 'tempo' ),
			'type'          => 'file',
			'return_format' => 'array',
			'instructions'  => __( 'Clicking the button downloads this file. The button only shows when both text and file are set.', 'tempo' ),
		),
		tempo_tab_field( 'timeline', 'rows', __( 'Timeline', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_timeline_rows',
			'name'         => 'rows',
			'label'        => __( 'Timeline Entries', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Add Entry', 'tempo' ),
			'instructions' => __( 'Each entry adds a dot to the timeline, in order from left to right.', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'           => 'field_tempo_timeline_row_logo',
					'name'          => 'logo',
					'label'         => __( 'Logo', 'tempo' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
					'wrapper'       => array( 'width' => '50' ),
				),
				array(
					'key'     => 'field_tempo_timeline_row_dates',
					'name'    => 'dates',
					'label'   => __( 'Dates', 'tempo' ),
					'type'    => 'text',
					'wrapper' => array( 'width' => '50' ),
				),
				array(
					'key'   => 'field_tempo_timeline_row_title',
					'name'  => 'title',
					'label' => __( 'Title', 'tempo' ),
					'type'  => 'text',
				),
				array(
					'key'          => 'field_tempo_timeline_row_content',
					'name'         => 'content',
					'label'        => __( 'Content', 'tempo' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
					// The card is always light; preview the editor that way
					// (assets/js/admin/fields.js).
					'wrapper'      => array( 'class' => 'tempo-scope-fixed-light' ),
				),
			),
		),
	),
);
