<?php
/*
 * Promo section template
 *
 */

$enabled = get_theme_mod( 'enable_home_promo', '1' );
$layout = bon_section_layout( 'home_promo_layout' );
$background = ( get_theme_mod( 'home_promo_background' ) ) ? get_theme_mod( 'home_promo_background' ) : '';
if ( is_front_page() && !$enabled ) return;
echo '<section class="promo ' . $layout['section_width'] . ' ' . $background . '">';
if ( 'main-bgr' === $background ) echo '<div class="main-bgr-overlay"></div>';
	echo '<div class="' . $layout['content_width'] .'">';

    $promo = get_theme_mod( 'home_promo', '' );
    if ($promo) {
	    /* Polylang support */
	    if ( get_option('WPLANG' ) !== get_locale() ) {
		    if ( function_exists( 'pll_get_post' ) ) {
			    $translation = pll_get_post( $promo );
                if ( $translation > 0 ) $promo = $translation;
	        }
	    }
		$promo_post = get_post( $promo );
		if ( get_theme_mod( 'home_promo_title', true) ) {
			echo '<h2 class="section-title promo-title">' . $promo_post->post_title . '</h2>';
		}
		$promo_content = $promo_post->post_content;
	    $blocks = parse_blocks( $promo_content );
	    foreach ( $blocks as $block ) {
		    echo apply_filters( 'the_content', render_block( $block ) );
	    }
	echo '</div>';
	   // echo get_the_content( '', false, $promo );
	    if ( get_edit_post_link( $promo ) ) {
		    edit_post_link(
			    sprintf(
				    wp_kses(
				    /* translators: %s: Name of current post. Only visible to screen readers */
					    __( 'Edit promo <span class="screen-reader-text">%s</span>', 'bon' ),
					    array(
						    'span' => array(
							    'class' => array(),
						    ),
					    )
				    ),
				    wp_kses_post( get_the_title( $promo ) )
			    ),
                '',
                '',
                $promo
		    );
	    }
    } else {
        echo '<h2>' . esc_html__( 'No promotional section set', 'bon' ) . '</h2>';
        echo '<p>' . esc_html__( 'Create at least one promotional section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon' ) . '</p>';
    }
echo '</section>';
