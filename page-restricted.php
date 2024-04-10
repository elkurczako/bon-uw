<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

ge$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
get_header();
the_breadcrumb(); 
	if ($menupos === 'menu-vertical') get_sidebar('menu');
	 ?>
	<main id="primary" class="site-main <?php if ($menupos === 'menu-vertical') echo 'has-sidebar-menu';?>" >
	<?php

		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content-restricted', 'page' );

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

	</main><!-- #main -->

<?php
get_footer();
