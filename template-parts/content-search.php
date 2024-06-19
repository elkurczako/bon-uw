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
    <div class="archive-entry <?php if (!has_post_thumbnail()) echo 'no-thumbnail'; ?>">
        <div class="archive-post-thumbnail">
            <div class="post-thumbnail-overlay"><span class="thumbnail-overlay-text">
                     <?php if ( !is_page() && !is_front_page() && 0 < count(get_the_category())) echo get_the_category()[0]->name ; ?>
                 </span></div>
			<?php if (!has_post_thumbnail()) {
				$default_thumbnail_id = get_theme_mod('default_thumbnail', 0);
				echo wp_get_attachment_image( $default_thumbnail_id, 'large' );
			} ?>
			<?php the_post_thumbnail(); ?>
        </div><!-- .post-thumbnail -->
        <div class="archive-entry-content">
			<?php
			the_title( '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark"><h2 class="archive-entry-title">', '</h2></a>' );
			echo  bon_trim_words(get_the_excerpt(), 15); ?>
        </div><!-- .archive-entry-content -->
    </div><!-- .archive-entry -->
</article><!-- #post-<?php the_ID(); ?> -->

