<?php
/**
 * Template part for displaying page content in home page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */


echo '<article id="post-' . get_the_ID() . '" ';
post_class();
echo '>';
	if (!is_front_page()) :
		$thumb = (!has_post_thumbnail()) ? 'no-thumbnail' : '';
	echo '<header class="page-header ' . $thumb . '">';
		the_title( '<div class="page-title"><h1>', '</h1></div>' );
        echo '<div class="post-thumbnail">';
			the_post_thumbnail();
        echo '</div><!-- .post-thumbnail -->';
		bon_posted_on();
		echo '</header><!-- .entry-header -->';
	endif;

	echo '<div class="page-content">';
		the_content();
		page_children_list();
		// Project logotypes / info
		$project    = false;
		$project_id = get_post_meta( get_the_ID(), 'project', true );
		if ( $project_id > 0 ) {
			$project = get_post( $project_id );
		}
		if ( $project && 'dodatek' === $project->post_type ) {
			echo '<div class="project-contents">';
			echo $project->post_content;;
			echo '</div>';
		} // end Project logotypes / info
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bon' ),
				'after'  => '</div>',
			)
		);
	echo '</div><!-- .page-content -->';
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
