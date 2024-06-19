<?php
/*/theme colors
	*/
//$wp_customize->remove_section( 'colors' ); //removing core colors section
$wp_customize->get_section('colors')->title = __( 'Theme color settings', 'bon' );
$wp_customize->get_section('colors')->description = __( 'Additional visual customization for the theme. Carefully choose the color set to meet ', 'bon' ) . ' <a href="https://www.w3.org/TR/WCAG21/#contrast-minimum" target="_blank">' .  __( 'WCAG Success Criterion 1.4.3 – Contrast (Minimum) (Level AA) ', 'bon' );
//$wp_customize->add_section( 'colors' , array(
//	'title'			=> __( 'Theme color settings', 'bon' ),
//	'description'	=> __( 'Additional visual customization for the theme. Carefully choose the color set to meet ', 'bon' ) . '<a href="https://www.w3.org/TR/WCAG21/#contrast-minimum" target="_blank">' .  __( 'WCAG Success Criterion 1.4.3 – Contrast (Minimum) (Level AA) ', 'bon' ) . '</a>' ,
//	'priority'		=> 30,
//	'capability' => 'edit_theme_options',
//) );
$wp_customize->add_setting( 'normal_text_color' , array(
	'type'		=> 'theme_mod',
	'default'	=> '#24292d',
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'normal_text_color',
	array(
		'label'    => __( 'Text Color', 'bon' ),
		'description'	=> __( 'Content text color ', 'bon' ),
		'section'  => 'colors',
		'settings' => 'normal_text_color',
	)
));
$wp_customize->add_setting( 'normal_main_color' , array(
	'type'		=> 'theme_mod',
	'default'	=> '#103a60',
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'normal_main_color',
	array(
		'label'    => __( 'Main Color', 'bon' ),
		'description'	=> __( 'Color used in menu, buttons ', 'bon' ),
		'section'  => 'colors',
		'settings' => 'normal_main_color',
	)
));
$wp_customize->add_setting( 'normal_accent_color' , array(
	'type'		=> 'theme_mod',
	'default'	=> '#1f71b1',
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'normal_accent_color',
	array(
		'label'    => __( 'Accent Color', 'bon' ),
		'description'	=> __( 'Color used for headings, links, icons, button borders etc. ', 'bon' ),
		'section'  => 'colors',
		'settings' => 'normal_accent_color',
	)
));
$wp_customize->add_setting( 'normal_light_color' , array(
	'type'		=> 'theme_mod',
	'default'	=> '#f2f2f2',
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'normal_light_color',
	array(
		'label'    => __( 'Light Color', 'bon' ),
		'description'	=> __( 'Color used for section and panel backgrounds ', 'bon' ),
		'section'  => 'colors',
		'settings' => 'normal_light_color',
	)
));

//$wp_customize->add_setting( 'normal_bgr_color' , array(
//	'type'		=> 'theme_mod',
//	'default'	=> '',
//	'transport'	=> 'refresh',
//) );
$wp_customize->get_setting('background_color')->default = '';
$wp_customize->get_control('background_color')->description = __( 'Site background - default transparent ', 'bon' );
//$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'normal_bgr_color',
//	array(
//		'label'    => __( 'Background Color', 'bon' ),
//		'description'	=> __( 'Site background - default transpatrent ', 'bon' ),
//		'section'  => 'colors',
//		'settings' => 'normal_bgr_color',
//	)
//));

/*end colors
*/