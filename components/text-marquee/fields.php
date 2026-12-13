<?php
/**
 * ACF flexible-content layout for the Text Marquee component.
 *
 * A single full-width strip of short terms ("Kansas City based",
 * "Custom themes and plugins", ...) separated by dots, scrolling
 * continuously right to left. Terms are a repeater so an editor can
 * add as many as they like; the render file repeats them as needed to
 * fill the strip, so even two short terms loop without a gap.
 *
 * Tabs: Options (Style), Content (Terms).
 */
return array(
	'key'        => 'layout_tempo_text_marquee',
	'name'       => 'text-marquee',
	'label'      => __( 'Text Marquee', 'tempo' ),
	'display'    => 'block',
	'sub_fields' => array(
		tempo_tab_field( 'text_marquee', 'options', __( 'Options', 'tempo' ) ),
		tempo_style_field( 'text_marquee' ),
		tempo_tab_field( 'text_marquee', 'content', __( 'Content', 'tempo' ) ),
		array(
			'key'          => 'field_tempo_text_marquee_terms',
			'name'         => 'terms',
			'label'        => __( 'Terms', 'tempo' ),
			'instructions' => __( 'Short phrases that scroll across the strip, in order. They repeat automatically.', 'tempo' ),
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __( 'Add Term', 'tempo' ),
			'sub_fields'   => array(
				array(
					'key'   => 'field_tempo_text_marquee_term_text',
					'name'  => 'text',
					'label' => __( 'Text', 'tempo' ),
					'type'  => 'text',
				),
			),
		),
	),
);
