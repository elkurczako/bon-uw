<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package bon
 */


$head_img = get_theme_mod( '404_image', '' );
if ( $head_img !== '' ) {
	$title_img = wp_get_attachment_image( $head_img, 'full', false, array( 'class' => 'thumbnail-404' ) );
} else {
	$title_img = '<img src="' . get_template_directory_uri() . '/images/sad-panda.png" alt="' . esc_html__( 'I\'m sorry', 'bon' ) . '">';
}
get_header();
$content_width = (! is_active_sidebar('sidebar-1')) ? 'full-width' : '';
?>
    <div id="primary" class="container site-main ">
        <main id="content" class="<?php echo $content_width; ?>" tabindex="-1">
            <?php
            ?>
            <section class="error-404 not-found">
                <header class="page-header">
                    <div class="page-title"><h1><span class="e404"><?php esc_html_e( 'Error 404!', 'bon' ); ?></span></h1>
                    </div>
                </header><!-- .page-header -->
                <div class="content-not-found">
                    <h2><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'bon' ); ?></h2>
                    <p class="content-404">
                        <?php echo $title_img;
                        echo '<span class="text-404">';
                        esc_html_e( 'It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'bon' );
                        echo '</span>';
                        ?>
                    </p>
                    <section class="smart-boxes full-width main-bgr">
                        <div class="main-bgr-overlay"></div>
                        <?php
                        $smart_box_section = get_theme_mod('home_smart_box', '');
                        if ($smart_box_section) {
                            echo do_shortcode( '[smart_boxes box_id=' . $smart_box_section . ' width=content]' );
                        } else {
                            echo '<h2>' . esc_html__('No Smart Boxes section set', 'bon') . '</h2>';
                            echo '<p>' . esc_html__('Create at least one Smart Boxes section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
                        }
                        ?>
                    </section>
                </div><!-- .page-content -->
            </section><!-- .error-404 -->
        </main><!-- #main -->
        <?php get_sidebar();?>
    </div>
<?php
get_footer();
