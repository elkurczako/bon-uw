<?php
/**
 * The template for displaying front page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

$current_layout = get_theme_mod('home_layout', '["content","smart-boxes","promo","latest","smart-panel"]');
$layout = json_decode($current_layout);

get_header();
the_breadcrumb();
	 ?>
	<main id="content" class="site-main frontpage-content" tabindex="-1">
	<?php
	foreach ($layout as $section) {

		if ('content' === $section) {
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'front' );
			endwhile; // End of the loop.
		} else {
            get_template_part('template-parts/section', $section);
        }
	}
		?>
	</main><!-- #main -->
<?php
get_footer();
