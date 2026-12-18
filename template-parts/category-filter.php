<?php
/**
 * "Filter by post category" pills for the blog archive (Figma node
 * 2206:1767). Each pill links to a category archive; "All posts" links
 * to the Posts page. The pill for the current view is outlined and
 * marked aria-current.
 *
 * Hidden when there are fewer than two categories with posts (nothing
 * to filter between). WordPress's default "Uncategorized" is left out:
 * it's a catch-all, not a topic.
 *
 * @package Tempo
 */

$tempo_categories = array_values(
	array_filter(
		get_categories( array( 'hide_empty' => true ) ),
		static fn( WP_Term $term ) => 'uncategorized' !== $term->slug
	)
);

if ( count( $tempo_categories ) < 2 ) {
	return;
}

$tempo_posts_page = (int) get_option( 'page_for_posts' );

$tempo_pills = array(
	array(
		'label'   => __( 'All posts', 'tempo' ),
		'url'     => $tempo_posts_page ? get_permalink( $tempo_posts_page ) : home_url( '/' ),
		'current' => is_home(),
	),
);

foreach ( $tempo_categories as $tempo_category ) {
	$tempo_pills[] = array(
		'label'   => $tempo_category->name,
		'url'     => get_category_link( $tempo_category ),
		'current' => is_category( $tempo_category->term_id ),
	);
}

$tempo_pill_class = 'inline-flex items-center rounded-sm border border-pill-fill bg-pill-fill px-2.5 py-1.5 font-heading text-paragraph-sm text-pill-foreground-fill no-underline transition-colors duration-300 hover:bg-pill-foreground-fill hover:text-pill-fill aria-[current=page]:bg-pill-foreground-fill aria-[current=page]:text-pill-fill focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pill-fill';
?>
<nav class="tempo-category-filter mb-8" aria-labelledby="tempo-category-filter-label">
	<p id="tempo-category-filter-label" class="mb-4 text-heading-1 font-heading text-heading-fill">
		<?php esc_html_e( 'Filter by post category:', 'tempo' ); ?>
	</p>
	<ul role="list" class="m-0 flex flex-wrap gap-3 p-0">
		<?php foreach ( $tempo_pills as $tempo_pill ) : ?>
			<li>
				<a
					class="<?php echo esc_attr( $tempo_pill_class ); ?>"
					href="<?php echo esc_url( $tempo_pill['url'] ); ?>"
					<?php echo $tempo_pill['current'] ? 'aria-current="page"' : ''; ?>
				><?php echo esc_html( $tempo_pill['label'] ); ?></a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
