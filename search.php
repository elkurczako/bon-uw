<?php
/**
 * The template for displaying search results pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package bon
 */

get_header();
the_breadcrumb();
$content_width = (! is_active_sidebar('sidebar-1')) ? 'full-width' : '';
echo '<div id="primary" class="container site-main ">';
echo '<main id="content" tabindex="-1" class="' . $content_width . '">';
		if ( have_posts() ) : ?>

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
			<?php
			$archive_layout = get_archive_layout();
			echo archive_control(); ?>
            <div id="post-list" class="<?php echo esc_attr($archive_layout); ?>">
				<?php
				/* Start the Loop */
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile; ?>
            </div>
			<?php

			the_posts_pagination();
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
echo '</main><!-- #main -->';
get_sidebar();
echo '</div>';
get_footer();
