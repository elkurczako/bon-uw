<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

get_header();
the_breadcrumb();
$content_width = (! is_active_sidebar('sidebar-1')) ? 'full-width' : '';
echo '<div id="primary" class="container site-main ">';
echo '<main id="content" tabindex="-1" class="archive-content ' . $content_width . '">';
    	if ( have_posts() ) :
			$archive_layout = get_archive_layout();
			echo archive_control();
            echo '<div id="post-list" class="' . esc_attr($archive_layout) .'">';

                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content-archive', get_post_type() );
                endwhile;
			echo '</div>';
          the_posts_pagination();
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
	echo '</main><!-- #main -->';
get_sidebar();
echo '</div>';
get_footer();
