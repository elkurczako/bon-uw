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

	<footer id="colophon" class="site-footer">
		<div id="footer-widgets" class="widget-area">
			<?php dynamic_sidebar( 'footer-1' ); ?>
		</div><!-- #footer-widgets -->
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
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
