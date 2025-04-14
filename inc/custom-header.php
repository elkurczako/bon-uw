<?php
/**
 * Sample implementation of the Custom Header feature
 * You can add an optional custom header image to header.php like so ...
	<?php the_header_image_tag(); ?>
 * @link https://developer.wordpress.org/themes/functionality/custom-headers/
 * @package bon
 */

/**
 * Set up the WordPress core custom header feature.
 *
 * @uses bon_header_style()
 */
function bon_custom_header_setup() {
	add_theme_support(
		'custom-header',
		apply_filters(
			'bon_custom_header_args',
			array(
				'default-image'      => '',
				'default-text-color' => '000000',
				'width'              => 1000,
				'height'             => 250,
				'flex-height'        => true,
				'wp-head-callback'   => 'bon_header_style',
			)
		)
	);
}
add_action( 'after_setup_theme', 'bon_custom_header_setup' );

if ( ! function_exists( 'bon_header_style' ) ) :
	/**
	 * Styles the header image and text displayed on the blog.
	 *
	 * @see bon_custom_header_setup().
	 */
	function bon_header_style() {
		$header_text_color = get_header_textcolor();

		/*
		 * If no custom options for text are set, let's bail.
		 * get_header_textcolor() options: Any hex value, 'blank' to hide text. Default: add_theme_support( 'custom-header' ).
		 */
		if ( get_theme_support( 'custom-header', 'default-text-color' ) === $header_text_color ) {
			return;
		}

		// If we get this far, we have custom styles. Let's do this.
		?>
		<style>
		<?php
		// Has the text been hidden?
		if ( ! display_header_text() ) :
			?>
			.site-title,
			.site-description {
				position: absolute;
				clip: rect(1px, 1px, 1px, 1px);
				}
			<?php
			// If the user has set a custom color for the text use that.
		else :
			?>
			.site-title a,
			.site-description {
				color: #<?php echo esc_attr( $header_text_color ); ?>;
			}
		<?php endif; ?>
		</style>
		<?php
	}
endif;

function bon_render_language_switcher() {

    if (function_exists('pll_the_languages')) {
        $langs = pll_the_languages(  array( 'raw' => 1 ) );
        $switcher_html = '';
        foreach ($langs as $lang) {
            if (!$lang['current_lang'] && !$lang['no_translation'] ) {
                $url = $lang['url'];
                $slug = $lang['slug'];
                $flag = '<img class="lang-flag" src="' . $lang['flag'] . '" alt="" />';
                $name = sprintf( esc_html__('%s language', 'bon'), $lang['name'] );
                $switcher_html .= sprintf(
                    '<a href="%s" class="button lang-item" target="_self">%s<span class="sr-only">%s</span>%s</a>',
                    esc_url( $url ),
                    $slug,
                    $name,
                    $flag
                    );
            }
        }
        echo '<div class="lang-top">';
        echo $switcher_html;
        echo '</div>';
    }
}