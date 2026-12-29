<?php
/**
 * Render for the Global Component component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop. Renders
 * the picked Global Component's own Page Components rows in place by
 * calling tempo_render_components() again with its post ID: a nested
 * loop (page rows, then that post's rows), with no wrapper element, so
 * its rows are direct siblings of the page's and .theme-spacing's
 * same-scope halving still applies across the boundary.
 *
 * Nothing picked, or the pick isn't a published Global Component:
 * nothing renders.
 */

$tempo_global_component_id = tempo_get_global_component_id( get_sub_field( 'component', false ) );

if ( ! $tempo_global_component_id ) {
	return;
}

tempo_render_components( TEMPO_COMPONENTS_FIELD_NAME, $tempo_global_component_id );
