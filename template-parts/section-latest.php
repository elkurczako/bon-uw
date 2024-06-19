<?php
/*
 * Latest posts section on Home Page
 *
 */
$enabled = get_theme_mod('enable_home_news_section', '1');
if (is_front_page() && !$enabled ) return;
$section_title = (is_search()) ? esc_html__('Also you may be interested in:', 'bon') : esc_html__('Latest News', 'bon');
?>
<section class="latest-posts container">
	<h2 class="section-title"><?php echo $section_title; ?></h2>
    <?php
    $archive_layout = get_archive_layout();
    $cats_arr = get_theme_mod('home_news_section', array());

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
    $posts_per_page = get_theme_mod('home_news_count', 3);
    archive_control(); ?>
    <div id="post-list" class="<?php echo esc_attr($archive_layout); ?>">
		<?php
        global $wpdb;
        $args = array(
                'cat' => $cats,
                'posts_per_page' => $posts_per_page,
        );
        $latest = new WP_Query($args);
        if ($latest->have_posts()) {
	        while ( $latest->have_posts() ) {
            $latest->the_post();
				get_template_part( 'template-parts/content-archive', get_post_type() );
	        }
        }
        wp_reset_postdata();
        ?>
    </div>
    <?php
    $cols = get_theme_mod('home_news_columns', 3);
    $gap = ($cols - 1) * 2 / $cols;
    echo '<style>.home #post-list.grid article, .search #post-list.grid article {width: calc(100% / ' . $cols . ' - ' . $gap . 'em);}</style>';
    foreach ($cats_arr as $cat) {
	    $link = get_category_link( $cat );
        $name = get_category( $cat )->name;
	    echo '<a class="button button-primary section-button news-section-button" href="' . $link . '">' . sprintf(esc_html_x( 'All %s', 'Category name from News section - like All News' ,'bon' ), $name) . '</a>';
    }
    ?>
</section>
