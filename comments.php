<?php
/**
 * Comment list + comment form.
 *
 * @package Tempo
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="text-2xl font-bold">
			<?php
			printf(
				/* translators: %s: number of comments */
				esc_html( _nx( '%s comment', '%s comments', get_comments_number(), 'comments title', 'tempo' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="mt-6 space-y-6">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>

		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() ) : ?>
		<p class="mt-6 text-muted-foreground"><?php esc_html_e( 'Comments are closed.', 'tempo' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
