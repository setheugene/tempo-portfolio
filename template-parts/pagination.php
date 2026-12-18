<?php
/**
 * Pagination bar (Figma node 2208:1500): round prev/next arrows either
 * side of the page numbers, "1 2 3 … 8 9 10".
 *
 *   get_template_part( 'template-parts/pagination' );
 *
 * Defaults to the main query. For a custom WP_Query (e.g. a future Post
 * Grid component) pass its numbers:
 *
 *   get_template_part( 'template-parts/pagination', null, array(
 *       'total'   => $query->max_num_pages,
 *       'current' => max( 1, get_query_var( 'paged' ) ),
 *   ) );
 *
 * Page URLs come from get_pagenum_link(), the same source WordPress's
 * own paginate_links() builds on, so pretty and plain permalinks and
 * any existing query string both work. Renders nothing for a single
 * page. Colors are scoped -fill roles, so it follows whichever
 * .theme-* section it sits in.
 *
 * Args:
 *   total    Total pages. Default: the main query's max_num_pages.
 *   current  Current page. Default: the `paged` query var.
 *   label    Accessible name for the <nav>. Default "Posts pagination".
 *   class    Extra classes for the <nav> (e.g. spacing).
 *
 * @package Tempo
 */

global $wp_query;

$tempo_pagination_args = wp_parse_args(
	$args ?? array(),
	array(
		'total'   => (int) $wp_query->max_num_pages,
		'current' => (int) get_query_var( 'paged' ),
		'label'   => __( 'Posts pagination', 'tempo' ),
		'class'   => '',
	)
);

$tempo_total   = (int) $tempo_pagination_args['total'];
$tempo_current = min( max( 1, (int) $tempo_pagination_args['current'] ), max( 1, $tempo_total ) );

if ( $tempo_total < 2 ) {
	return;
}

$tempo_arrow_class  = 'grid size-10 shrink-0 place-items-center rounded-full bg-social-button-fill text-social-button-foreground-fill no-underline transition-colors duration-300 not-aria-disabled:hover:bg-social-button-hover-fill not-aria-disabled:hover:text-social-button-foreground-hover-fill aria-disabled:opacity-40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-foreground-fill';
$tempo_number_class = 'inline-grid min-w-6 place-items-center py-1 text-paragraph-lg text-foreground-fill';

$tempo_arrows = array(
	'prev' => array(
		'page'  => $tempo_current - 1,
		'label' => __( 'Previous page', 'tempo' ),
		'path'  => 'M16 26L11 20L16 14M11 20H29',
	),
	'next' => array(
		'page'  => $tempo_current + 1,
		'label' => __( 'Next page', 'tempo' ),
		'path'  => 'M24 26L29 20L24 14M29 20H11',
	),
);

/**
 * One arrow button: a link, or a disabled placeholder at either end so
 * the bar doesn't shift between pages.
 *
 * @param array  $arrow Entry from $tempo_arrows.
 * @param int    $total Total pages.
 * @param string $classes Classes.
 */
$tempo_render_arrow = static function ( array $arrow, int $total, string $classes ): void {
	$enabled = $arrow['page'] >= 1 && $arrow['page'] <= $total;
	$icon    = '<svg class="size-10" viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="' . esc_attr( $arrow['path'] ) . '"/></svg>';

	if ( $enabled ) {
		printf(
			'<a class="%1$s" href="%2$s"><span class="sr-only">%3$s</span>%4$s</a>',
			esc_attr( $classes ),
			esc_url( get_pagenum_link( $arrow['page'], false ) ),
			esc_html( $arrow['label'] ),
			$icon // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG, its only dynamic part escaped above.
		);
		return;
	}

	printf(
		'<span class="%1$s" aria-disabled="true"><span class="sr-only">%2$s</span>%3$s</span>',
		esc_attr( $classes ),
		esc_html( $arrow['label'] ),
		$icon // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG, its only dynamic part escaped above.
	);
};
?>
<nav
	class="tempo-pagination flex items-center justify-center gap-3 <?php echo esc_attr( $tempo_pagination_args['class'] ); ?>"
	aria-label="<?php echo esc_attr( $tempo_pagination_args['label'] ); ?>"
>
	<?php $tempo_render_arrow( $tempo_arrows['prev'], $tempo_total, $tempo_arrow_class ); ?>

	<ul role="list" class="m-0 flex flex-wrap items-center justify-center gap-1.5 p-0">
		<?php foreach ( tempo_get_pagination_pages( $tempo_current, $tempo_total ) as $tempo_page ) : ?>
			<li>
				<?php if ( null === $tempo_page ) : ?>
					<span class="<?php echo esc_attr( $tempo_number_class ); ?>" aria-hidden="true">&hellip;</span>
				<?php elseif ( $tempo_page === $tempo_current ) : ?>
					<span class="<?php echo esc_attr( $tempo_number_class ); ?> font-semibold underline underline-offset-4" aria-current="page">
						<span class="sr-only"><?php esc_html_e( 'Page', 'tempo' ); ?></span>
						<?php echo esc_html( number_format_i18n( $tempo_page ) ); ?>
					</span>
				<?php else : ?>
					<a class="<?php echo esc_attr( $tempo_number_class ); ?> no-underline hover:text-foreground-fill hover:underline hover:underline-offset-4" href="<?php echo esc_url( get_pagenum_link( $tempo_page, false ) ); ?>">
						<span class="sr-only"><?php esc_html_e( 'Page', 'tempo' ); ?></span>
						<?php echo esc_html( number_format_i18n( $tempo_page ) ); ?>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php $tempo_render_arrow( $tempo_arrows['next'], $tempo_total, $tempo_arrow_class ); ?>
</nav>
