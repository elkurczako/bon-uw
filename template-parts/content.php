<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-header <?php if (!has_post_thumbnail()) echo 'no-thumbnail'; ?>">

        <?php
        if ( is_singular() ) :
			the_title( '<div class="entry-title"><h1>', '</h1></div>' );
		else :
			the_title( '<div class="entry-title"><h2><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2></div>' );
		endif; ?>
        <div class="post-thumbnail">
			<?php the_post_thumbnail(); ?>
        </div><!-- .post-thumbnail -->
		<div class="thumb-meta">
			<?php
			if ( 'post' === get_post_type() ) :
					?>
					<div class="entry-meta">
						<div class="post-date-container header-meta">
							<?php bon_posted_on(); ?>
						</div>
						<div class="post-author-container header-meta">
							<?php //bon_posted_by(); ?>
						</div>
						<div class="post-info header-meta">
						<?php bon_entry_header_meta(); ?>
						</div>
					</div><!-- .entry-meta -->
				<?php endif; ?>
		</div>
	</div><!-- .entry-header -->
	<div class="entry-content">
		<div class="thumbnail-space"></div>
		<?php
		the_content(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
					__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'bon' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				wp_kses_post( get_the_title() )
			)
		);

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
            echo '</div><!-- .entry-content -->';

    echo '<div class="entry-footer">';
        the_post_navigation(
            array(
                'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous article', 'bon' ) . '</span> <span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next article', 'bon' ) . '</span> <span class="nav-title">%title</span>',
                'in_same_term' => true,
            )
        );
        echo '<div class="entry-footer-duperels">';
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bon' ),
				'after'  => '</div>',
			)
		);
		bon_entry_footer();
        echo '</div>';

	echo '</div><!-- .entry-footer -->';
echo '</article>';
