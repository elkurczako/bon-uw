<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package bon
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="sidebar" class="widget-area">
	<?php dynamic_sidebar( 'sidebar-1' );

    $current_id = get_queried_object_id();
    if (is_category()) {
	    /* Polylang support */
	    if ( function_exists( 'pll_get_term' ) ) {
		    if (get_option('WPLANG') !== get_locale()) {
			    $current_id = pll_get_term($current_id);
		    }
	    }
	    $people_array = get_term_meta($current_id,'bon_people',true);
    } else {
	    /* Polylang support */
	    if ( function_exists( 'pll_get_post' ) ) {
		    if ( get_option( 'WPLANG' ) !== get_locale() ) {
			    $current_id = pll_get_post( $current_id );
		    }
	    }
	    $people_array = get_post_meta( $current_id, 'bon_people', true );
    }
    if ( ( is_single() || is_page() || is_category() )  && '' !== $people_array ) {
        $widget_title = ($people_array['title'] === '') ? esc_html__('Team Members', 'bon') : $people_array['title'];
        echo '<section class="widget widget_block">';
        echo '<h2 class="wp-block-heading" >'.$widget_title.'</h2>';
        foreach ($people_array['people'] as $person_id) {
            $person_post = get_post($person_id);
	        echo apply_filters( 'the_content', $person_post->post_content );
        }
        echo '</section>';
    }
    ?>
</aside><!-- #secondary -->
