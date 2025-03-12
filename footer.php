<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package bon
 */

?>

	<footer id="colophon" class="site-footer full-width">
        <div class="footer-top-wrap"><div id="footer-top" class="container">
        <div class="footer-menu-wrap">
            <nav id="bottom-navigation-1" aria-label="<?php esc_html_e( 'bottom menu' , 'bon');?>-1">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'menu-dolne-1',
                        'menu_id'        => 'footer-menu-1',
                    )
                );
                ?>
            </nav><!-- #bottom-navigation -->
        </div>
        <div class="footer-menu-wrap">
            <nav id="bottom-navigation-2" aria-label="<?php esc_html_e( 'bottom menu' , 'bon');?>-2">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'menu-dolne-2',
                        'menu_id'        => 'footer-menu-2',
                    )
                );
                ?>
            </nav><!-- #bottom-navigation -->
        </div>
        <div id="footer-address-wrap">
            <?php dynamic_sidebar( 'footer-address' ); ?>
        </div>
        </div>
        </div>
		<div id="footer-bottom" class="widget-area container">
			<?php
            dynamic_sidebar( 'footer-1' );
            wp_nav_menu(
				array(
					'theme_location' => 'menu-dolne-3',
					'menu_id'        => 'footer-bottom-menu',
				)
			);
			dynamic_sidebar( 'footer-3' );
            ?>
		</div><!-- #footer-widgets -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
