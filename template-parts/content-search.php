<?php
/**
 * Template part for displaying results in search pages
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
		<?php if ( 'post' === get_post_type() ) {	?>			
			<div class="entry-meta archive-meta">
				<div class="post-date-container header-meta">
					<?php bon_posted_on(); ?>
				</div>
				<div class="post-info header-meta">
				<?php bon_entry_footer(); ?>
				</div>
			</div><!-- .entry-meta -->
		<?php } else  {	?>			
			<div class="entry-meta archive-meta">
				<div class="post-date-container header-meta">
					<?php echo get_post_type_object( get_post_type() )->labels->singular_name; ?>
				</div>
			</div><!-- .entry-meta -->
		<?php } ?>
	</div><!-- .entry-header -->

	<div class="entry-summary">

	</div><!-- .entry-summary -->

	<footer class="entry-footer">
		<?php //bon_entry_footer(); ?>
	</footer><!-- .entry-footer -->
</article><!-- #post-<?php the_ID(); ?> -->
