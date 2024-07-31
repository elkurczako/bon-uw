<?php
/*
 * Latest posts section on Home Page
 *
 */
$enabled = get_theme_mod('enable_home_news_section', '1');
if (is_front_page() && !$enabled ) return;
echo do_shortcode('[latest_posts]');