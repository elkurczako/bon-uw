<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

$layout = bon_section_layout('home_content_layout');
	echo '<section class="home-content-wrap full-width ' . $layout['section_width'] . '">';
        echo '<div class="home-content ' . $layout['content_width'] . '">';
            the_content();
            /* post edit link */
            if ( get_edit_post_link() ) {
	            edit_post_link(
		            sprintf(
			            wp_kses(
			            /* translators: %s: Name of current post. Only visible to screen readers */
				            __( 'Edit content <span class="screen-reader-text">%s</span>', 'bon' ),
				            array(
					            'span' => array(
						            'class' => array(),
					            ),
				            )
			            ),
			            wp_kses_post( get_the_title() )
		            ),
	            );
            }
        echo '</div><!-- .entry-content -->';
	echo '</section><!-- .entry-content -->';


