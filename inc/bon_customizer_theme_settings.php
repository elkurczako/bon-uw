<?php

	/** custom theme settings
 *
 * */


$wp_customize->add_section( 'bon_theme' , array(
	'title'			=> __( 'General Theme Settings', 'bon' ),
	'description'	=> __( 'Additional visual customization for the theme. ', 'bon' ),
	'priority'		=> 20,
	'capability'    => 'edit_theme_options',
) );


//mourning mode
$wp_customize->add_setting( 'mourning_mode' , array(
	'type'		=> 'theme_mod',
	'default'	=> 0,
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'mourning_mode_ext',
	array(
		'label'		=> __( 'Mourning Style Active ', 'bon' ),
		'description'	=> __( 'Adds black ribbon and changes theme colors to grayscale.', 'bon' ),
		'section'	=> 'bon_theme',
		'type'		=> 'checkbox',
		'settings' => 'mourning_mode'
	) ) );


// Custom layout
$wp_customize->add_setting( 'home_layout' , array(
	'type'		=> 'theme_mod',
	'default'	=> '["content","smart-boxes","promo","latest","smart-panel"]',
	'transport'	=> 'refresh',
) );

$wp_customize->add_control(new BonLayout(
	$wp_customize,
	'home_layout_ext',
	array(
		'label'		=> __( 'Compose the home page layout:', 'bon' ),
		'description'	=> __( 'Drag and drop sections. ', 'bon' ),
		'section'	=> 'bon_theme',
		'settings' => 'home_layout',
		'type' => 'bon_layout',
	) ) );
//end Custom layout

//archive view
$wp_customize->add_setting( 'archive_view' , array(
	'type'		=> 'theme_mod',
	'default'	=> 'grid',
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'archive_view_ext',
	array(
	'label'		=> __( 'Default Archives display mode:', 'bon' ),
	'description'	=> __( 'Defines how to display archives to new users. ', 'bon' ),
	'section'	=> 'bon_theme',
	'type'		=> 'radio',
	'choices'	=> array(
		'list' => __('Posts list', 'bon'),
		'grid' => __('Posts grid', 'bon'),
		),
	'settings' => 'archive_view'
) ) );

//end archive view

//default image for posts thumbnails
$wp_customize->add_setting( 'default_thumbnail' , array(
	'type'		=> 'theme_mod',
	'default'	=> '',
	'transport'	=> 'refresh',
) );

$wp_customize->add_control(new WP_Customize_Media_Control(
	$wp_customize,
	'default_thumbnail_ext',
	array(
		'label'		=> __( 'Image for posts without post thumbnail', 'bon' ),
		'description'	=> __( 'Adds image to archive and search views. ', 'bon' ),
		'section'	=> 'bon_theme',
		'settings' => 'default_thumbnail',
		'mime_type' => 'image',
	) ) );
//end default image for posts thumbnails

//404 image
$wp_customize->add_setting( '404_image' , array(
	'type'		=> 'theme_mod',
	'default'	=> '',
	'transport'	=> 'refresh',
) );

$wp_customize->add_control(new WP_Customize_Media_Control(
	$wp_customize,
	'404_image_ext',
	array(
		'label'		=> __( 'Image for 404 error page:', 'bon' ),
		'description'	=> __( 'Adds custom image to 404 page content header. ', 'bon' ),
		'section'	=> 'bon_theme',
		'settings' => '404_image',
		'mime_type' => 'image',
	) ) );
//end 404 image

//accessibility panel style
$wp_customize->add_setting( 'accessibility_panel' , array(
	'type'		=> 'theme_mod',
	'default'	=> 'nice',
	'transport'	=> 'refresh',
) );
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'archive_view_ext',
	array(
		'label'		=> __( 'Accessibility panel style:', 'bon' ),
		'description'	=> __( 'Choose the panel icons. ', 'bon' ),
		'section'	=> 'bon_theme',
		'type'		=> 'radio',
		'choices'	=> array(
			'nice' => __('Modern style', 'bon'),
			'ugly' => __('Classic style', 'bon'),
		),
		'settings' => 'accessibility_panel'
	) ) );

//end accessibility panel style