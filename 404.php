<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package bon
 */

$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
$head_img = get_theme_mod('404_image', '');
get_header();
the_breadcrumb(); 
	if ($menupos === 'menu-vertical') get_sidebar('menu');
	 ?>
	<main id="primary" class="site-main <?php if ($menupos === 'menu-vertical') echo 'has-sidebar-menu';?>" >
	<?php
?>
		<section class="error-404 not-found">
			<header class="page-header" style="max-height:unset;">
				<h1 class="page-title"><span class="e404"><?php esc_html_e( 'Error 404!', 'bon' ); ?></span><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'bon' ); ?></h1>
				<?php
				if ($head_img !== '') {
					$title_img = wp_get_attachment_image($head_img, 'full', false, array('class)' => '404-thumbnail'));
					echo '<div class="post-thumbnail">' . $title_img . '</div>';
				}
				?>
			</header><!-- .page-header -->
			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'bon' ); ?></p>
				<?php
				get_search_form();
				?>
			</div><!-- .page-content -->
		</section><!-- .error-404 -->
	</main><!-- #main -->

<?php
get_footer();
