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
        <div id="footer-top">
        <div class="footer-menu-wrap container">
            <nav id="bottom-navigation" aria-label="menu dolne">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'menu-dolne',
                        'menu_id'        => 'footer-menu',
                    )
                );
                ?>
            </nav><!-- #bottom-navigation -->
            <div id="footer-address-wrap">
	            <?php dynamic_sidebar( 'footer-address' ); ?>
            </div>
        </div>
        </div>
		<div id="footer-bottom" class="widget-area container">
			<?php dynamic_sidebar( 'footer-1' ); ?>
			<?php dynamic_sidebar( 'footer-2' ); ?>
			<?php dynamic_sidebar( 'footer-3' ); ?>
		</div><!-- #footer-widgets -->
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
