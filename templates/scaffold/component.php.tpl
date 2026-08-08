<?php
/**
 * Render for the __LABEL__ component.
 *
 * Runs inside tempo_render_components()'s flexible-content loop, so
 * get_sub_field()/the_sub_field() are available directly. Always
 * escape output (esc_html/esc_url/esc_attr).
 */

$headline = get_sub_field( 'headline' );
?>
<section class="tempo-__SLUG__ mx-auto max-w-3xl px-4 py-16" data-component="__SLUG__">
	<?php if ( $headline ) : ?>
		<h2 class="text-3xl font-bold"><?php echo esc_html( $headline ); ?></h2>
	<?php endif; ?>
</section>
