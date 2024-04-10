<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */

$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
$defaultview = get_theme_mod('archive_view', 'list-view');
$reallydefault = $defaultview;
if (isset($_COOKIE['ArchView'])) {
	$defaultview = ($defaultview === 'list-view') ? 'grid-view' : 'list-view';
}
get_header();
the_breadcrumb(); 
	if ($menupos === 'menu-vertical') get_sidebar('menu');
	 ?>
	<main id="primary" class="site-main <?php if ($menupos === 'menu-vertical') echo 'has-sidebar-menu';?>" >
	<?php

		if ( have_posts() ) : ?>

			<header class="page-header">
				<?php
				the_archive_title( '<h1 class="page-title">', '</h1>' );
				the_archive_description( '<div class="archive-description">', '</div>' );
				?>
				<div class="archive-control">
					<button type="button" class="control-btn <?php if ($defaultview === 'list-view') echo 'btn-pressed' ; ?><?php if ($reallydefault === 'list-view') echo ' default-view' ; ?>" id="list-view-btn" aria-pressed="true"><img src="<?php echo get_template_directory_uri() . '/images/list-icon.svg'; ?>" alt="<?php esc_html_e('List view', 'bon'); ?>" ></button>
					<button type="button" class="control-btn <?php if ($defaultview === 'grid-view') echo 'btn-pressed' ; ?><?php if ($reallydefault === 'grid-view') echo ' default-view' ; ?>" id="grid-view-btn" aria-pressed="false"><img src="<?php echo get_template_directory_uri() . '/images/grid-icon.svg'; ?>" alt="<?php esc_html_e('Grid view', 'bon'); ?>" ></button>
				</div>
			</header><!-- .page-header -->
			<div id="post-list" class="<?php echo esc_attr($defaultview); ?>">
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

			endwhile; ?>
			</div>
			<?php
			the_posts_navigation();

		else :

			get_template_part( 'template-parts/content', 'none' );

		endif;
		?>

	</main><!-- #main -->

<?php
get_footer();
