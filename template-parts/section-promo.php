<?php
/*
 * Promo section template
 *
 */

$enabled = get_theme_mod('enable_home_promo', '1');
$narrow = get_theme_mod('home_promo_layout') ? 'narrow-section' : '';
if (is_front_page() && !$enabled ) return;
?>
<section class="promo container <?php echo $narrow; ?>">
    <?php
    $promo = get_theme_mod('home_promo', '');
    if ($promo) {
	    /* Polylang support */
	    if (get_option('WPLANG') !== get_locale()) {
		    if ( function_exists( 'pll_get_post' ) ) {
			    $translation = pll_get_post($promo);
                if ($translation > 0 ) $promo = $translation;
	        }
	    }
	    echo get_the_content( '', false, $promo );
	    if ( get_edit_post_link($promo) ) {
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
				    wp_kses_post( get_the_title($promo) )
			    ),
                '',
                '',
                $promo
		    );
	    }
    } else {
        echo '<h2>' . esc_html__('No promotional section set', 'bon') . '</h2>';
        echo '<p>' . esc_html__('Create at least one promotional section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
    }
    ?>
</section>
