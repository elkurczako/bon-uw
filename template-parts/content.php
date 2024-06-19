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
	<header class="entry-header <?php if (!has_post_thumbnail()) echo 'no-thumbnail'; ?>">
        <div class="post-thumbnail">
			<?php the_post_thumbnail(); ?>
        </div><!-- .post-thumbnail -->
        <?php
		if ( is_singular() ) :
			the_title( '<div class="entry-title  accent"><h1>', '</h1></div>' );
		else :
			the_title( '<div class="entry-title accent"><h2><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2></div>' );
		endif; ?>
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
	</header><!-- .entry-header -->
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
		bon_entry_footer();
		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'bon' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->

	<footer class="entry-footer">
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->
