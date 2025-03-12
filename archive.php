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
					if ( is_sticky() ) {
						get_template_part( 'template-parts/content-archive', get_post_type() );
					}
                endwhile;
				while ( have_posts() ) :
                    the_post();
					if ( !is_sticky() ) {
						get_template_part( 'template-parts/content-archive', get_post_type() );
					}
                endwhile;


			echo '</div>';
	    elseif ( '' !== get_the_archive_description() ) :
		    echo '<div class="archive-control empty-archive">';
		    echo '<h1 class="page-title">' . single_cat_title( '', false ) . '</h1>';
			echo '</div>';
		    echo '<div class="archive-description">'.get_the_archive_description(). '</div>';
		else:
			get_template_part( 'template-parts/content', 'none' );
		endif;
		    //project logos / info even when there's no posts
	    $project    = false;
	    $project_id = get_term_meta( get_queried_object_id(), 'project', true );
	    if ( $project_id > 0 ) {
		    $project = get_post( $project_id );
	    }
	    if ( $project ) {
		    $content_p = $project->post_content;
		    echo '<div class="project-contents">';
		    echo $content_p;
		    echo '</div>';
	    } // end project logos / info
		if ( have_posts() ) :
            the_posts_pagination();
		endif;
	echo '</main><!-- #main -->';
get_sidebar();
echo '</div>';
get_footer();
