<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package bon
 */

get_header();
the_breadcrumb();
$content_width = (! is_active_sidebar('sidebar-1')) ? 'full-width' : '';
echo '<div id="primary" class="container site-main ">';
?>
    <main id="content" tabindex="-1" class="<?php echo $content_width; ?>">
	<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'bon' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'bon' ) . '</span> <span class="nav-title">%title</span>',
                    'in_same_term' => true,
				)
			);

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->
<?php
get_sidebar();
echo '</div>';
get_footer();
