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
/**
 * Add noindex to category with slug "redakcyjne" and its posts.
 * This is the category for posts pending approval
 */
add_action('wp_head', function () {

	// Posts in "redakcyjne" category
	if (is_single() && has_category('redakcyjne')) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
		return;
	}
	// Category "redakcyjne" archive
	if (is_category('redakcyjne')) {
		echo '<meta name="robots" content="noindex, nofollow">' . "\n";
	}
});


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

function bon_get_content_links_css() {
	$url = get_option( 'home' );
	$template_uri = get_template_directory_uri();
	return <<<CSS
<style>
#content a:not(
[href^="$url"],
[href^="mailto"],
[href^="tel"],
[href^="#"],
.slide-nav-link,
.smart-box,
.tab,
.lightbox-link,
.button,
.button-primary,
a:has(.file-size)
)::after {
content: '';
display: inline-block;
position: absolute;
width: 1em;
height: 1em;
mask-image: url("$template_uri/images/external-link.svg");
background-color: var(--accent);
mask-position: center;
mask-repeat: no-repeat;
mask-size: contain;
transform: translate(0.25em, 1px);
}

#content a:not([href^="$url"], [href^="mailto"], [href^="tel"], [href^="#"], .slide-nav-link, .smart-box, .tab, .lightbox-link, .button, .button-primary, a:has(.file-size)) {
	margin-right: 1.2em;
}

#content a:not([href^="$url"], [href^="mailto"], [href^="tel"], [href^="#"], .slide-nav-link, .smart-box, .tab, .lightbox-link) .file-size::after {
content: '';
display: inline-block;
width: 1em;
height: 1em;
mask-image: url("$template_uri/images/external-link.svg");
background-color: var(--white);
mask-position: center;
mask-repeat: no-repeat;
mask-size: contain;
transform: translate(0.1em, 1px);
}

</style>
CSS;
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

/** Renders HTML Sitemap page content
 * @return string
 */
function bon_sitemap() {

	$main_page_id = get_option('page_on_front');
	$args = array (
		'sort_order' => 'asc',
		'sort_column' => 'menu_order',
		'parent' => 0,
		'exclude' => $main_page_id
	);

	$pages = get_pages( $args );

	$list = "<ul>";
	$list .= "<li><a href='".home_url()."'>" . esc_html__('Home page', 'bon') . "</a></li>";
	foreach ( $pages as $el ) {

		$list .= "<li><a href='".get_permalink($el->ID)."'>".$el->post_title."</a>";
		if ($children = bon_get_children($el->ID)) {
			$list .=  "<ul>";
			foreach ($children as $child) {
				$list .=  "<li><a href='".get_permalink($child->ID)."'>".$child->post_title."</a></li>";
			}
			$list .= "</ul>";
		}
		$list .=  "</li>";
	}
	$list .= "</ul>";


	return $list;
}

function bon_get_children($id) {
	$args = array (
		'sort_order' => 'asc',
		'sort_column' => 'menu_order',
		'parent' => $id
	);

	return get_pages( $args );
}

add_shortcode('bon-sitemap', 'bon_sitemap');

