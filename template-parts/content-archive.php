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
	<div class="entry-header">
		<?php
			the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
		?>
		<div class="thumb-meta">
			<div class="archive-entry-image">
				<?php bon_post_thumbnail(); ?>
			</div>
		</div>
			<?php if ( 'post' === get_post_type() ) :	?>			
				<div class="entry-meta archive-meta">
					<div class="post-date-container header-meta">
						<?php bon_posted_on(); ?>
					</div>
					<div class="post-info header-meta">
					<?php bon_entry_footer(); ?>
					</div>
				</div><!-- .entry-meta -->
			<?php endif; ?>

	</div><!-- .entry-header -->
	<div class="in-archive entry-content">
		<?php
        the_excerpt(
			sprintf(
				wp_kses(
					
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
