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
$gtag_inserter = get_theme_mod('gtag_block', '');
$gtag_body = get_theme_mod('gtag_body_block', '');
$meta_description = get_theme_mod( 'meta_description', '' );

$body_classes = '';

// Polylang support

if ( function_exists('pll_current_language') ) {
    $current_language = pll_current_language();
    if ( $current_language !== pll_default_language() ) {
	    $meta_description = get_theme_mod( 'meta_description_lang', '' );
    }
    $body_classes .= 'polylang-enabled lang-' . $current_language;
}
if ( is_single() ) {
	$postID = get_queried_object_id();
    setup_postdata( $postID );
    $meta_description = wp_strip_all_tags( get_the_excerpt( $postID ) , true );
    wp_reset_postdata();
}
$mourning = ( get_theme_mod('mourning_mode', false) ) ? 'mourn' : '';
if ( $mourning ) $body_classes .= ' ' . $mourning;
// accessibility panel
$scheme_data = bon_get_wcag_scheme();
$text_zoom = $scheme_data->zoom;
//end accessibility
$color_styles = bon_get_theme_colors_css();
$link_styles = bon_get_content_links_css();


add_filter( 'body_class', function( $classes ) {
	$scheme_data = bon_get_wcag_scheme();
	return array_merge( $classes, array( $scheme_data->body_class ) );
} );
$custom_logo = the_bon_custom_logo('custom_logo');
$custom_logo_additional = the_bon_custom_logo('custom_logo_additional');

$args = array( 'meta_key' => '_menu_item_menu_item_parent', 'meta_value' => 0 );
$top_items = wp_get_nav_menu_items( 'menu-glowne', $args );

?>
<!doctype html>
<html class="no-js" <?php language_attributes(); ?>>
<head>
    <script>
        ( function() {
            const root = document.documentElement;
            const darkScheme = window.matchMedia(
                '(prefers-color-scheme: dark)'
            );

            function updateSystemColorScheme( event ) {
                root.classList.toggle(
                    'system-dark',
                    event.matches
                );
            }

            root.classList.replace( 'no-js', 'js' );

            updateSystemColorScheme( darkScheme );

            darkScheme.addEventListener(
                'change',
                updateSystemColorScheme
            );
        }() );
    </script>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo esc_html( $meta_description ); ?>">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php
	if (is_singular()) { //Open Graph support for posts and pages
		echo '<meta property="og:title" content="' . the_title_attribute( array( 'echo'=>false ) ) .'" />';
        echo '<meta property="og:description" content="'. esc_attr( bon_trim_words( get_the_excerpt() , 12, "...", 140 ) ) .'" />';
        echo '<meta property="og:url" content="'.  get_permalink() .'" />';
        echo '<meta property="og:type" content="article" />';
        echo '<meta property="og:image" content="'.  get_the_post_thumbnail_url() .'" />';
	}
	echo $color_styles;
    echo $link_styles;
    echo $custom_logo->style;
    echo $custom_logo_additional->style;
    echo '<style>:root {--menuitems:'. count($top_items) .';}</style>';
    echo $gtag_inserter;
    echo $gtag_body;
	wp_head();
    ?>
</head>
<body <?php body_class( $body_classes ); ?> data-current-zoom="<?php echo $text_zoom; ?>">
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'bon' ); ?></a>
<a class="skip-link screen-reader-text" href="#site-navigation"><?php esc_html_e( 'Skip to main menu', 'bon' ); ?></a>
<?php wp_body_open(); ?>
<div id="page" class="site">


	<header id="masthead" class="site-header">
			
		<div id="header-main">
            <div class="site-top-widgets"><?php dynamic_sidebar( 'top-widgets' ); ?></div>
			<div class="site-branding container">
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
                <?php

                echo $custom_logo->html;
                echo $custom_logo_additional->html;
                echo '<div id="top-tools">';
                bon_render_language_switcher();
                render_accessibility_panel($scheme_data);
                echo '<div id="main-search">' . get_search_form(array('aria-label'=>'search the site', 'echo'=>false)) . '</div>';
				echo '</div>';
                ?>
			</div><!-- .site-branding -->
			<!-- guziczki dostępności -->

			<div id="header-inner">
                <div id="header-inner-container" class="container">
                    <div id="weird-line"></div>
                    <nav id="site-navigation" class="main-navigation <?php echo get_theme_mod('menu_layout', 'menu-horizontal'); ?>" aria-label="<?php esc_html_e( 'Primary Menu', 'bon' ); ?>" tabindex="-1">
                        <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span class="screen-reader-text"><?php esc_html_e( 'Primary Menu', 'bon' ); ?></span>
                        </button>
                        <?php
                        $pageId = get_option('page_on_front');
                        $homeIcon = '<svg width="520" height="520" role="img" aria-label="'.get_the_title($pageId).'" viewBox="0 0 137.58 137.58" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-27.089 -42.23)"><path style="fill:#ffffff;" d="m51.459 164.59c-1.455-0.32491-3.317-2.1073-3.7209-3.5618-0.18968-0.68313-0.28343-7.8242-0.28441-21.666l-1e-3 -20.647 24.062-19.834c13.234-10.909 24.195-19.834 24.357-19.834s11.122 8.9254 24.357 19.834l24.062 19.834-1e-3 20.647c-9.9e-4 13.842-0.0947 20.983-0.28442 21.666-0.43618 1.5709-2.2443 3.2212-3.9237 3.5814-0.92208 0.19775-6.6232 0.2944-17.367 0.2944h-15.995v-32.279h-21.696v32.279l-16.206-0.0283c-9.42-0.0165-16.688-0.1361-17.358-0.28571zm-16.519-44.32c-0.73685-0.19142-6.5072-7.2292-6.6846-8.1527-0.0841-0.43807-0.0328-1.1126 0.11415-1.499 0.34113-0.89725 60.849-51.378 62.81-52.402 2.5943-1.3541 6.3182-1.4424 9.0915-0.21564 0.60312 0.26679 5.9021 4.5023 11.776 9.4123l10.679 8.9272 0.0698-8.6495c0.0779-9.6518 0.0856-9.6942 1.8776-10.223 0.62707-0.18517 3.9375-0.25504 9.4902-0.20031l8.5272 0.08405 1.4665 1.467 0.0716 17.725 0.0716 17.725 9.4063 7.834c5.7534 4.7918 9.5085 8.1027 9.6694 8.5259 0.49665 1.3063 0.0356 2.1912-3.0792 5.9103-2.552 3.0471-3.181 3.6525-3.9427 3.7954-0.49845 0.0935-1.1574 0.0903-1.4642-7e-3 -0.30688-0.0974-13.675-11.122-29.707-24.499-16.032-13.377-29.223-24.322-29.312-24.322-0.0896 0-13.269 10.936-29.288 24.302-16.019 13.366-29.327 24.379-29.573 24.474-0.48721 0.18696-1.3213 0.18197-2.0694-0.0124z"/></g></svg>';
                        wp_nav_menu(
                            array(
                                'walker'         => new BON_Nav_Walker,
                                'theme_location' => 'menu-glowne',
                                'menu_id'        => 'primary-menu',
                                'container_class' => 'primary-menu-container',
                                'items_wrap' => '<ul id="%1$s" class="%2$s"><li class="home-button"><a href="' . get_home_url() . '" >' . $homeIcon . '</a></li>%3$s</ul>'
                            )
                        );
                        ?>
                    </nav><!-- #site-navigation -->
                </div>
            </div>
		</div>
	</header><!-- #masthead -->