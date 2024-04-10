<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

?>


	<div class="entry-content">
		<?php
		the_content();
		?>
		<div id="post-list" class="sticky-archive grid-view">
			<?php
			$args = array(
				'posts_per_page' => 6,
				'post__in' => get_option( 'sticky_posts' ),
				'ignore_sticky_posts' => 1
				);
			$sticky_query = new WP_Query( $args );
			if ($sticky_query->have_posts()) {
				while ($sticky_query->have_posts()) {
					$sticky_query->the_post();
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
								wp_kses( __( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'bon' ),
									array(
										'span' => array(
											'class' => array(),
										),
									)
								),
								wp_kses_post( get_the_title() )
							)
						); ?>
					</div><!-- .entry-content -->
					</article>
					<?php
				}
			}
			?>
		</div> <!-- .sticky-archive -->
			
	</div><!-- .entry-content -->

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="entry-footer">
			<?php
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
			?>
		</footer><!-- .entry-footer -->
	<?php endif; ?>

