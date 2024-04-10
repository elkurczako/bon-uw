<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
get_header();
the_breadcrumb(); 
	if ($menupos === 'menu-vertical') get_sidebar('menu');
	 ?>
	<main id="primary" class="site-main <?php if ($menupos === 'menu-vertical') echo 'has-sidebar-menu';?>" >
	<?php

		if ( have_posts() ) : ?>

			<header class="page-header">
				<?php
				echo  '<h1 class="page-title">' . __('All posts', 'bon') . '</h1>' ;
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
			</header><!-- .page-header -->

			<?php
			/* Start the Loop */
			while ( have_posts() ) :
				the_post();

				/*
				 * Include the Post-Type-specific template for the content.
				 * If you want to override this in a child theme, then include a file
				 * called content-___.php (where ___ is the Post Type name) and that will be used instead.
				 */
				get_template_part( 'template-parts/content-archive', get_post_type() );

			endwhile;

			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();
