<?php
/**
 * BON-UW Theme main functions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package bon
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.4.6' );
}


/**
 * Allow HTML in term (category, tag) descriptions - thanks to WooCommerce Team
 */
foreach ( array( 'pre_term_description' ) as $filter ) {
	remove_filter( $filter, 'wp_filter_kses' );
	if ( ! current_user_can( 'unfiltered_html' ) ) {
		add_filter( $filter, 'wp_filter_post_kses' );
	}
}

foreach ( array( 'term_description' ) as $filter ) {
	remove_filter( $filter, 'wp_kses_data' );
}
/**
 *  Shortening term descriptions on admin categories list
 */
function bon_create_bon_description_column( $columns ) {
	if ( $_GET[ 'taxonomy' ] == 'category' ) {
		unset( $columns[ 'description' ] );
		// create new description column
		$columns[ 'bon_description' ] = esc_html__('Short Description', 'bon');
		return $columns;
	}
	return $columns;
}
add_filter('manage_edit-category_columns','bon_create_bon_description_column' );

function bon_bon_description_column_content( $deprecated, $column_name,	$term_id ) {
	if ( $column_name == 'bon_description' ) {
		$bon_description =	wp_trim_words( term_description( $term_id, $_GET[ 'taxonomy' ]), 12, ' [...]' );
		echo $bon_description;
	}
}
add_filter('manage_category_custom_column', 'bon_bon_description_column_content',10,3);

// Enabling shortcodes in term descriptions
add_filter( 'term_description', 'do_shortcode' );

/**
 * THEME SETUP Sets up theme defaults and registers support for various WordPress features.
 */
if ( ! function_exists( 'bon_setup' ) ) :
	function bon_setup() {
		load_theme_textdomain( 'bon', get_template_directory() . '/languages' );

		add_theme_support( 'automatic-feed-links' );

		add_theme_support( 'title-tag' );

		add_theme_support( 'post-thumbnails' );

		add_theme_support( 'align-wide' );

		add_theme_support( 'appearance-tools');

		register_nav_menus( // Dwa wp_nav_menu() w header i footer.
			array(
				'menu-glowne' => esc_html__( 'Primary', 'bon' ),
				'menu-dolne-1'  => esc_html__( 'Bottom' , 'bon') . ' 1',
				'menu-dolne-2'  => esc_html__( 'Bottom' , 'bon') . ' 2',
				'menu-dolne-3'  => esc_html__( 'Bottom middle' , 'bon') . ' 3',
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


		/**
		 *  Theme colors in block editor
		 */
		$text = get_theme_mod('normal_text_color', '#24292d');
		$main = get_theme_mod('normal_main_color', '#103a60');
		$accent = get_theme_mod('normal_accent_color', '#1f71b1');
		$light = get_theme_mod('normal_light_color', '#f2f2f2');
		$white = '#ffffff';


		add_theme_support( 'editor-color-palette', array(
			array(
				'name'  => esc_attr__( 'Text Color', 'bon' ),
				'slug'  => 'text-color',
				'color' => $text,
			),
			array(
				'name'  => esc_attr__( 'Main Color', 'bon' ),
				'slug'  => 'main-color',
				'color' => $main,
			),
			array(
				'name'  => esc_attr__( 'Accent Color', 'bon' ),
				'slug'  => 'accent-color',
				'color' => $accent,
			),
			array(
				'name'  => esc_attr__( 'Light Color', 'bon' ),
				'slug'  => 'light-color',
				'color' => $light,
			),
			array(
				'name'  => esc_attr__( 'White', 'niewi' ),
				'slug'  => 'white-color',
				'color' => $white,
			),
		) );

	}
endif;
add_action( 'after_setup_theme', 'bon_setup' );

/**
 *  Redirects all author queries to 404
 *  Fires early to avoid username leak
 */
add_action('template_redirect', 'bon_disable_author_page',9);
function bon_disable_author_page() {
	if ( is_author() ) {
		wp_redirect(home_url('404'), 301);
		exit;
	}
}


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
			'name'          => esc_html__( 'Top widgets', 'bon' ),
			'id'            => 'top-widgets',
			'description'   => esc_html__( 'Add widgets here.', 'bon' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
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

/** Enqueue and localize front-end scripts and styles.
 * @return void
 */
function bon_scripts() {

	if ( !defined('FILE_ICON' ) ) { //file icon for scripts
		define('FILE_ICON', '<svg id="a" width="20" height="24" viewBox="0 0 20 24" xmlns="http://www.w3.org/2000/svg"><path  d="m0 0v24h20v-14.387c0-2.391-6.6476-9.6133-9.8105-9.6133zm2 2h7.3613c4.156 0 2.6387 6 2.6387 6s6-1.65 6 2.457v11.543h-16zm2 10.324v2h12v-2zm0 4v2h12v-2z"/></svg>');
	}
if ( !defined('ONLINE_ICON' ) ) { //file icon for scripts
		define('ONLINE_ICON', '<svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" fill-rule="evenodd" clip-rule="evenodd"><path d="M12.02 0c6.614.011 11.98 5.383 11.98 12 0 6.623-5.376 12-12 12-6.623 0-12-5.377-12-12 0-6.617 5.367-11.989 11.981-12h.039zm3.694 16h-7.427c.639 4.266 2.242 7 3.713 7 1.472 0 3.075-2.734 3.714-7m6.535 0h-5.523c-.426 2.985-1.321 5.402-2.485 6.771 3.669-.76 6.671-3.35 8.008-6.771m-14.974 0h-5.524c1.338 3.421 4.34 6.011 8.009 6.771-1.164-1.369-2.059-3.786-2.485-6.771m-.123-7h-5.736c-.331 1.166-.741 3.389 0 6h5.736c-.188-1.814-.215-3.925 0-6m8.691 0h-7.685c-.195 1.8-.225 3.927 0 6h7.685c.196-1.811.224-3.93 0-6m6.742 0h-5.736c.062.592.308 3.019 0 6h5.736c.741-2.612.331-4.835 0-6m-12.825-7.771c-3.669.76-6.671 3.35-8.009 6.771h5.524c.426-2.985 1.321-5.403 2.485-6.771m5.954 6.771c-.639-4.266-2.242-7-3.714-7-1.471 0-3.074 2.734-3.713 7h7.427zm-1.473-6.771c1.164 1.368 2.059 3.786 2.485 6.771h5.523c-1.337-3.421-4.339-6.011-8.008-6.771"/></svg>');
	}
$blog_name = get_bloginfo( 'name' );
$organization = get_theme_mod( 'schema_organization', $blog_name );
$organization = ( $organization === '' ) ? $blog_name : $organization;
$logo_img_id = get_theme_mod('custom_logo');
$logo_img = wp_get_attachment_image_url($logo_img_id, 'full');

	$translation_array = array(
            'templateUrl'   => get_stylesheet_directory_uri(),
            'wcagopened'    => esc_html__('Close Accessibility Tools', 'bon'),
            'wcagclosed'    => esc_html__('Open Accessibility Tools', 'bon'),
            'btnActive'     => esc_html__('active', 'niewi'),
            'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
			'ajaxNonce'     => wp_create_nonce('bon-security'),
            'allText'       => esc_html_x( 'All ', 'News section - like All News, ajax string' ,'bon' ),
            'loadingText'       => esc_html_x( 'Loading ', 'News section - like All News, ajax string' ,'bon' ),
			'fileIcon'      => FILE_ICON,
			'onlineIcon'      => ONLINE_ICON,
			'fileFormatLabel' => esc_html__( 'file format', 'bon'),
			'fileSizeLabel' => esc_html__( 'file size', 'bon'),
            'bigimage' => esc_html__('Show big image.', 'bon'),
            'homeUrl'       => home_url(),
            'organization'  => $organization,
			'siteLogo'      => $logo_img,
            'smartBoxMediaNonce' => wp_create_nonce( 'bon_smartbox_media' ),
    );

	wp_enqueue_style( 'bon-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_enqueue_style( 'color-schemes', get_template_directory_uri(). '/css/color-schemes.css', array(), _S_VERSION );
	wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;1,400;1,700&display=swap', false);

	wp_style_add_data( 'bon-style', 'rtl', 'replace' );


	wp_enqueue_script( 'bon-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'bon-main', get_template_directory_uri() . '/js/main.js', array(), _S_VERSION, true );
	wp_enqueue_script('accessibility', get_template_directory_uri() . '/js/accessibility.js', ['jquery'], _S_VERSION, true);
	wp_enqueue_script( 'schema', get_template_directory_uri() . '/js/post-schema.js', ['jquery'], _S_VERSION, true);

	wp_localize_script( 'bon-main', 'phpStrings', $translation_array );
	wp_localize_script('accessibility', 'phpStrings', $translation_array);
	wp_localize_script('schema', 'phpStrings', $translation_array);

	$lightbox_version = '2.11.2-bon.2';

	wp_enqueue_style( 'lightbox2-css',get_template_directory_uri() . '/js/lightbox/css/lightbox.css', array(), $lightbox_version	);
	wp_enqueue_script( 'lightbox-js', get_template_directory_uri() . '/js/lightbox/js/lightbox.js', array( 'jquery' ), $lightbox_version, true	);
	wp_add_inline_script( 'lightbox-js', 'window.lightbox.option({ sanitizeTitle: true, albumLabel: "Obraz %1 z %2", fadeDuration: 400, imageFadeDuration: 400 });', 'after' );

}
add_action( 'wp_enqueue_scripts', 'bon_scripts' );


/** Enqueue and localize back-end scripts and styles.
 * @return void
 */
function bon_admin_scripts( $hook ) {
	$menu_help  = '<strong>';
	$menu_help .= esc_html__(
		'How submenu items work',
		'bon'
	);
	$menu_help .= '</strong><br><br>';

	$menu_help .= esc_html__(
		'A menu item with children is displayed as a button that opens its submenu.',
		'bon'
	);
	$menu_help .= '<br><br>';

	$menu_help .= esc_html__(
		'If the item has a real address, the theme keeps that address by adding it automatically as the first link in the submenu.',
		'bon'
	);
	$menu_help .= ' ';

	$menu_help .= esc_html__(
		'Check the highlighted “First submenu link label” field and change it if the default label “General information” is not suitable.',
		'bon'
	);
	$menu_help .= ' ';

	$menu_help .= esc_html__(
		'You do not need to add the same page, post or category manually as a child item.',
		'bon'
	);
	$menu_help .= '<br><br>';

	$menu_help .= esc_html__(
		'If the parent item should only group other links and should not lead to a separate page, create it as a Custom Link with “#” as its URL.',
		'bon'
	);
	$menu_help .= ' ';

	$menu_help .= esc_html__(
		'In that case, the item will only open the submenu and no automatic first link will be added.',
		'bon'
	);
	$menu_help .= '<br><br>';

	$menu_help .= esc_html__(
		'Nested submenus work in the same way.',
		'bon'
	);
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
		'menuWithChildrenInfo' => $menu_help,
		'menuWithChildrenLabel' => esc_html__( "Has children! Read instructions.", 'bon' ),
		'close'         => esc_html__( 'Close', 'bon' ),
	);

	wp_register_script('bon-person', get_template_directory_uri() . '/inc/blocks/person/index.js', array( 'wp-blocks', 'react', 'wp-i18n', 'wp-block-editor' ) );
	wp_register_script('bon-person-inserter',get_template_directory_uri() . '/inc/blocks/person-inserter/index.js', array( 'wp-blocks', 'react', 'wp-i18n', 'wp-block-editor' )	);


	wp_register_script( 'smartbox-js', get_template_directory_uri() . '/js/smart-box-composer.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('smartbox-js');

	wp_register_script( 'smartpanel-js', get_template_directory_uri() . '/js/smart-panel-composer.js', array('jquery'), _S_VERSION, true);
	wp_enqueue_script('smartpanel-js');

	wp_enqueue_style( 'bon-admin-css', get_template_directory_uri() . '/css/bon-admin.css', array(), _S_VERSION);

	wp_localize_script('smartbox-js', 'phpStrings', $translation_array);
	wp_enqueue_media();
	wp_enqueue_editor();
	if ( 'nav-menus.php' === $hook ) {
		wp_register_script( 'bon-admin-js', get_template_directory_uri() . '/js/bon-admin.js', array('jquery'), _S_VERSION, true);
		wp_enqueue_script('bon-admin-js');
		wp_localize_script( 'bon-admin-js', 'phpStrings', $translation_array );
	}

}
add_action('admin_enqueue_scripts', 'bon_admin_scripts');


/** Localize Gutenberg blocks scripts.
 *  ATTENTION!!!! Localization JSON files must be located in wp-content/languages/themes/
 * @return void
 */
function bon_blocks_scripts_translations() {
	$xxx[0] = wp_set_script_translations( 'bon-person', 'bon' , get_template_directory() . '/languages/');
	$xxx[1] = wp_set_script_translations( 'bon-person-inserter', 'bon', get_template_directory() . '/languages/'  );
}
add_action('admin_enqueue_scripts', 'bon_blocks_scripts_translations');

/** Copies block translations to default WordPress languages directory on theme activation.
 * @return void
 */
function bon_install_language_files () {
	$wp_theme_languages_path = WP_LANG_DIR . '/themes/';
	$bon_languages_path = get_template_directory(). '/languages/';
	$bon_lang_files = scandir($bon_languages_path);
	try {
		foreach ( $bon_lang_files as $file ) {
			if ( 'json' === pathinfo( $file, PATHINFO_EXTENSION ) ) {
				if ( ! copy( $bon_languages_path . $file, $wp_theme_languages_path . $file ) ) {
					throw new Exception( esc_html__( 'Couldn\'t copy theme language files.', 'bon' ) );
				}
			}
		}
		new Bon_Admin_Notice( esc_html__( 'BON UW Theme block translations successfully installed.' , 'bon'));
	}
	catch (Exception $e) {
		new Bon_Admin_Notice( $e->getMessage(), 'warning');
	}
}
add_action('after_switch_theme', 'bon_install_language_files');


/**
 *  Add custom functions to wp-ajax
 */
add_action('wp_ajax_bon_get_attachment_link', 'bon_get_attachment_link');
add_action('wp_ajax_bon_switch_news_category', 'bon_switch_news_category');
add_action('wp_ajax_nopriv_bon_switch_news_category', 'bon_switch_news_category');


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
 * Custom styles for core gutenberg blocks
 */
require get_template_directory() . '/inc/bon_core_block_styles.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Blocks allowed on edit screen
 * Disallowing use of person block which is reserved for Person post type
 */
add_filter('allowed_block_types_all', 'bon_person_allowed_block_types', 10, 2);
function bon_person_allowed_block_types( $allowed_block_types, $editor_context )
{
	if ( null !== $editor_context->post && 'person' === $editor_context->post->post_type ) {
		return array(
			null,
		);
	} else {
		$disallowed_blocks = array(
			'bon/bon-persons',
		);
		if ( ! is_array( $allowed_block_types ) || empty( $allowed_block_types ) ) {
			$registered_blocks   = WP_Block_Type_Registry::get_instance()->get_all_registered();
			$allowed_block_types = array_keys( $registered_blocks );
		}
		$filtered_blocks = array();
		foreach ( $allowed_block_types as $block ) {
			if ( ! in_array( $block, $disallowed_blocks, true ) ) {
				$filtered_blocks[] = $block;
			}
		}
		return $filtered_blocks;
	}
}

/**
 *********************************************
 * Custom theme functions and includes
 */
require get_template_directory() . '/inc/accessibility.php'; // accessibility panel
require get_template_directory() . '/inc/bon_widgets.php'; // theme widgets
require get_template_directory() . '/inc/bon_projects_post_type.php'; // project logotypes and texts to insert into pages and posts
require get_template_directory() . '/inc/bon_person_post_type.php'; // person cards
require get_template_directory() . '/inc/bon_promo_post_type.php'; //promo sections TODO:make dynamic section creation in customizer
require get_template_directory() . '/inc/bon_smart_panel_post_type.php'; //promo sections TODO:make dynamic section creation in customizer
require get_template_directory() . '/inc/bon_smart_box_section_post_type.php'; //promo sections TODO:make dynamic section creation in customizer

/**
 *  Components sections shortcodes
 */
require get_template_directory() . '/inc/shortcodes/bon_latest_posts.php'; // latest post section shortcode
require get_template_directory() . '/inc/shortcodes/bon_smart_boxes.php'; // smart box section shortcode
require get_template_directory() . '/inc/shortcodes/bon_smart_panels.php'; // smart panel section shortcode


/**
 * Admin theme functions
 */
if ( is_admin() ) require get_template_directory() . '/inc/bon_theme_functions.php';

///**
// *  Contact Form 7 fix for enum validation in CF7 version over 5.9
// */
//remove_action( 'wpcf7_swv_create_schema', 'wpcf7_swv_add_select_enum_rules', 20, 2 );

/**
 * Polylang - enabling translations for non-public Custom Post Types
 */
add_filter( 'pll_get_post_types', 'init_polylang_support', 10, 2 );

if ( ! function_exists( 'init_polylang_support' ) ) {
	function init_polylang_support( $post_types, $is_settings ) {
		$post_types['promo_section']    = 'promo_section';
		$post_types['dodatek']          = 'dodatek';
		$post_types['smartbox_section'] = 'smartbox_section';
		$post_types['smart_panel']      = 'smart_panel';

		return $post_types;
	}
}


/**
 *  Simple History support
 */
function check_some_other_plugin() {
	if ( is_admin() && is_plugin_active( 'simple-history/index.php' ) ) {
		$history_emails = get_option( 'simple_history_emails', get_option( 'admin_email' ) );
		add_filter( 'simple_history/stealth_mode_allowed_emails', function ( $history_emails ) {

			return $history_emails;
		} );
	}
}
add_action( 'admin_init', 'check_some_other_plugin' );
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
	$arrow = '<svg role="image" style="transform:rotate(-90deg)" width="60" height="60" viewBox="0 0 26.46 15.66" xmlns="http://www.w3.org/2000/svg"><path style="fill:var(--main);" d="m12.27 15.26c0.5293 0.5293 1.381 0.5293 1.911 0l11.88-11.88c0.5293-0.5293 0.5293-1.381 0-1.911l-1.075-1.075c-0.5293-0.5293-1.381-0.5293-1.911 0l-9.846 9.846-9.846-9.846c-0.5293-0.5293-1.381-0.5293-1.911-9.1e-7l-1.075 1.075c-0.5293 0.5293-0.5293 1.381 7.6e-7 1.911l10.8 10.8z" /></svg>';


	if (!is_front_page()) {
	// It is a navigation so setting proper region
		echo '<nav id="crumbs" class="container" aria-label="' . esc_html__('Breadcrumbs', 'bon') . '">';
		echo '<div class="breadcrumbs"><ul class="breadcrumb">';
	// Start the breadcrumb with a link to your homepage
        echo '<li><span class="breadcrumb-element">' . esc_html(__('You are here:', 'bon')) . ' </span>'.$arrow.'</li>';

	// Check if the current page is a category, an archive or a single page. If so show the category or archive name.
        if (is_category() || is_single() ){
			if (is_single() && 'post' === get_post_type()) {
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
					echo '<a class="breadcrumb-element" href="' . home_url( get_option( 'category_base') . '/' . $catslug . '/' ) . '">' . $catname . '</a>'.$arrow;
				} else {
					echo '<span class="breadcrumb-current breadcrumb-element">' . $catname . '</span>';
				}
				echo '</li>';
			}

        } elseif ( is_archive() || is_single() ){
            if ( is_day() ) {
				echo '<li><span class="breadcrumb-element">';
                printf( __( '%s', 'bon' ), get_the_date() );
				echo '</span>'.$arrow.'</li>';
            } elseif ( is_month() ) {
				echo '<li><span class="breadcrumb-element">';
                printf( __( '%s', 'bon' ), get_the_date( _x( 'F Y', 'monthly archives date format', 'bon' ) ) );
				echo '</span>'.$arrow.'</li>';
            } elseif ( is_year() ) {
				echo '<li><span class="breadcrumb-element">';
                printf( __( '%s', 'bon' ), get_the_date( _x( 'Y', 'yearly archives date format', 'bon' ) ) );
				echo '</span>'.$arrow.'</li>';
            }  elseif ( is_tag() ) {
				echo '<li><span class="breadcrumb-element">';
                echo __( 'Content tagged with', 'bon' );
				echo '</span>'.$arrow.'</li>';
				echo '<li><span class="breadcrumb-element">';
                printf( __( '"%s"', 'bon' ), get_queried_object()->name  );
				echo '</span></li>';
            } else {
				echo '<li><a class="breadcrumb-element" href="#">';
				post_type_archive_title();
                echo '</a>'.$arrow.'</li>';
            }

        }

	// If the current page is a single post, show its title with the separator
        if (is_single()) {
			echo '<li class="breadcrumb-current breadcrumb-element">';
            the_title();
			echo '</li>';
        }

		// If the current page is a single post, show its title with the separator
        if (is_search()) {
			echo '<li class="breadcrumb-current breadcrumb-element">';
            esc_html_e( 'Search results', 'bon');
			echo '</li>';
        }

	// If the current page is a static page, show its title.
        if (is_page()) {
			global $post;
			$current = $post;
			$html = array('<li class="breadcrumb-current breadcrumb-element">' . get_the_title(). '</li>');
			while ($current->post_parent > 0) {
				$parentid = $current->post_parent;
				$parent_title = get_the_title($parentid);
				$parent_url = get_permalink($parentid);
				$html[] = '<li><a class="breadcrumb-element" href="' . $parent_url . '">' . esc_html($parent_title) . '</a>'.$arrow.'</li>';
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
				echo '<li><a class="breadcrumb-element" href="#">';
                the_title();
				echo '</a>'.$arrow.'</li>';
                rewind_posts();
            }
        }
        echo '</ul></div></nav>';
    }
}

/**
 *  MAIN NAVIGATION customized for WCAG compliance
 */

 require get_template_directory(). '/inc/BON_Nav_Walker.php';



/**
 * String trimming. Replaces standard wp_trim_words which seems to be unreliable at the moment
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
		if (($maxchar === -1 && $words > $maxword) || ($maxchar >= 0 && $chars > $maxchar)) {
			if ( true ){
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

/**  AJAX Retrieving WP attachment link
 * @return void
 */
function bon_get_attachment_link() {
	$nonce = $_POST['nonce'] ?? '';

	if (
		! current_user_can( 'edit_pages' )
		|| ! is_string( $nonce )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'bon_smartbox_media' )
	) {
		wp_send_json_error( null, 403 );
	}

	$raw_id = $_POST['attachmentID'] ?? '';
	$attachment_id = is_string( $raw_id ) ? absint( $raw_id ) : 0;

	if ( $attachment_id < 1 || 'attachment' !== get_post_type( $attachment_id ) ) {
		wp_send_json_error( null, 404 );
	}

	if ( ! current_user_can( 'read_post', $attachment_id ) ) {
		wp_send_json_error( null, 403 );
	}

	$link = wp_get_attachment_image_url( $attachment_id, 'full' );
	if ( ! $link ) {
		wp_send_json_error( null, 404 );
	}

	wp_send_json_success( array( 'link' => $link ) );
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
 *  hides the "Pages" string for vision users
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

/** Filters posts pagination
 * @return array
 */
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


/** EVENTS post
 *  Adds event functionality for standard "post" post type
 */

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

/**
 * Scheduling daily search for expired Events
 */
if ( ! wp_next_scheduled( 'bon_expired_events_cleanup' ) ) {
	wp_schedule_event( strtotime('00:00:00'), 'daily', 'bon_expired_events_cleanup' );
}
add_action( 'bon_expired_events_cleanup', 'bon_events_cleanup' );

/**
 * Search for expired Events and trash them without mercy.
 */
function bon_events_cleanup() {
	global $post;

	$now = current_datetime();
	$search_args = array(
		'post_type' => 'post',
		'posts_per_page' => -1,
		'post_status' => 'publish',
		'meta_query' => array(
			array(
			'key' => 'event_post',
			'value' => '1',
			'compare' => '='
			),
		),
	);

	$events = new WP_Query($search_args);
	if ( $events->have_posts() ) {
		$draft_expired = ( get_option( 'event_expiring', '0' ) === '1' );
		while ( $events->have_posts() ) {
			$events->the_post();
			if ( 1 !== get_post_meta( $post->ID, 'event_post', true ) ) {
				continue;
			}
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

/** Chcecks if page has any children pages
 * @param $post_ID
 *
 * @return bool
 */
function bon_page_has_children( $post_ID) {

	$children = get_pages('child_of='.$post_ID);
	if( count( $children ) > 0 ) {
		return true;
	}
	return false;
}

/**
 * Class to display admin notices.
 *  usage:
 *  new Bon_Admin_Notice( 'This is the last warning!', 'warning' );
 */
class Bon_Admin_Notice {
	private string $message;
	private string $type; // should be one of "warning", "success", "error", "info"

	public function __construct( string $message, string $type = 'info') {
		$this->message = $message;
		$this->type = $type;
		add_action( 'admin_notices', array( $this, 'bon_message_render' ) );
	}

	public function bon_message_render(): void {
		printf( '<div class="notice notice-' . $this->type . ' is-dismissible"><p>%s</p></div>', esc_html( $this->message ) );
	}
}



/** DEBUG - TODO  - Remove before publish. Or not.
 * Requires constants WP_DEBUG and WP_DEBUG_LOG set to "true"
 * Standard debug.log is located in wp-content folder
 * copy commented code below and replace the var_dump($k) with
 * anything you need to be logged in.
 */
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
