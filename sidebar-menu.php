<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package bon
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="left-sidebar" class="widget-area">
	<?php
	$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
	if ($menupos === 'menu-vertical') :
	?>
	<nav id="site-navigation" class="main-navigation <?php echo get_theme_mod('menu_layout', 'menu-horizontal'); ?>" aria-label="<?php esc_html_e( 'Primary Menu', 'bon' ); ?>">
		<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
			<span></span>
			<span></span>
			<span></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Primary Menu', 'bon' ); ?></span>
		</button>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'menu-glowne',
				'menu_id'        => 'primary-menu',
			)
		);
		?>
	</nav><!-- #site-navigation -->
	<?php endif; ?>
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside><!-- #secondary -->
