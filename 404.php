<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package bon
 */


$head_img = get_theme_mod('404_image', '');
if ($head_img !== '') {
	$title_img = wp_get_attachment_image( $head_img, 'full', false, array( 'class)' => '404-thumbnail' ) );
} else {
	$title_img = '<img src="' . get_template_directory_uri() . '/images/sad-panda.png" alt="' . esc_html__( 'I\'m sorry', 'bon' ) . '">' ;
}
get_header();
	 ?>
	<main id="content" class="container site-main " >
	<?php
?>
		<section class="error-404 not-found">
			<header class="page-header" >
				<?php	echo '<div class="post-thumbnail">' . $title_img . '</div>'; ?>
                <div class="page-title"><h1><span class="e404"><?php esc_html_e( 'Error 404!', 'bon' ); ?></span></h1></div>
			</header><!-- .page-header -->
			<div class="page-content">
                <h2><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'bon' ); ?></h2>
				<p>
                    <?php esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'bon' ); ?>
                </p>
				<?php
				get_search_form();
				get_template_part('template-parts/section', 'smart-boxes');
				?>

			</div><!-- .page-content -->
		</section><!-- .error-404 -->
	</main><!-- #main -->

<?php
get_footer();
