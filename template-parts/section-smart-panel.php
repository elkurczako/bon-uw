<?php
/*
 * Smart Panel section template
 *
 */

$enabled = get_theme_mod('enable_home_smart_panel', 1);
if (is_front_page() && !$enabled ) return;

$smart_panel = get_theme_mod('home_smart_panel', 0);
if ( 0 == $smart_panel ) return;
$background = ( get_theme_mod('home_smart_panel_background') ) ? get_theme_mod('home_smart_panel_background') : '';
$slider_mode = (get_post_meta($smart_panel, 'slider_mode', true)) ? 'bon-slider' : '';
$layout = bon_section_layout('home_smart_panel_layout');
$section_width = $layout['section_width'];

if ($smart_panel) {
	echo '<section class="smart-panel-section ' . $section_width .' ' . $background . '">';
	if ( 'main-bgr' === $background ) echo '<div class="main-bgr-overlay"></div>';
    echo do_shortcode( '[smart_panel panel_id='.$smart_panel.']', );
	echo '</section>';
} else {
	$layout = bon_section_layout('home_smart_panel_layout');
	echo '<section class="smart-panel-section ' . $layout['section_width'] .'">';
	echo '<div class="smart-panel-wrapper ' . $layout['content_width'] . ' '. $slider_mode . '">';
    echo '<h2>' . esc_html__('No Smart Panel section set', 'bon') . '</h2>';
    echo '<p>' . esc_html__('Create at least one Smart Panel section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
	echo '</div></section>';
}

