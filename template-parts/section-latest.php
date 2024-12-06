<?php
/*
 * Latest posts section on Home Page
 *
 */
$enabled = get_theme_mod('enable_home_news_section', '1');
$layout = bon_section_layout('home_news_layout');
$background = ( get_theme_mod('home_news_background') ) ? get_theme_mod('home_news_background') : '';
if (is_front_page() && !$enabled ) return;

echo '<section class="latest-posts ' . $layout['section_width'] . ' ' . $background . '">';
echo do_shortcode('[latest_posts]');
echo '</section>';