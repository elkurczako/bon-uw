<?php
/*
 * Smart-Box section template
 *
 */

$enabled = get_theme_mod('enable_home_smart_box', '1');
$narrow = get_theme_mod('home_smart_box_layout') ? 'narrow-section' : '';
if (is_front_page() && !$enabled ) return;
?>
<section class="smart-boxes <?php echo $narrow; ?>">
	<?php
	$smart_box_section = get_theme_mod('home_smart_box', '');
	if ($smart_box_section) {
		/* Polylang support */
		if (get_option('WPLANG') !== get_locale()) {
			if ( function_exists( 'pll_get_post' ) ) {
				$translation = pll_get_post($smart_box_section);
				if ($translation > 0 ) $smart_box_section = $translation;
			}
		}
		$section_config = get_post(intval($smart_box_section));
        echo '<h2 class="section-title">' . $section_config->post_title . '</h2><div class="smart-box-section">';
        $smart_box_array = json_decode($section_config->post_content);
        if ( 0 < count($smart_box_array)) {
            foreach ($smart_box_array as $box) {
                echo '<a class="smart-box" href="'.$box->link.'">';
                echo '<div class="smart-box-image">'.wp_get_attachment_image($box->image, 'medium'). '</div>';
                echo '<div class="smart-box-title">' . $box->title . '</div>';
                echo '</a>';
            }
        }

	} else {
		echo '<h2>' . esc_html__('No Smart Boxes section set', 'bon') . '</h2>';
		echo '<p>' . esc_html__('Create at least one Smart Boxes section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
	}
    echo '</div>';
	?>
</section>
