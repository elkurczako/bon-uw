<?php
/**
 * bon functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package bon
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.8' );
}

if ( ! function_exists( 'bon_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function bon_setup() {
		load_theme_textdomain( 'bon', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );

		register_nav_menus( // Dwa wp_nav_menu() w header i footer.
			array(
				'menu-glowne' => esc_html__( 'Primary', 'bon' ),
				'menu-dolne'  => esc_html__( 'Bottom' , 'bon'),
			)
		);

		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		add_theme_support(
			'custom-background',
			apply_filters(
				'bon_custom_background_args',
				array(
					'default-color' => 'ffffff',
					'default-image' => '',
				)
			)
		);

		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 100,
				'width'       => 500,
				'flex-width'  => true,
				'flex-height' => true,
			)
		);
	}
endif;
add_action( 'after_setup_theme', 'bon_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 * Priority 0 to make it available to lower priority callbacks.
 * @global int $content_width
 */
function bon_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'bon_content_width', 640 );
}
add_action( 'after_setup_theme', 'bon_content_width', 0 );

/**
 * Register widget areas.
 */
function bon_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'bon' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'bon' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer address', 'bon' ),
			'id'            => 'footer-address',
			'description'   => esc_html__( 'Add widgets here.', 'bon' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer left', 'bon' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here.', 'bon' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
    register_sidebar(
		array(
			'name'          => esc_html__( 'Footer center', 'bon' ),
			'id'            => 'footer-2',
			'description'   => esc_html__( 'Add widgets here.', 'bon' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer right', 'bon' ),
			'id'            => 'footer-3',
			'description'   => esc_html__( 'Add widgets here.', 'bon' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'bon_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function bon_scripts() {
	$translation_array = array(
            'templateUrl' => get_stylesheet_directory_uri(),
            'wcagopened' => esc_html__('Close Accessibility Tools', 'bon'),
            'wcagclosed' => esc_html__('Open Accessibility Tools', 'bon'),
            'btnActive' => esc_html__('active', 'niewi'),
    );

	wp_enqueue_style( 'bon-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_enqueue_style( 'color-schemes', get_template_directory_uri(). '/css/color-schemes.css', array(), _S_VERSION );
	wp_style_add_data( 'bon-style', 'rtl', 'replace' );
	
	
	wp_enqueue_script( 'bon-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'bon-main', get_template_directory_uri() . '/js/main.js', array(), _S_VERSION, true );
	 wp_enqueue_script('accessibility', get_template_directory_uri() . '/js/accessibility.js', ['jquery'], _S_VERSION, true);

	wp_localize_script( 'bon-main', 'phpStrings', $translation_array );
	wp_localize_script('accessibility', 'phpStrings', $translation_array);
}
add_action( 'wp_enqueue_scripts', 'bon_scripts' );

function google_fonts() {
	wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;1,400;1,700&display=swap', false);
}
add_action('wp_enqueue_scripts', 'google_fonts');


function bon_admin_scripts() {
	$translation_array = array(
		'templateUrl'   => get_stylesheet_directory_uri(),
		'moveLeft'      => esc_html__( 'Move Box to left', 'bon' ),
		'moveRight'     => esc_html__( 'Move Box to right', 'bon' ),
		'removeBox'     => esc_html__( 'Remove Box', 'bon' ),
		'editBox'       => esc_html__( 'Edit Box', 'bon' ),
		'addImage'      => esc_html__( 'Add Image', 'bon' ),
		'removeImage'   => esc_html__( 'Remove Image', 'bon' ),
		'addText'       => esc_html__( 'Add text here', 'bon' ),
		'colorStyles'   => bon_get_theme_colors_css(),
		'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
		'imageNotFound' => esc_html__( 'Image not found', 'bon' ),
	);
	wp_register_script( 'smartbox-js', get_template_directory_uri() . '/js/smart-box-composer.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('smartbox-js');
	wp_register_script( 'smartpanel-js', get_template_directory_uri() . '/js/smart-panel-composer.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('smartpanel-js');
	wp_enqueue_style( 'bon-admin-css', get_template_directory_uri() . '/css/bon-admin.css', array(), _S_VERSION);
	wp_localize_script('smartbox-js', 'phpStrings', $translation_array);
	wp_enqueue_media();
	wp_enqueue_editor();
}
add_action('admin_enqueue_scripts', 'bon_admin_scripts');

/**
 *  Add custom functions to wp-ajax
 */
add_action('wp_ajax_bon_get_attachment_link', 'bon_get_attachment_link');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
 require get_template_directory() . '/inc/customizer.php';

/**
 * Custom menu
 */
require get_template_directory() . '/inc/custom-menu.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 *********************************************
 * Custom theme functions
 */
require get_template_directory() . '/inc/accessibility.php'; // accessibility panel
require get_template_directory() . '/inc/bon_widgets.php'; // theme widgets
require get_template_directory() . '/inc/bon_projects_post_type.php'; // project logotypes and texts to insert into pages and posts
require get_template_directory() . '/inc/bon_promo_post_type.php'; //promo sections TODO:make dynamic section creation in customizer
require get_template_directory() . '/inc/bon_smart_panel_post_type.php'; //promo sections TODO:make dynamic section creation in customizer
require get_template_directory() . '/inc/bon_smart_box_section_post_type.php'; //promo sections TODO:make dynamic section creation in customizer

/**
 *  Components sections shortcodes
 */
require get_template_directory() . '/inc/bon_latest_posts.php'; // latest post section shortcode


/**
 * Admin theme functions
 */
if ( is_admin() ) require get_template_directory() . '/inc/bon_theme_functions.php';

/**
 *  Contact Form 7 fix for enum validation in CF7 version over 5.9
 */
remove_action( 'wpcf7_swv_create_schema', 'wpcf7_swv_add_select_enum_rules', 20, 2 );

/**
 * Polylang - enabling translations for non public Custom Post Types
 */

add_filter( 'pll_get_post_types', 'init_polylang_support', 10, 2 );

function init_polylang_support( $post_types, $is_settings ) {
		$post_types['promo_section'] = 'promo_section';
		$post_types['dodatek'] = 'dodatek';
		$post_types['smartbox_section'] = 'smartbox_section';
		$post_types['smart_panel'] = 'smart_panel';
	return $post_types;
}

/**
 * Filter the "read more" excerpt string link to the post.
 * @param string $more "Read more" excerpt string.
 * @return string (Maybe) modified "read more" excerpt string + full title for screen readers.
 */
function bon_excerpt_more( $more ) {
    if ( ! is_single() ) {
        $more = sprintf( '<a class="read-more-link" href="%1$s">%2$s <span class="screen-reader-text">%3$s</span>...</a>', get_permalink( get_the_ID() ),  __( 'Read More', 'bon' ), get_the_title( get_the_ID() ) );
    }
    return $more;
}
add_filter( 'excerpt_more', 'bon_excerpt_more' );


/**=============================================
=            BREADCRUMBS			            =
================================================
 * @return void
 */
function the_breadcrumb() {
	$homeIcon = '<svg width="520" height="520" role="presentation" viewBox="0 0 137.58 137.58" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><g transform="translate(-27.089 -42.23)"><path style="fill:var(--main);" d="m51.459 164.59c-1.455-0.32491-3.317-2.1073-3.7209-3.5618-0.18968-0.68313-0.28343-7.8242-0.28441-21.666l-1e-3 -20.647 24.062-19.834c13.234-10.909 24.195-19.834 24.357-19.834s11.122 8.9254 24.357 19.834l24.062 19.834-1e-3 20.647c-9.9e-4 13.842-0.0947 20.983-0.28442 21.666-0.43618 1.5709-2.2443 3.2212-3.9237 3.5814-0.92208 0.19775-6.6232 0.2944-17.367 0.2944h-15.995v-32.279h-21.696v32.279l-16.206-0.0283c-9.42-0.0165-16.688-0.1361-17.358-0.28571zm-16.519-44.32c-0.73685-0.19142-6.5072-7.2292-6.6846-8.1527-0.0841-0.43807-0.0328-1.1126 0.11415-1.499 0.34113-0.89725 60.849-51.378 62.81-52.402 2.5943-1.3541 6.3182-1.4424 9.0915-0.21564 0.60312 0.26679 5.9021 4.5023 11.776 9.4123l10.679 8.9272 0.0698-8.6495c0.0779-9.6518 0.0856-9.6942 1.8776-10.223 0.62707-0.18517 3.9375-0.25504 9.4902-0.20031l8.5272 0.08405 1.4665 1.467 0.0716 17.725 0.0716 17.725 9.4063 7.834c5.7534 4.7918 9.5085 8.1027 9.6694 8.5259 0.49665 1.3063 0.0356 2.1912-3.0792 5.9103-2.552 3.0471-3.181 3.6525-3.9427 3.7954-0.49845 0.0935-1.1574 0.0903-1.4642-7e-3 -0.30688-0.0974-13.675-11.122-29.707-24.499-16.032-13.377-29.223-24.322-29.312-24.322-0.0896 0-13.269 10.936-29.288 24.302-16.019 13.366-29.327 24.379-29.573 24.474-0.48721 0.18696-1.3213 0.18197-2.0694-0.0124z"/></g></svg>';

	if (!is_front_page()) {
	// It is a navigation so setting proper region
		echo '<nav id="crumbs" class="container" aria-label="' . esc_html__('Breadcrumbs', 'bon') . '">';
		echo '<div class="breadcrumbs"><ul class="breadcrumb">';
	// Start the breadcrumb with a link to your homepage
        echo '<li><a href="' . esc_url(home_url()) . '">'.$homeIcon.'<span class="sr-only">' . esc_html(__('Home Page', 'bon')) . '</span></a></li>';
	
	// Check if the current page is a category, an archive or a single page. If so show the category or archive name.
        if (is_category() || is_single() ){
			if (is_single()) {
				$current_post = get_queried_object();
				$category = get_the_category($current_post->ID)[0];
			} else {
				$category = get_queried_object();
			}
			$category_crumb = array($category->name => $category->slug);
			if ( $category->parent > 0 ) {
				while ( $category->parent > 0 ) {
					$category = get_category( $category->parent );
					$category_crumb[ $category->name ] = $category->slug;
				}
				$category_crumb = array_reverse( $category_crumb );
			}
			$last = (is_single()) ? false : end($category_crumb);
			foreach ($category_crumb as $catname => $catslug) {
				echo '<li>';
				if ( $catslug    !== $last ) {
					echo '<a href="' . home_url( get_option( 'category_base') . '/' . $catslug . '/' ) . '">' . $catname . '</a>';
				} else {
					echo '<span class="breadcrumb-current">' . $catname . '</span>';
				}
				echo '</li>';
			}

        } elseif (is_archive() || is_single()){
            if ( is_day() ) {
				echo '<li>';
                printf( __( '%s', 'bon' ), get_the_date() );
				echo '</li>';
            } elseif ( is_month() ) {
				echo '<li>';
                printf( __( '%s', 'bon' ), get_the_date( _x( 'F Y', 'monthly archives date format', 'bon' ) ) );
				echo '</li>';
            } elseif ( is_year() ) {
				echo '<li>';
                printf( __( '%s', 'bon' ), get_the_date( _x( 'Y', 'yearly archives date format', 'bon' ) ) );
				echo '</li>';
            } else {
				echo '<li><a href="#">';
				post_type_archive_title();
                echo '</a></li>';
            }
        }
	
	// If the current page is a single post, show its title with the separator
        if (is_single()) {
			echo '<li class="breadcrumb-current">';
            the_title();
			echo '</li>';
        }

		// If the current page is a single post, show its title with the separator
        if (is_search()) {
			echo '<li class="breadcrumb-current">';
            esc_html_e( 'Search results', 'bon');
			echo '</li>';
        }
	
	// If the current page is a static page, show its title.
        if (is_page()) {
			global $post;
			$current = $post;
			$html = array('<li class="breadcrumb-current">' . get_the_title(). '</li>');
			while ($current->post_parent > 0) {
				$parentid = $current->post_parent;
				$parent_title = get_the_title($parentid);
				$parent_url = get_permalink($parentid);
				$html[] = '<li><a href="' . $parent_url . '">' . esc_html($parent_title) . '</a></li>';
				$current = get_post($parentid);
			}
	        $html = array_reverse($html);
			echo implode('', $html);
        }
	
	// if you have a static page assigned to be you posts list page. It will find the title of the static page and display it. i.e Home >> Blog
        if (is_home()){
            global $post;
            $page_for_posts_id = get_option('page_for_posts');
            if ( $page_for_posts_id ) { 
                $post = get_post($page_for_posts_id);
                setup_postdata($post);
				echo '<li><a href="#">';
                the_title();
				echo '</a></li>';
                rewind_posts();
            }
        }
        echo '</ul></div></nav>';
    }
}

/**
 *  MAIN NAVIGATION custiomized for WCAG
 */
require get_template_directory(). '/inc/BON_Nav_Walker.php';



/**
 * Replaces standard wp_trim_words which seems to be unreliable at the moment
 * adds additional trim logic if maximum allowed characters provided
 * strips all tags
 *
 * @param $string - string to trim
 * @param $maxword - int, max output words
 * @param $more - (optional) string to add at the end if input is trimmed
 * @param $maxchar - (optional) max output characters
 * @return string
 */
function bon_trim_words($string, $maxword, $more = '...' ,  $maxchar = -1)
{
	$more = htmlspecialchars($more);
	if ($string === '') return $string;
	//stripping tags and non breakable spaces
	$cstring = strip_tags($string);
	$clean_string = str_replace("\xc2\xa0", ' ', $cstring);
	$is_trimmed = false;
	$trimmed = '';

	if ($maxword !== '') {
		//counting words and characters including polish
		$words = str_word_count($clean_string, 0, 'ąćżźńłóśę.:,;');
		$chars = strlen($clean_string);

		// first checking if trimming is necessary
		if ($words > $maxword) {
			if ($maxchar === -1 || ($maxchar >= 0 && $chars > $maxchar)) {
				$is_trimmed = true;
				$strarr = preg_split('/\s+/', $clean_string);

				if (!$strarr) return $string;
				$trimmed = '';
				foreach ($strarr as $index => $word) {

					if ($index < $maxword) {
						$wrlen = strlen($word);
						// in case the last word is too short - skip it
						if ($index === ($maxword - 1) && $wrlen < 4) {
							$maxword = $index;
						} else {
							if ($maxchar === -1 || $maxchar >= 0 && (strlen($trimmed) + strlen($word) + 1) < $maxchar) {
								if ($index > 0) {
									$trimmed .= ' ';
								}
								$trimmed .= $word;
							} else {
								$maxword = $index;
							}
						}
					}
				}
				//in case maxchar ended over maxword. Check if last word isn't too short and remove it when necessary
				$trimlen = strlen($trimmed);
				$last_space = strrpos($trimmed, " ");
				$last_wrd_len = $trimlen - 1 - $last_space;



				if ($last_wrd_len < 4) {
					$cutlast = $trimlen - $last_space;
					$strlen = $trimlen - $cutlast;
					$trimmed = substr($trimmed, 0, $strlen);
				}
			}
		} else {
			$trimmed = $string;
		}
	} else {
		$trimmed = $string;
	}

	//inserting non breaking spaces
	$pattern = '/([ ]\w{1,3})[ ]/';
	$trimmed = preg_replace($pattern, '$1'."\xc2\xa0",$trimmed );

	if ($is_trimmed) $trimmed .= $more;


	return $trimmed;
}

/**
 *  AJAX Retrieving WP attachemnt link
 */
function bon_get_attachment_link() {
	if ( isset( $_POST['attachmentID']) ) {
		$data = array();
		$attachment_link = wp_get_attachment_image_url( intval(sanitize_text_field( $_POST['attachmentID'] )), 'full'  );
		$data['link'] = $attachment_link;
		wp_send_json_success( $data , 200 );
	}
}

/** Replaces canonical URL with the one stored in post meta if applicable
 * @param $original_url
 * @param $post
 *
 * @return mixed
 */
function replace_canonical_url( $original_url, $post ) {
	$override_url = get_post_meta( $post->ID, 'custom_canonical_url', true );
	if ( empty( $override_url ) ) {
		return $original_url;
	}
	return $override_url;
}
add_filter( 'get_canonical_url', 'replace_canonical_url', 10, 2 );

/**
 *  Format pagination of post
 *  visible hides "Pages" string
 */
add_filter('wp_link_pages_args', 'bon_link_pages_args');

function bon_link_pages_args() {
	$args = array(
		'before' => '<nav class="page-links" aria-label="'.esc_html__('Pages:', 'bon').'">',
		'after' => '</nav>',
		'link_before' => '<span class="sr-only">'.esc_html__('Page ', 'bon').'</span>',
		'link_after' => '',
		'aria_current' => 'page',
		'next_or_number' => 'number',
		'separator' => ' ',
		'nextpagelink' => esc_html__('Next Page', 'bon'),
		'previouspagelink' => esc_html__('Previous Page', 'bon'),
		'pagelink' => '%',
		'echo' => 1,
	);
	return $args;
}
add_filter('the_posts_pagination_args', 'bon_posts_pagination_args');

function bon_posts_pagination_args() {
	$args = array(
		'screen_reader_text' => false,
		'aria_label' => esc_html__('Pages', 'bon'),
		'class' => 'page-links',
		'type' => 'list',
		'end_size' => 2,
		'mid_size' => 2,
		'prev_next' => false,
		'add_args' => false,
		'add_fragment' => '',
		'before_page_number' => '<span class="sr-only">' . __('Page', 'bon') . ' </span>'
	);
	return $args;

}

/** Removing cron hook and options on theme deactivation
 * @param $new_theme
 *
 * @return void
 */

add_action( 'switch_theme', 'deactivate_bon_uw_theme' );
function deactivate_bon_uw_theme() {
	$timestamp = wp_next_scheduled( 'bon_expired_events_cleanup' );
	wp_unschedule_event( $timestamp, 'bon_expired_events_cleanup' );
}

/** Scheduling daily checking for expired Events
 *
 */
if ( ! wp_next_scheduled( 'bon_expired_events_cleanup' ) ) {
	wp_schedule_event( strtotime('00:00:00'), 'daily', 'bon_expired_events_cleanup' );
}
add_action( 'bon_expired_events_cleanup', 'bon_events_cleanup' );

/** Search for expired Events and trash them without mercy.
 *
 */
function bon_events_cleanup() {
	global $post;

	$now = current_datetime();
	$search_args = array(
		'post_type' => 'post',
		'posts_per_page' => -1,
		'post_status' => 'publish',
		'meta_query' => array(
			'key' => 'event_post',
			'value' => '1',
			'compare' => '='
		),
	);

	$events = new WP_Query($search_args);
	if ( $events->have_posts() ) {
		$draft_expired = ( get_option( 'event_expiring', '0' ) === '1' );
		while ( $events->have_posts() ) {
			$events->the_post();
			$e_date = new DateTimeImmutable(get_post_meta( $post->ID, 'e_date', true));
			if ( $e_date < $now ) {
				if ( $draft_expired ) {
					wp_update_post( array( 'ID' => get_the_ID(), 'post_status' => 'draft') );
				} else {
					wp_delete_post( $post->ID );
				}
			}
		}
	}
	wp_reset_postdata();
}

/** DEBUG - TODO  - Remove before publish */
//			ob_start();
//			var_dump($k);
//			$msg = ob_get_contents();
//			ob_get_clean();
//		    write_log($msg);

if (!function_exists('write_log')) {
	function write_log($log)
	{
		if (is_array($log) || is_object($log)) {
			error_log(print_r($log, true));
		} else {
			error_log($log);
		}
	}
}
