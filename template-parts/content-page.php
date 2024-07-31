<?php
/**
 * Template part for displaying page content in home page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */


echo '<article id="post-' . get_the_ID() . '" class="';
post_class();
echo '">';
	if (!is_front_page()) :
		$thumb = (!has_post_thumbnail()) ? 'no-thumbnail' : '';
	echo '<header class="page-header ' . $thumb . '">';
        echo '<div class="post-thumbnail">';
			the_post_thumbnail();
        echo '</div><!-- .post-thumbnail -->';
		the_title( '<div class="page-title  accent"><h1>', '</h1></div>' );
	echo '</header><!-- .entry-header -->';
	endif;
	page_children_list();
	echo '<div class="entry-content">';
		the_content();
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bon' ),
				'after'  => '</div>',
			)
		);
	echo '</div><!-- .entry-content -->';
	if ( get_edit_post_link() ) :
		echo '<footer class="entry-footer">';
			edit_post_link(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit <span class="screen-reader-text">%s</span>', 'bon' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					wp_kses_post( get_the_title() )
				),
				'<span class="edit-link">',
				'</span>'
			);
		echo '</footer><!-- .entry-footer -->';
	endif;
echo '</article><!-- #post-' . get_the_ID() . '-->';
