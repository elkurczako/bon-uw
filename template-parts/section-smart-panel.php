<?php
/*
 * Smart Panel section template
 *
 */

$enabled = get_theme_mod('enable_home_smart_panel', '1');
if (is_front_page() && !$enabled ) return;
?>
<div class="smart-panel-section container">
	<?php
	$smart_panel = get_theme_mod('home_smart_panel', '');
	if ($smart_panel) {
		$configuration =  get_the_content( '', false, $smart_panel );
	if ( $configuration ) {
		$configuration = unserialize( $configuration );
		$tab_count     = count( $configuration );
	} else {
		$configuration = array( "" => "");
		$tab_count = 1;
	}

    echo '<div id="tablist-'.$smart_panel.'" role="tablist" class="smart-panel" aria-label="' . get_the_title($smart_panel) . '" aria-orientation="horizontal">';
		echo '<div id="tab-list-'.$smart_panel.'">';
		$tab_no = 1;
		while ($tab_no <= $tab_count) {
			foreach ( $configuration as $tab => $tabpanel ) {
				echo '<a href="#tabpanel-'.$tab_no.'-'.$smart_panel.'" id="tab-'.$tab_no.'-'.$smart_panel.'" class="tab" role="tab" aria-controls="tabpanel-'.$tab_no.'-'.$smart_panel.'" aria-selected="false">'.$tab.'</a>';
				$tab_no++;
			}
		}
		echo '</div>';
		$tab_no = 1;
		while ($tab_no <= $tab_count) {
			foreach ( $configuration as $tab => $tabpanel ) {
				echo '<div id="tabpanel-'.$tab_no.'-'.$smart_panel.'" class="tabpanel" role="tabpanel" aria-labelledby="tab-'.$tab_no.'-'.$smart_panel.'">';
				echo wpautop($tabpanel);
				echo '</div>';
				$tab_no++;
			}
		}
    echo '</div>';
	} else {
		echo '<h2>' . esc_html__('No Smart Panel section set', 'bon') . '</h2>';
		echo '<p>' . esc_html__('Create at least one Smart Panel section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';
	}
	?>
</div>
