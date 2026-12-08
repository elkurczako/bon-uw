<?php
/*
 * Latest posts section shortcode and functions
 *
 */

add_shortcode('latest_posts', 'prepare_latest_posts');

function prepare_latest_posts( $atts = array(), $content = null ) {
	global $post;
	$atts = array_change_key_case( (array) $atts, CASE_LOWER );
	$latest_args = shortcode_atts(
		array(
			'title' => '',
			'categories' => array(), //expecting comma separated category IDs in attribute
			'count' => 0,
			'cols' => 0,
		),
		$atts, 'latest_posts'
	);

	// Section title - if set overwrites default titles (for using on homepage)
	$section_title = ($latest_args['title'] !== '' ) ? $latest_args['title'] : esc_html__( 'Latest News', 'bon' );

	// Categories to display - defaults to categories selected in customizer
	$cats_arr = ( empty( $latest_args['categories'] ) ) ? get_theme_mod('home_news_section', array() ) : explode( ',' , $latest_args['categories'] );
//	ob_start();
//	var_dump($cats_arr);
//	$xsxs = ob_get_contents();
//	ob_end_clean();
	// Number of posts to display
	$posts_per_page = ( $latest_args['count'] === 0 ) ? get_theme_mod('home_news_count', 3) : intval($latest_args['count']);

	// Number of columns to display - defaults to number set in customizer
	$cols = ( $latest_args['cols'] === 0 ) ? get_theme_mod('home_news_columns', 3) : intval($latest_args['cols']);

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

	$layout = bon_section_layout('home_news_layout');
	$content_width = '';
	if ( is_front_page() ) $content_width = $layout['content_width'];


	// *********** preparing HTML ***************
	$latest_html = '<div class="latest-posts-wrapper ' .$content_width . '">';
//$latest_html .= $xsxs;
		$latest_html .= archive_control(false,  $section_title );
		$latest_html .= '<span id="news-loading" class="sr-only" aria-live="assertive" aria-atomic="true"></span>';
		$latest_html .= '<div id="post-list" class="' . esc_attr($archive_layout) . '">';

		//$cats = implode(',', $cats_arr);

		$latest_html .= bon_get_latest_posts_part( $cats_arr[0], $posts_per_page );

		$latest_html .= '</div><!-- post list -->';
		$latest_html .= '<style>.home #post-list.grid article, .search #post-list.grid article {width: calc((100% - '. $cols - 1 .'em) / ' . $cols . ');}</style>';

		$latest_html .= '<div class="post-list-category_links">';
		if (is_front_page() || $latest_args['count'] > 0) {
			$link        = get_category_link( $cats_arr[0] );
			$name        = get_category( $cats_arr[0] )->name;
			$latest_html .= '<a class="button button-primary section-button news-section-button" href="' . esc_url( $link ) . '">' . sprintf( esc_html_x( 'All %s', 'Category name from News section - like All News', 'bon' ), $name ) . '</a>';
		}
		if (count($cats_arr) > 1 ) {
			$latest_html .= '<div class="slider-nav news-nav" role="navigation" aria-label="' . esc_html__( 'Choose Category', 'bon' ) . '">';

			foreach ( $cats_arr as $cat ) {
				$current     = ( $cat === $cats_arr[0] ) ? "true" : "false";
				$link        = '#cat-' . get_category( $cat )->slug;
				$name        = get_category( $cat )->name;
				$latest_html .= '<a class="slide-nav-link" href="' . esc_url( $link ) . '" aria-current="' . $current . '" data-category="' . esc_attr( $cat ) . '">' . sprintf( esc_html_x( '%s', 'Category name for News section categories selector', 'bon' ), $name ) . '</a>';
			}
			$latest_html .= '<div><!-- slider/news nav -->';
		}
		$latest_html .= '</div><!--category links -->';

	$latest_html .= '</div><!--posts-wrapper-->';

    return $latest_html;
}

function bon_get_latest_posts_part( $cat_id = 0, $posts_per_page = 3 ) {
	$args = array(
		'cat' => $cat_id,
		'posts_per_page' => $posts_per_page,
		'post_status' => 'publish',
		'ignore_sticky_posts'=> false
	);

	$html = '';
	$latest = new WP_Query($args);

	if ($latest->have_posts()) {
		while ( $latest->have_posts() ) {
			$latest->the_post();

			ob_start();
			get_template_part( 'template-parts/content', 'archive' );
			$article = ob_get_contents();
			ob_end_clean();
			$html .= $article;
		}
	}
	wp_reset_postdata();
	return $html;
}

function bon_switch_news_category() {
	check_ajax_referer( 'bon-security', 'security' );
	$data = array();
	$data['html'] = '<p>' . esc_html__( 'Invalid category ID', 'bon' ) . '</p>';
	if ( isset( $_POST['catID'] ) && $_POST['catID'] > 0 ) {
		$cat_ID = sanitize_text_field( $_POST['catID'] );
		$posts_per_page = get_theme_mod('home_news_count', 3);
		$data['html'] = bon_get_latest_posts_part( $cat_ID, $posts_per_page );
		$data['link'] = get_category_link( $cat_ID );
	}
	wp_send_json_success( $data, 200 );
}