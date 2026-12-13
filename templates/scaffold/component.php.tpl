<?php
/**
 * Render for the __LABEL__ component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 */

$headline = get_sub_field( 'headline' );

// Nothing meaningful filled in: render nothing (CLAUDE.md "Optional
// fields, defensive rendering"). Style doesn't count as content.
if ( ! $headline ) {
	return;
}

$style = get_sub_field( 'style' ) ? get_sub_field( 'style' ) : 'light';
?>
<section class="tempo-__SLUG__ theme-<?php echo esc_attr( $style ); ?> theme-spacing bg-background-fill text-foreground-fill" data-component="__SLUG__">
	<div class="tempo-container">
		<h2 class="fade-in text-heading-3 text-heading-fill"><?php echo esc_html( $headline ); ?></h2>
	</div>
</section>
