<?php
/**
 * Empty-results partial.
 *
 * @package Tempo
 */

?>
<div class="mx-auto max-w-3xl px-4 py-16 text-center">
	<h1 class="text-2xl font-bold"><?php esc_html_e( 'Nothing found', 'tempo' ); ?></h1>
	<p class="mt-4 text-muted-foreground"><?php esc_html_e( 'Try a different search.', 'tempo' ); ?></p>

	<div class="mt-6">
		<?php get_search_form(); ?>
	</div>
</div>
