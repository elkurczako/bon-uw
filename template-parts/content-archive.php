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
	<div class="archive-entry <?php if (!has_post_thumbnail()) echo 'no-thumbnail'; ?>">
        <div class="archive-post-thumbnail">
             <div class="post-thumbnail-overlay"><span class="thumbnail-overlay-text">
                     <?php
                     if ( 'post' === get_post_type() ) echo get_the_category()[0]->name ;
                     if ( 'page' === get_post_type() ) echo esc_html__( 'Read more', 'bon' ) . '<span class="sr-only">' . esc_html__( ' – about – ', 'bon') . get_the_title() . '</span>';
                     ?>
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
        echo  bon_trim_words(get_the_excerpt(), 12); ?>
        </div><!-- .archive-entry-content -->
    </div><!-- .archive-entry -->
</article><!-- #post-<?php the_ID();?> -->
