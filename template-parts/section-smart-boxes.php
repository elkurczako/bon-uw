<?php
/*
 * Smart-Box section template
 *
 */

$enabled = get_theme_mod('enable_home_smart_box', '1');
$layout = bon_section_layout('home_smart_box_layout');
$background = ( get_theme_mod('home_smart_box_background') ) ? get_theme_mod('home_smart_box_background') : '';

if (is_front_page() && !$enabled ) return;

echo '<section class="smart-boxes ' . $layout['section_width'] . ' ' . $background . '">';
if ( 'main-bgr' === $background ) echo '<div class="main-bgr-overlay"></div>';
$smart_box_section = get_theme_mod('home_smart_box', '');
if ($smart_box_section) {
    echo do_shortcode( '[smart_boxes box_id=' . $smart_box_section . ' width=' . $layout['content_width'] . ']' );
} else {
    echo '<h2>' . esc_html__('No Smart Boxes section set', 'bon') . '</h2>';
    echo '<p>' . esc_html__('Create at least one Smart Boxes section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
}
echo '</section>';


