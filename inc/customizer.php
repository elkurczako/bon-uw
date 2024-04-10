<?php
/**
 * bon Theme Customizer
 *
 * @package bon
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function bon_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
	
	//menu layout
	$wp_customize->add_setting( 'menu_layout' , array(
		'type'		=> 'theme_mod',
		'default'	=> 'menu-horizontal',
		'transport'	=> 'refresh',
	) );
	$wp_customize->add_control( 'menu_layout', array(
        'label'		=> __( 'Main Menu Position:', 'bon' ),
		'description'	=> __( 'Defines where your main menu for the site will be displayed. ', 'bon' ),
        'section'	=> 'sirta_theme',
		'type'		=> 'radio',
		'choices'	=> array('menu-horizontal' => __('Horizontal - on bottom of header', 'bon'), 'menu-vertical' => __('Vertical - on the left sidebar', 'bon')),
    ) );
	$wp_customize->add_section( 'sirta_theme' , array(
		'title'			=> __( 'Sirta Clean theme settings', 'bon' ),
		'description'	=> __( 'Additional visual customization for the theme. ', 'bon' ),
		'priority'		=> 10,
		'capability' => 'edit_theme_options',
	) );
	//end menu layout
	//404 image
	$wp_customize->add_setting( '404_image' , array(
		'type'		=> 'theme_mod',
		'default'	=> '',
		'transport'	=> 'refresh',
	) );

	$wp_customize->add_control(new WP_Customize_Media_Control(
	$wp_customize,
	'404_image',
	array(
        'label'		=> __( 'Image for 404 error page:', 'bon' ),
		'description'	=> __( 'Adds custom image to 404 page content header. ', 'bon' ),
        'section'	=> 'sirta_theme',
		'mime_type' => 'image',
    ) ) );
	//end 404 image
	//archive view
	$wp_customize->add_setting( 'archive_view' , array(
		'type'		=> 'theme_mod',
		'default'	=> 'list-view',
		'transport'	=> 'refresh',
	) );
	$wp_customize->add_control( 'archive_view', array(
        'label'		=> __( 'Default Archives display mode:', 'bon' ),
		'description'	=> __( 'Defines how to display archives to new users. ', 'bon' ),
        'section'	=> 'sirta_theme',
		'type'		=> 'radio',
		'choices'	=> array('list-view' => __('List of posts', 'bon'), 'grid-view' => __('Grid of posts', 'bon')),
    ) );

	//end archive view
	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'bon_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'bon_customize_partial_blogdescription',
			)
		);
	}	
}
add_action( 'customize_register', 'bon_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function bon_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function bon_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function bon_customize_preview_js() {
	wp_enqueue_script( 'bon-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'bon_customize_preview_js' );
