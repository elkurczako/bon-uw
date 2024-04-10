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
	define( '_S_VERSION', '1.0.0' );
}

if ( ! function_exists( 'bon_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function bon_setup() {
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on bon, use a find and replace
		 * to change 'bon' to the name of your theme in all the template files.
		 */
		load_theme_textdomain( 'bon', get_template_directory() . '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support( 'title-tag' );

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support( 'post-thumbnails' );

		// Dwa wp_nav_menu() w header i footer.
		register_nav_menus(
			array(
				'menu-glowne' => esc_html__( 'Primary', 'bon' ),
				'menu-dolne'  => esc_html__( 'Bottom' , 'bon'),
			)
		);

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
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

		// Set up the WordPress core custom background feature.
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

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 500,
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
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function bon_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'bon_content_width', 640 );
}
add_action( 'after_setup_theme', 'bon_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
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
			'name'          => esc_html__( 'Footer', 'bon' ),
			'id'            => 'footer-1',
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
	wp_enqueue_style( 'bon-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'bon-style', 'rtl', 'replace' );
	
	
	wp_enqueue_script( 'bon-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
	wp_enqueue_script( 'bon-main', get_template_directory_uri() . '/js/bon.js', array(), _S_VERSION, true );
	$translation_array = array( 'templateUrl' => get_stylesheet_directory_uri() );
	wp_localize_script( 'bon-main', 'object_name', $translation_array );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	$ndCookies = ["ndScheme1", "ndContrast"]; // ładowanie stylu dla trybu ciemnego
	$ndLinkIds = ["nd-colr-1", "nd-dark"];
	$ndLinkHrefs = [ "scheme1.css" , "scheme-dark.css"];
	if (isset($_COOKIE['ndContrast'])) {
		wp_enqueue_style('nd-dark', get_template_directory_uri() . '/css/scheme-dark.css',array(), null);
	} else {
		if (wp_style_is('nd-dark')) wp_dequeue_style('nd-dark');
	}				
}
add_action( 'wp_enqueue_scripts', 'bon_scripts' );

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
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}
/* nie pokazuję admin_bar subskrybentom */
add_action('after_setup_theme', 'remove_admin_bar');
function remove_admin_bar() {
	if (!current_user_can('administrator') && !is_admin()) {
		show_admin_bar(false);
	}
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

/* Własne logo i takie inne w standardowym wp-login *****************************/
function bon_login_logo() { ?>
    <style type="text/css">
        #login h1 a, .login h1 a {
			background-image: none;
			font-size: 1.9em;
			font-weight: 700;
			width: auto;
			text-indent: initial;
			color: #093d66;
			background: -webkit-gradient(linear, left top, right top, from(#4287bd), to(#093d66));
			background: linear-gradient(to right, #4287bd, #093d66);
			background-clip: border-box;
			-webkit-background-clip: text;
			-webkit-text-fill-color: transparent;
		}
    </style>
<?php }
add_action( 'login_enqueue_scripts', 'bon_login_logo' );


/*logo link wp-login */
function bon_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'bon_login_logo_url' );

function bon_login_logo_url_title() {
    return get_bloginfo( 'name' ); //nazwa witryny
}
add_filter( 'login_headertext', 'bon_login_logo_url_title' );

/* Własny URL logowania zwracany przez get_login_url */
function bon_custom_login_url( $login_url, $redirect, $force_reauth ){
    $login_url = site_url( '/logowanie/', 'login' );
    if ( ! empty( $redirect ) ) {
        $login_url = add_query_arg( 'redirect_to', urlencode( $redirect ), $login_url );
    }
    if ( $force_reauth ) {
        $login_url = add_query_arg( 'reauth', '1', $login_url );
    }
    return $login_url;
}
add_filter( 'login_url', 'bon_custom_login_url', 10, 3 );

/*przekierowanie po pomyślnym zalogowaniu 
* Admin do backendu, reszta do Home 
*/
function bon_login_redirect( $redirect_to, $request, $user ) {

    if ( isset( $user->roles ) && is_array( $user->roles ) ) {
        if ( in_array( 'administrator', $user->roles ) ) {
            return $redirect_to;
        } else {
            return home_url();
        }
    } else {
        return $redirect_to;
    }
}
add_filter( 'login_redirect', 'bon_login_redirect', 10, 3 );

/* przekierowanie po błędzie logowania na frontendzie */
add_action( 'wp_login_failed', 'bon_front_end_login_fail' );  // hook failed login
function bon_front_end_login_fail( $username ) {
   $referrer = $_SERVER['HTTP_REFERER'];  // where did the post submission come from?

   if ( !empty($referrer) && !strstr($referrer,'wp-login') && !strstr($referrer,'wp-admin') ) {   // if there's a valid referrer, and it's not the default log-in screen
	   wp_redirect( add_query_arg('login', 'failed', $referrer) ); // let's append some information (login=failed) to the URL for the theme to use
      exit;
   }
}

add_filter( 'authenticate', function( $user, $username, $password ) {
    // forcefully capture login failed to forcefully open wp_login_failed action, 
    // so that this event can be captured
    if ( empty( $username ) || empty( $password ) ) {
        do_action( 'wp_login_failed', $user );
    }
    return $user;
}, 99, 3 );


/*  przekierowanie po resecie hasła */
function bon_lost_password_redirect() {
	
    $confirm = ( isset($_GET['checkemail'] ) ? $_GET['checkemail'] : '' );
    if( $confirm ) {
		$konto_url = esc_url(home_url()) . "/logowanie";
        wp_redirect( add_query_arg('reset-link-sent','true', $konto_url ) ); // dodaję "reset-link-sent=true" do adresu
        exit;
    }
}
add_action('login_headerurl', 'bon_lost_password_redirect');

/* przekierowanie po ustawieniau nowego hasła */
function bon_new_password_redirect() {
	if (!is_admin()) {
	$konto_url = esc_url(home_url()) . "/logowanie";
    wp_redirect( add_query_arg('akcja','pwdreset',$konto_url )); 
    exit;
	}
}
add_action('after_password_reset', 'bon_new_password_redirect');


/*=============================================
=            BREADCRUMBS			            =
=============================================*/

//  to include in functions.php
function the_breadcrumb() {

    if (!is_front_page()) {
	// It is a navigation so setting proper region
		echo '<nav id="crumbs" aria-label="' . __('Breadcrumbs navigation', 'bon') . '">';
		echo '<div class="breadcrumbs"><ul class="breadcrumb">';
	// Start the breadcrumb with a link to your homepage
        echo '<li><a href="' . esc_url(home_url()) . '">' . esc_html(__('Home Page', 'bon')) . '</a></li>';
	
	// Check if the current page is a category, an archive or a single page. If so show the category or archive name.
        if (is_category() || is_single() ){
			echo '<li>';
          the_category();
			echo '</li>';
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
			$type = get_post_type();
			$post_type_obj = get_post_type_object( $type );
			
            $link = get_post_type_archive_link($type);
			echo '<li><a href="' . $link . '">'	. $post_type_obj->labels->name . '</a></li>';
			echo '<li><a href="#">';
            the_title();
			echo '</a></li>';
        }
	
	// If the current page is a static page, show its title.
        if (is_page()) {
			global $post;
			if ($post->post_parent > 0) {
				$parentid = $post->post_parent;
				$parent_title = get_the_title($parentid);
				$parent_url = get_permalink($parentid);
				echo '<li><a href="' . $parent_url . '">';
				echo esc_html($parent_title);
				echo '</a></li>';
			}
			echo '<li><a href="#">';
            echo the_title();
			echo '</a></li>';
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
/* Check if mandatory confirmation page with slug "logowanie" exists
*/
function bon_page_exists() {
	global $wpdb;
	$bon_page_exist = $wpdb->get_row( "SELECT post_name FROM {$wpdb->prefix}posts WHERE post_name = 'logowanie'", 'ARRAY_A' );
	// Check if the page already exists
	if(null !== $bon_page_exist) {
		$bonpage = get_page_by_path($bon_page_exist['post_name'], OBJECT, 'page');
		$page_status = $bonpage->post_status;
		if($page_status !== 'publish') {
			add_action( 'admin_notices', function () use ($page_status) {bon_not_publish_bon_page_notice($page_status);} );
		} else {
			return true;
		}
	} else {
		add_action( 'admin_notices', 'bon_no_bon_page_notice' );
	}
}
add_action('admin_init', 'bon_page_exists');

/* 
	Fires page creation if current admin page uri contains creation parameters
*/
function bon_check_page_create() {
	if (is_admin() && isset($_GET['bonpage']) && $_GET['bonpage'] === '1') bon_create_bon_page();
}
add_action( 'admin_init', 'bon_check_page_create');

/* Create front-end login  page 
   Only when page doesn't exist or its name was changed
   Required slug is "logowanie"
*/
function bon_create_bon_page() {
	$pagecheck = bon_page_exists(); //checking if still does not exist
	
	if (!$pagecheck) {
		$bon_page_title = __('Finalize Submit','bon');
		$bon_page = array (
			'post_title'	=> $bon_page_title,
			'post_name'		=> 'logowanie',
			'post_status'	=> 'publish',
			'post_author'	=> 1,
			'post_content'	=> '',
			'post_type'		=> 'page'
		   );
		   
		$bon_page_id = wp_insert_post($bon_page, true, true);
		$redirect_url = bon_get_current_admin_url();
		wp_redirect($redirect_url);
		exit;
		
	} else {
		add_action( 'admin_notices', function() {echo '<div class="error"><p>' . __('Front end login page with <strong>logowanie</strong> slug is already created!', 'bon') . '</p></div>';} ); 
	}
}

/* Returns current admin url without gazyllion of parameters - thanks to WooCommerce team
*/
function bon_get_current_admin_url() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$uri = preg_replace( '|^.*/wp-admin/|i', '', $uri );
	if ( ! $uri ) {
		return '';
	}
	return remove_query_arg( array( 'bonpage' ), admin_url( $uri ) ); // removing of page creation param
}
/* Admin notice when no opt-in page exists
*/
function bon_no_bon_page_notice(){
	global $wp;
	$bon_current_url = bon_get_current_admin_url();
	$actionurl = add_query_arg('bonpage', '1', $bon_current_url);
    ?><div class="error">
		<p><?php _e('Attention! For Clean-sirta theme to work properly you have to create page with <strong>logowanie/strong> slug! If the page does not exist, you will not be able to login to your site!', 'bon'); ?>
		<a class="page-title-action" href="<?php echo esc_url($actionurl); ?>"><?php _e('Create page now', 'bon'); ?></a></p>
	</div><?php
}

/* Admin notice when opt-in page exists but not published
*/
function bon_not_publish_bon_page_notice($status) {
	$bon_status = $status; //in case there is custom status
	switch($status) {
		case 'publish':
			$bon_status = _x('publish', 'WP post status', 'bon');
			break;
			case 'draft':
			$bon_status = _x('draft', 'WP post status', 'bon');
			break;
			case 'future':
			$bon_status = _x('future', 'WP post status', 'bon');
			break;
			case 'pending':
			$bon_status = _x('pending', 'WP post status', 'bon');
			break;
			case 'private':
			$bon_status = _x('private', 'WP post status', 'bon');
			break;
			case 'trash':
			$bon_status = _x('trash', 'WP post status', 'bon');
			break;
			case 'auto-draft':
			$bon_status = _x('auto-draft', 'WP post status', 'bon');
			break;
			case 'inherit':
			$bon_status = _x('inherit', 'WP post status', 'bon');
			break;
	}
	
	?><div class="error"><p><?php printf(__('Attention! For Clean-sirta theme to work properly the front-end login page with <strong>logowanie</strong> slug must be <strong>published</strong>. This page exists but has %s status.', 'bon'), $bon_status); ?></p></div><?php
}