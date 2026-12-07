<?php
add_shortcode('smart_panel', 'prepare_smart_panel');

function prepare_smart_panel( $atts ) {
	global $post;
	$atts = shortcode_atts(
		array(
			'panel_id' => 0 //post ID of smart panel section
		),
		$atts,
		"smart_panel"
	);
	$smart_panel = absint( $atts['panel_id'] );
	$content_width = '';
	$layout = array( 'content_width' => '' );

	if ( $smart_panel > 0 && absint( get_theme_mod( 'home_smart_panel' ) ) === $smart_panel ) {
		$layout = bon_section_layout( 'home_smart_panel_layout' );

		if ( is_front_page() ) {
			$content_width = $layout['content_width'];
		}
	}

	if (
		$smart_panel > 0
		&& get_option( 'WPLANG' ) !== get_locale()
		&& function_exists( 'pll_get_post' )
	) {
		$translation = absint( pll_get_post( $smart_panel ) );

		if ( $translation > 0 ) {
			$smart_panel = $translation;
		}
	}


	$panel = '<h2>' . esc_html__('No Smart Panel section set', 'bon') . '</h2>';
	$panel .= '<p>' . esc_html__('Create at least one Smart Panel section in WordPress Admin, Choose which one to display here in Customize menu. ', 'bon') . '</p>';

	if ( $smart_panel > 0 ) {
		$configuration_post = get_post( $smart_panel );

		if (
			! $configuration_post
			|| 'smart_panel' !== $configuration_post->post_type
			|| 'publish' !== $configuration_post->post_status
			|| '' !== $configuration_post->post_password
		) {
			return $panel;
		}

		$configuration = bon_get_smart_panel_config( $smart_panel );

		if ( empty( $configuration ) ) {
			return $panel;
		}

		$tab_count = count( $configuration );
		$slider_mode = get_post_meta($smart_panel, 'slider_mode', true);
		$tab_no = 1;


		$panel = '<div class="smart-panel-wrapper ">';
		if ( get_edit_post_link($smart_panel) ) {
			$component = ($slider_mode) ? esc_html__("Slider", 'bon') : esc_html__("Smart Panel", 'bon');
			ob_start();
			edit_post_link(
				sprintf(
					wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Edit %1$s <span class="screen-reader-text">%2$s</span>', 'bon' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					), $component,
					wp_kses_post( get_the_title($smart_panel) )
				),
				'',
				'',
				$smart_panel
			);
			$post_link = ob_get_contents();
			ob_end_clean();
			$panel .= $post_link;
		}
		/*
		 * SLIDER
		 */
		if ( $slider_mode) {
			$panel .= '<div id="slider-' . $smart_panel . '" class="smart-panel-slider">';


			$panel .= '<div class="slides-viewport">';
			while ( $tab_no <= $tab_count ) {
				foreach ( $configuration as $tab => $tabpanel ) {
					$panel_content = wp_kses_post( $tabpanel['content'] );
					$panel_content = wpautop( $panel_content );
					$panel_content = do_shortcode( $panel_content );
					$tabpanel_image = ( isset( $tabpanel['image'] ) && $tabpanel['image'] > 0 ) ? wp_get_attachment_image_url( $tabpanel['image'], 'full' ) : "";
					$current = ( $tab_no <= 1 ) ? 'active' : '';
					$panel          .= '<div id="slide-' . $tab_no . '-' . $smart_panel . '" class="slide-wrapper ' . $current . '" >';
					$panel          .= '<div class="tabpanel-content">' . $panel_content . '</div>';
					$panel          .= '<div class="tabpanel-image" style="background-image:url(' . $tabpanel_image . ');"></div>';
					$panel          .= '</div>';
					$tab_no ++;
				}
			}
			$panel .= '</div>';
			if ($tab_count > 1) {
				$tab_no = 1;
				$panel  .= '<div id="slider-nav-' . $smart_panel . '" class="slider-nav" role="navigation" aria-label="' . esc_html__( 'Slider navigation', 'bon' ) . '">';
				while ( $tab_no <= $tab_count ) {
					foreach ( $configuration as $tab => $tabpanel ) {
						$current = ( $tab_no <= 1 ) ? 'true' : 'false';
						$panel   .= '<a href="#slide-' . $tab_no . '-' . $smart_panel . '" id="slide-link-' . $tab_no . '-' . $smart_panel . '" class="slide-nav-link" aria-controls="slide-' . $tab_no . '-' . $smart_panel . '" aria-current="' . $current . '">' . esc_html( $tab ) . '</a>';
						$tab_no ++;
					}
				}
				$panel .= '</div>';
			}
			$panel .= '</div>';

		} else {
			/*
			 * TABPANEL
			 */
			$xcxcx = $layout['content_width'];
			$panel .= '<div id="tablist-' . $smart_panel . '" class="smart-panel ' . $content_width . ' ' . $xcxcx.'">';
			$panel .= '<div id="bon-tabs-' . $smart_panel . '" role="tablist" aria-label="' . esc_attr( get_the_title( $smart_panel ) ) . '" aria-orientation="horizontal">';

			while ( $tab_no <= $tab_count ) {
				foreach ( $configuration as $tab => $tabpanel ) {
					$selected = ( $tab_no <= 1 ) ? 'true' : 'false';
					$panel    .= '<a href="#tabpanel-' . $tab_no . '-' . $smart_panel . '" id="tab-' . $tab_no . '-' . $smart_panel . '" class="tab" role="tab" aria-controls="tabpanel-' . $tab_no . '-' . $smart_panel . '" aria-selected="' . $selected . '">' . esc_html ($tab ) . '</a>';
					$tab_no ++;
				}
			}
			$panel .= '</div><div class="tabpanels-wrap">';
			$tab_no = 1;
			while ( $tab_no <= $tab_count ) {
				foreach ( $configuration as $tab => $tabpanel ) {
					$panel_content = wp_kses_post( $tabpanel['content'] );
					$panel_content = wpautop( $panel_content );
					$panel_content = do_shortcode( $panel_content );
					$tabpanel_image = ( isset( $tabpanel['image'] ) && $tabpanel['image'] > 0 ) ? wp_get_attachment_image_url( $tabpanel['image'], 'full' ) : false;
					$tabpanel_content_width = ( $tabpanel_image ) ? '' : "full-width";
					$panel          .= '<div id="tabpanel-' . $tab_no . '-' . $smart_panel . '" class="tabpanel" role="tabpanel" aria-labelledby="tab-' . $tab_no . '-' . $smart_panel . '">';
					$panel          .= '<div class="tabpanel-content ' . $tabpanel_content_width . '">' . $panel_content . '</div>';
					if ( $tabpanel_image ) $panel .= '<div class="tabpanel-image" style="background-image:url(' . $tabpanel_image . ');"></div>';
					$panel          .= '</div>';
					$tab_no ++;
				}
			}
			$panel .= '</div></div>';
		}

		$panel .= '</div>';
	}

	return $panel;
}