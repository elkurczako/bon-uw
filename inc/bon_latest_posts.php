<?php
/*
 * Latest posts section shortcode and functions
 *
 */

add_shortcode('latest_posts', 'prepare_latest_posts');

function prepare_latest_posts( $atts = array(), $content = null ) {

	$atts = array_change_key_case( (array) $atts, CASE_LOWER );
	$latest_args = shortcode_atts(
		array(
			'title' => '',
			'categories' => '', //expecting comma separated category IDs in attribute
			'count' => 0,
			'cols' => 0,
		),
		$atts, 'latest_posts'
	);

	// Section title - if set overwrites default titles (for using on homepage)
	$section_title = ($latest_args['title'] !== '' ) ? $latest_args['title'] : esc_html__( 'Latest News', 'bon' );

	// Categories to display - defaults to categories selected in customizer
	$cats_arr = ( empty( $latest_args['categories'] ) ) ? get_theme_mod('home_news_section', array() ) : explode( ',' , $latest_args['categories'] );

	// Number of posts to display
	$posts_per_page = ( $latest_args['count'] === 0 ) ? get_theme_mod('home_news_count', 3) : intval($latest_args['count']);

	// Number of columns to display - defaults to number set in customizer
	$cols = ( $latest_args['cols'] === 0 ) ? get_theme_mod('home_news_columns', 3) : intval($latest_args['cols']);
	$gap = ($cols - 1) * 2 / $cols;

	// current user archive layout
	$archive_layout = get_archive_layout();

	/* Polylang support */
	if (get_option('WPLANG') !== get_locale()) {
		if ( function_exists( 'pll_get_term' ) ) {
			$translations = array();
			foreach ($cats_arr as $cat) {
				$translated_cat_id = pll_get_term( intval($cat) );
				if ( $translated_cat_id > 0 ) $translations[] = $translated_cat_id;
			}
			$cats_arr = $translations;
		}
	}

	$cats = implode(',', $cats_arr);
	global $wpdb;
	$args = array(
		'cat' => $cats,
		'posts_per_page' => $posts_per_page,
	);
	$latest = new WP_Query($args);
	$container = ( is_front_page() ) ? 'container' : '';
	$narrow = '';
	if ( is_front_page() ) $narrow = get_theme_mod('home_news_layout') ? 'narrow-section' : '';


	// *********** preparing HTML ***************
	$latest_html = '<section class="latest-posts ' . $container . ' ' .$narrow . '">';
	$latest_html .= '<h2 class="section-title">' . $section_title . '</h2>';

	$latest_html .= archive_control();
	$latest_html .= '<div id="post-list" class="' . esc_attr($archive_layout) . '">';
	if ($latest->have_posts()) {
		while ( $latest->have_posts() ) {
			$latest->the_post();
			ob_start();
			get_template_part( 'template-parts/content-archive', get_post_type() );
			$article = ob_get_contents();
			ob_end_clean();
			$latest_html .= $article;
		}
	}
	wp_reset_postdata();
	$latest_html .= '</div>';
	$latest_html .= '<style>.home #post-list.grid article, .search #post-list.grid article {width: calc(100% / ' . $cols . ' - ' . $gap . 'em);}</style>';
	$latest_html .= '<div class="post-list-category_links">';
	foreach ($cats_arr as $cat) {
		$link = get_category_link( $cat );
		$name = get_category( $cat )->name;
		$latest_html .= '<a class="button button-primary section-button news-section-button" href="' . $link . '">' . sprintf(esc_html_x( 'All %s', 'Category name from News section - like All News' ,'bon' ), $name) . '</a>';
	}
	$latest_html .= '</div>';
	$latest_html .= '</section>';

    return $latest_html;
}