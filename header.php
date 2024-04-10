<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package bon
 */

$menupos = get_theme_mod('menu_layout', 'menu-horizontal');
$header_height = ($menupos === 'menu-horizontal') ? '7em' : '6em';
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'bon' ); ?></a>
	<a class="skip-link screen-reader-text" href="#site-navigation"><?php esc_html_e( 'Skip to main menu', 'bon' ); ?></a>

	<header id="masthead" class="site-header">
			
		<div id="header-main" style="min-height:<?php echo $header_height; ?>">
			<div class="site-branding">
				<div id="btranding-title">
				<?php
				if ( is_front_page() && is_home() ) :
					?>
					<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' );?><span class="screen-reader-text"><?php esc_html_e( ' Home page', 'bon' ); ?></span></a></h1>
					<?php
				else :
					?>
					<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' );?><span class="screen-reader-text"><?php esc_html_e( ' Home page', 'bon' ); ?></span></a></p>
					<?php
				endif;
				$bon_description = get_bloginfo( 'description', 'display' );
				if ( $bon_description || is_customize_preview() ) :
					?>
					<p class="site-description"><?php echo $bon_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
				</div>
				<div id="logo-top">
					<?php the_custom_logo(); ?>
					
				</div>
			</div><!-- .site-branding -->
			<!-- guziczki dostępności -->
				<div id="wcag-buttons">
				<?php if (is_user_logged_in()) { 
					echo '<div id="main-search">';
					get_search_form();
					echo '</div>';
				}
				$contrast = (isset($_COOKIE['ndContrast'])) ? 'true' : 'false' ;
				$textzoom = (isset($_COOKIE['ndZoom'])) ? htmlspecialchars($_COOKIE['ndZoom']) : '0' ;
				?>
					<span id="zoom-ratio" class="screen-reader-text" aria-live="polite" role="status" aria-atomic="true"></span>
					<button aria-pressed="<?php echo esc_html($contrast); ?>" id="nightmode" class="wcag-btn" onclick="ndAccessibility(1)" ><span class="screen-reader-text reveal"><?php _e('Dark mode', 'bon'); ?></span>
						<svg version="1.1" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path id="waicontrast" d="m256 3.699a252.3 252.3 0 0 1 218.5 126.2 252.3 252.3 0 0 1 0 252.3 252.3 252.3 0 0 1-218.5 126.2 252.3 252.3 0 0 1-218.5-126.2 252.3 252.3 0 0 1-33.73-132.1 252.3 252.3 0 0 1 33.73-120.2 252.3 252.3 0 0 1 218.5-126.2zm0.5644 28.1a224.2 224.2 0 0 0-0.5644 0v22.36a201.8 201.8 0 0 0-2e-3 0v403.7a201.8 201.8 0 0 0 2e-3 0v22.27a224.2 224.2 0 0 0 194.1-112.1 224.2 224.2 0 0 0 0-224.2 224.2 224.2 0 0 0-193.6-112.1z" fill="#f2f2f2"/>
						</svg>
					</button> 
					<button  id="font-increase" class="wcag-btn" data-current-zoom="<?php echo $textzoom; ?>"><span class="screen-reader-text reveal"><?php esc_html_e('Increase font size', 'bon'); ?></span>
						<svg version="1.1" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path d="m427.8 21.93c-0.9112 0.00454-1.26 0.5442-1.609 0.9551l-77.06 102.9s-0.1587 0.615 0.3008 1.229c0.542 0.7236 1.574 0.6133 1.574 0.6133l60.89-26.1v118.4c0 1.029 1.073 1.857 2.408 1.857h27.03c1.335 0 2.41-0.8285 2.41-1.857v-117.6l60 25.35s1.333 0.104 2.023-0.8184c0.7528-1.005-0.1348-2.197-0.1348-2.197l-76.12-101.6c-0.4339-0.4956-0.969-1.018-1.703-1.014zm-257.4 16.41-164.4 451.7h60.98l44.29-125.9h195.4l44.29 125.9h64.01l-164.4-451.7h-80.09zm38.53 52.48 79.18 221.8h-158.7l79.48-221.8zm217.9 4.273 1.035 0.4375h-2.057l1.021-0.4375z" style="fill:#f2f2f2;font-variant-caps:normal;font-variant-east-asian:normal;font-variant-ligatures:normal;font-variant-numeric:normal;stroke-width:7.281"/>
						</svg>
					</button>
					<button  id="font-reset" class="wcag-btn" ><span class="screen-reader-text reveal"><?php esc_html_e('Default font size', 'bon'); ?></span>
						<svg version="1.1" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path d="m408.1 47.38c-1.335 0-2.408 0.8285-2.408 1.857v118.4l-60.89-26.1s-1.03-0.1103-1.572 0.6133c-0.4595 0.6135-0.3008 1.229-0.3008 1.229l77.06 102.9c0.3493 0.4109 0.6982 0.9506 1.609 0.9551 0.7341 4e-3 1.269-0.518 1.703-1.014l76.12-101.6s0.8895-1.192 0.1367-2.197c-0.6909-0.9224-2.023-0.8184-2.023-0.8184l-60 25.35v-117.6c0-1.029-1.075-1.857-2.41-1.857h-27.03zm-269.9 24.63-126.4 347.3h46.89l34.06-96.81h150.2l34.06 96.81h49.22l-126.4-347.3h-61.59zm29.63 40.36 60.88 170.5h-122l61.12-170.5zm251.8 61.21h2.057l-1.035 0.4375-1.021-0.4375zm2.43 91.25c-0.9112 0.00454-1.262 0.5442-1.611 0.9551l-77.06 102.9s-0.1587 0.615 0.3008 1.229c0.542 0.7236 1.574 0.6133 1.574 0.6133l60.89-26.1v118.4c0 1.029 1.073 1.857 2.408 1.857h27.03c1.335 0 2.412-0.8285 2.412-1.857v-117.6l60 25.35s1.334 0.104 2.025-0.8184c0.7528-1.005-0.1367-2.197-0.1367-2.197l-76.12-101.6c-0.4339-0.4956-0.9671-1.018-1.701-1.014zm-0.9824 73.16 1.035 0.4375h-2.057l1.021-0.4375z" style="fill:#f2f2f2;font-variant-caps:normal;font-variant-east-asian:normal;font-variant-ligatures:normal;font-variant-numeric:normal;stroke-width:5.599"/>
						</svg>
					</button>
					<button  id="font-decrease" class="wcag-btn" ><span class="screen-reader-text reveal"><?php esc_html_e('decrease font size', 'bon'); ?></span>
						<svg version="1.1" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
							<path d="m357.5 116.5c-1.335 0-2.408 0.8285-2.408 1.857v118.4l-60.89-26.1s-1.03-0.1103-1.572 0.6133c-0.4595 0.6135-0.3008 1.229-0.3008 1.229l77.06 102.9c0.3493 0.4109 0.6982 0.9505 1.609 0.9551 0.7341 4e-3 1.269-0.518 1.703-1.014l76.12-101.6s0.8895-1.192 0.1367-2.197c-0.6909-0.9224-2.023-0.8184-2.023-0.8184l-60 25.35v-117.6c0-1.029-1.075-1.857-2.41-1.857h-27.03zm-197.6 12.35-97.05 266.6h35.99l26.14-74.31h115.3l26.14 74.31h37.78l-97.05-266.6h-47.27zm22.74 30.98 46.74 130.9h-93.65l46.91-130.9zm186.4 82.87h2.057l-1.035 0.4375-1.021-0.4375z" style="fill:#f2f2f2;stroke-width:.3097"/>
						</svg>
					</button>
				</div><!-- guziczek do wersji ciemnej -->
		<?php
		if ($menupos === 'menu-horizontal') :
		?>
			<div id="header-inner">
				<nav id="site-navigation" class="main-navigation <?php echo get_theme_mod('menu_layout', 'menu-horizontal'); ?>" aria-label="<?php esc_html_e( 'Primary Menu', 'bon' ); ?>" tabindex="-1">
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
			</div>
		<?php endif; ?>
		</div>
	</header><!-- #masthead -->