<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

get_header();
the_breadcrumb();
$content_width = (! is_active_sidebar('sidebar-1')) ? 'full-width' : '';
echo '<div id="primary" class="container site-main ">';
echo '<main id="content" tabindex="-1" class="' . $content_width . '">';
    	if ( have_posts() ) : ?>
			<header class="archive-header no-thumbnail">
				<?php
				echo '<div class="page-title accent"><h1>' . single_cat_title('', false) . '</h1></div>';
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
			</header><!-- .page-header -->
			<?php
			$archive_layout = get_archive_layout();
			archive_control(); ?>
            <div id="post-list" class="<?php echo esc_attr($archive_layout); ?>">
                <?php
                /* Start the Loop */
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content-archive', get_post_type() );
                endwhile; ?>
			</div>
			<?php

          the_posts_pagination();
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
	echo '</main><!-- #main -->';
get_sidebar();
echo '</div>';
get_footer();
