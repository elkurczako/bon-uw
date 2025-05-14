<?php
add_shortcode('smart_boxes', 'prepare_smart_boxes');

function prepare_smart_boxes( $atts ) {
	$atts = shortcode_atts(
		array(
		'box_id' => 0, //post ID of smart box section
		'width' => '' //content width
	),
		$atts,
		"smart_boxes"
	);
	$smart_boxes_section = '<h2>' . esc_html__( 'Smart Boxes Section with given ID not found', 'bon' ) . '</h2>';
	$smart_boxes_section .= '<p>' . esc_html__('Create at least one Smart Boxes section in WordPress Admin, Choose which one to display here in shortcode or block or Customizer screen. The shortcode should contain "box_id" argument, like: "[smart_boxes box_id=POST_ID]".', 'bon') . '</p>';
	$box_id = $atts['box_id'];

	if ( intval( $box_id ) > 0 ) {
		/* Polylang support */
		if ( get_option('WPLANG') !== get_locale() ) {
			if ( function_exists( 'pll_get_post' ) ) {
				$translation = pll_get_post($box_id);
				if ($translation > 0 ) $box_id = $translation;
			}
		}
		$section_config = get_post( intval( $box_id ) );
		if ( $section_config !== null ) {
			$smart_boxes_section = '<div class="smart-box-section ' . $atts['width'] . '"><h2 class="section-title">' . $section_config->post_title . '</h2>';
			$smart_box_array     = json_decode( $section_config->post_content );
			if ( 0 < count( $smart_box_array ) ) {
				$counter = 0;
				foreach ( $smart_box_array as $box ) {
					$counter++;
					$mimeType = mime_content_type( get_attached_file( $box->image ) );
					if ( preg_match("/SVG/i", $mimeType) ) {
						$svg_file = file_get_contents(get_attached_file( $box->image ));
						$find_string = '<svg';
						$position = strpos($svg_file, $find_string);

						$box_image = substr($svg_file, $position);
						$box_image = substr_replace($box_image, '<svg role="presentation"', 0, 5);
					} else {
						$box_image = wp_get_attachment_image( $box->image, 'medium' );
					}

					$smart_boxes_section .= '<a class="smart-box" href="' . $box->link . '">';
					$smart_boxes_section .= '<div class="smart-box-image">' . $box_image . '</div>';
					$smart_boxes_section .= '<div class="smart-box-title"><span id="box-title-' . $counter . '">' . $box->title . '</span></div>';
					$smart_boxes_section .= '</a>';
				}
			}
			if ( !is_admin() && get_edit_post_link( $box_id ) ) {
				$smart_boxes_section .= get_edit_post_link(
					sprintf(
						wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
							__( 'Edit smart boxes <span class="screen-reader-text">%s</span>', 'bon' ),
							array(
								'span' => array(
									'class' => array(),
								),
							)
						),
						wp_kses_post( get_the_title( $box_id ) )
					),
					'',
					'',
					$box_id
				);
			}
			$smart_boxes_section .= '</div>';
		}
	}
	
	return $smart_boxes_section;
}
