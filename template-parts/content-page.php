<?php
/**
 * Shared page-builder partial: render the Components flexible-content
 * field if the page has rows, otherwise fall back to the_content()
 * (e.g. for pages that predate the components field, or ACF being
 * inactive).
 *
 * @package Tempo
 */

if ( function_exists( 'have_rows' ) && have_rows( TEMPO_COMPONENTS_FIELD_NAME ) ) :
	tempo_render_components();
else :
	?>
	<div class="mx-auto max-w-3xl px-4 py-16">
		<?php the_content(); ?>
	</div>
	<?php
endif;
