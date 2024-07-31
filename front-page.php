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
$narrow = ( get_theme_mod('home_smart_panel_layout') ||
            get_theme_mod('home_smart_box_layout') ||
            get_theme_mod('home_news_layout') ||
            get_theme_mod('home_promo_layout') ||
            get_theme_mod('home_promo_layout') ||
            get_theme_mod('home_content_layout')
);
$has_narrow_section = ( $narrow ) ? "has-narrow-section" : '';
get_header();
the_breadcrumb();
	 ?>
	<main id="content" class="site-main frontpage-content <?php echo $has_narrow_section; ?>" tabindex="-1">
        <h1 class="sr-only home-title"><?php the_title();?></h1>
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
