<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 * @package bon
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function bon_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'bon_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function bon_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'bon_pingback_header' );

function bon_get_theme_colors_css(): string {
	$text_color = get_theme_mod('normal_text_color', '#24292d');
	$main_color = get_theme_mod('normal_main_color', '#103a60');
	$accent_color = get_theme_mod('normal_accent_color', '#1f71b1');
	$light_color = get_theme_mod('normal_light_color', '#f2f2f2');
	$background_color = get_theme_mod('background_color', 'transparent');

	return '<style>
    body {
    --text: ' . $text_color .';
    --main: ' . $main_color .';
    --accent: ' . $accent_color .';
    --light: ' . $light_color .';
    --bgr: #'. $background_color . ';
    }
</style>';

}

function bon_section_layout( $section ): array {

	$layout = get_theme_mod( $section );

	$section_width = '';
	$content_width = '';

	switch ( $layout ) {
		case 'narrow-section':
			$section_width = $layout;
			break;
		case 'container':
			$section_width = 'full-width';
			$content_width = $layout;
			break;
		case 'full-width':
			$section_width = $layout;
			$content_width = $layout;
			break;
	}

	return array( 'section_width' => $section_width, 'content_width' => $content_width);

}
