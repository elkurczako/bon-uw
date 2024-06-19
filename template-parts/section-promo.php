<?php
/*
 * Promo section template
 *
 */

$enabled = get_theme_mod('enable_home_promo', '1');
if (is_front_page() && !$enabled ) return;
?>
<div class="promo container">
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
    } else {
        echo '<h2>' . esc_html__('No promotional section set', 'bon') . '</h2>';
        echo '<p>' . esc_html__('Create at least one promotional section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
    }
    ?>
</div>
