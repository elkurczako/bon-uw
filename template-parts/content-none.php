<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

?>

<header class="archive-header no-thumbnail">
    <h1 class="page-title">
		<?php
		/* translators: %s: search query. */
		printf( esc_html__( 'Search Results for: &quot;%s&quot;', 'bon' ), '<span>' . get_search_query() . '</span>' );
		?>
		<?php /* Search Count */
		$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
		$search_results = new WP_Query(array(
			's' => $s,
			'posts_per_page' => -1,
			'paged' => $paged,
		));
		$count = $search_results->post_count;
		$per_page = get_option('posts_per_page');
		$total_pages = ceil( $count / $per_page);
		printf(esc_html(_n(' &mdash; %s result found', ' &mdash; %s results found', $count, 'bon')), $count);
		printf(esc_html__(' &mdash; page %1$d of %2$d', 'bon'), $paged, $total_pages);
		wp_reset_query();
		?>
    </h1>
</header><!-- .page-header -->

	<div class="page-content">
		<?php
		if ( is_search() ) :
			echo '<p>' . esc_html__( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'bon' ) . '</p>';
			echo do_shortcode('[latest_posts cols="3" title="' . esc_html__( 'Also you may be interested in:', 'bon' ) . '" count="3"]');
		else :
            echo '<p>' . esc_html__( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'bon' ) . '</p>';
		endif;
		?>
	</div><!-- .page-content -->
