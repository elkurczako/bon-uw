<?php

/**
 *  Customizer panel for theme components configurations
 */

$wp_customize->add_panel('bon_components_panel', array(
	'title'         => esc_html__( 'BON UW Theme Components', 'bon' ),
	'description'   => '<p>'. esc_html__( 'Settings like sections layout, section components configuration.', 'bon' ) . '</p>',
	'priority'      => 30,
) );

/*
 * Homepage content
 _____________________________________________________________*/
$wp_customize->add_section( 'home_section', array(
	'title'         => esc_html__( 'Homepage Content', 'bon' ),
	'description'   => '<p>'. esc_html__( 'Controls how content of the page set as homepage is displayed.', 'bon' ) . '</p>',
	'priority'      => 10,
	'panel'         => 'bon_components_panel',
));


$wp_customize->add_setting( 'home_content_layout', array(
	'type'      => 'theme_mod',
	'default'   => 'container',
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_content_layout_ext',
	array(
		'label'     => esc_html__( 'Layout Width', 'bon' ),
		'description' => esc_html__( 'Half content width, full content width  or fullscreen on wider screens.', 'bon' ),
		'section'   => 'home_section',
		'type'      => 'select',
		'choices'   => [ 'narrow-section' => esc_html__('Narrow', 'bon'), 'container' =>esc_html__('Content', 'bon'), 'full-width' => esc_html__('Fullscreen', 'bon')],
		'settings'  => 'home_content_layout',
	)
));

/*
 * Promo component
 _____________________________________________________________*/
$wp_customize->add_section( 'promo_section', array(
	'title'         => esc_html__( 'Promo sections', 'bon' ),
	'description'   => '<p>'. esc_html__( 'Promo sections are just posts for displaying within the content.', 'bon' ) . '</p>',
	'priority'      => 10,
	'panel'         => 'bon_components_panel',
));

/* Home promo */
$wp_customize->add_setting( 'enable_home_promo', array(
	'type'		=> 'theme_mod',
	'default'	=> 1,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'enable_home_promo_ext',
	array(
		'label'		=> esc_html__( 'Enable Promo section on home page', 'bon' ),
		'section'	=> 'promo_section',
		'type'		=> 'checkbox',
		'settings' => 'enable_home_promo'
	)
));

$wp_customize->add_setting( 'home_promo_title', array(
	'type'		=> 'theme_mod',
	'default'	=> 1,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_promo_title_ext',
	array(
		'label'		=> esc_html__( 'Display Promo block title', 'bon' ),
		'section'	=> 'promo_section',
		'type'		=> 'checkbox',
		'settings' => 'home_promo_title'
	)
));

$wp_customize->add_setting( 'home_promo', array(
	'type'		=> 'theme_mod',
	'default'	=> 0,
	'transport'	=> 'refresh',
));

$promos = array(0 => '--' . esc_html__( 'choose promo section', 'bon' ) . '--');
$found_promos = get_posts(array(
	'posts_per_page'    => -1,
	'post_type'         => 'promo_section'
));
foreach ($found_promos as $promo) {
	$promos[$promo->ID] = $promo->post_title;
}

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_promo_ext',
	array(
		'label'		=> esc_html__( 'Select home Promo section', 'bon' ),
		'section'	=> 'promo_section',
		'type'		=> 'select',
		'choices'	=> $promos,
		'settings' => 'home_promo'
	)
));
$wp_customize->add_setting( 'home_promo_layout', array(
		'type'      => 'theme_mod',
		'default'   => false,
		'transport' => 'refresh',
	));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_promo_layout_ext',
	array(
		'label'     => esc_html__( 'Layout Width', 'bon' ),
		'description' => esc_html__( 'Half content width, full content width  or fullscreen on wider screens.', 'bon' ),
		'section'   => 'promo_section',
		'type'      => 'select',
		'choices'   => [ 'narrow-section' => esc_html__('Narrow', 'bon'), 'container' =>esc_html__('Content', 'bon'), 'full-width' => esc_html__('Fullscreen', 'bon')],
		'settings'  => 'home_promo_layout',
	)
));
$wp_customize->add_setting( 'home_promo_background', array(
	'type'      => 'theme_mod',
	'default'   => 0,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_promo_background_ext',
	array(
		'label'     => esc_html__( 'Background Color', 'bon' ),
		'description' => esc_html__( 'Section background. Determines text color. Default is transparent. See actual colors in Theme colors section. Main color adds some decoration outside the content area. ', 'bon' ),
		'section'   => 'promo_section',
		'type'      => 'select',
		'choices'   => [ 0 => '--' . esc_html__('Default (transparent)', 'bon') . '--','white-bgr' => esc_html__('White', 'bon'), 'light-bgr' =>esc_html__('Light color ', 'bon'), 'accent-bgr' => esc_html__('Accent color', 'bon'), 'main-bgr' => esc_html__('Main color', 'bon')],
		'settings'  => 'home_promo_background',
	)
));

/* end home promo */
/* End Promo component */

/*
 * Smart Boxes component
 _______________________________________________________________________*/
$wp_customize->add_section( 'smart_box_section', array(
	'title'         => esc_html__( 'Smart Box sections', 'bon' ),
	'description'   => '<p>'. esc_html__( 'Smart-Box Section is a grid of links with short texts and images.', 'bon' ) . '</p>',
	'priority'      => 10,
	'panel'         => 'bon_components_panel',
));

/* Home smart box section */
$wp_customize->add_setting( 'enable_home_smart_box', array(
	'type'		=> 'theme_mod',
	'default'	=> 1,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'enable_home_smart_box_ext',
	array(
		'label'		=> esc_html__( 'Enable Smart-Box section on home page', 'bon' ),
		'section'	=> 'smart_box_section',
		'type'		=> 'checkbox',
		'settings' => 'enable_home_smart_box'
	)
));
$wp_customize->add_setting( 'home_smart_box', array(
	'type'		=> 'theme_mod',
	'default'	=> 0,
	'transport'	=> 'refresh',
));

$smartboxes = array(0 => '--' . esc_html__( 'choose Smart Box section', 'bon' ) . '--');
$found_smartboxes = get_posts(array(
	'posts_per_page'    => -1,
	'post_type'         => 'smartbox_section'
));
foreach ($found_smartboxes as $smartbox) {
	$smartboxes[$smartbox->ID] = $smartbox->post_title;
}

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_smart_box_ext',
	array(
		'label'		=> esc_html__( 'Select home Smart Box component', 'bon' ),
		'section'	=> 'smart_box_section',
		'type'		=> 'select',
		'choices'	=> $smartboxes,
		'settings' => 'home_smart_box'
	)
));

$wp_customize->add_setting( 'home_smart_box_layout', array(
	'type'      => 'theme_mod',
	'default'   => false,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_smart_box_layout_ext',
	array(
		'label'     => esc_html__( 'Layout Width', 'bon' ),
		'description' => esc_html__( 'Half content width, full content width  or fullscreen on wider screens.', 'bon' ),
		'section'   => 'smart_box_section',
		'type'      => 'select',
		'choices'   => [ 'narrow-section' => esc_html__('Narrow', 'bon'), 'container' =>esc_html__('Content', 'bon'), 'full-width' => esc_html__('Fullscreen', 'bon')],
		'settings'  => 'home_smart_box_layout',
	)
));

$wp_customize->add_setting( 'home_smart_box_background', array(
	'type'      => 'theme_mod',
	'default'   => 0,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_smart_box_background_ext',
	array(
		'label'     => esc_html__( 'Background Color', 'bon' ),
		'description' => esc_html__( 'Section background. Determines text color. Default is transparent. See actual colors in Theme colors section. Main color adds some decoration outside the content area. ', 'bon' ),
		'section'   => 'smart_box_section',
		'type'      => 'select',
		'choices'   => [ 0 => '--' . esc_html__('Default (transparent)', 'bon') . '--','white-bgr' => esc_html__('White', 'bon'), 'light-bgr' =>esc_html__('Light color ', 'bon'), 'accent-bgr' => esc_html__('Accent color', 'bon'), 'main-bgr' => esc_html__('Main color', 'bon')],
		'settings'  => 'home_smart_box_background',
	)
));





/* end home smart box section */
/* End smart box section component */

/*
 * Smart Panels component
 ____________________________________________________________*/
$wp_customize->add_section( 'smart_panel_section', array(
	'title'         => esc_html__( 'Smart Panels', 'bon' ),
	'description'   => '<p>'. esc_html__( 'Smart Panels are sections with tabbed interface. They are fully compliant with Accessibility Guidelines', 'bon' ) . '</p>',
	'priority'      => 10,
	'panel'         => 'bon_components_panel',
));

/* Home smart panels section */
$wp_customize->add_setting( 'enable_home_smart_panel', array(
	'type'		=> 'theme_mod',
	'default'	=> 1,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'enable_home_smart_panel_ext',
	array(
		'label'		=> esc_html__( 'Enable Smart Panels section on home page', 'bon' ),
		'section'	=> 'smart_panel_section',
		'type'		=> 'checkbox',
		'settings' => 'enable_home_smart_panel'
	)
));
$wp_customize->add_setting( 'home_smart_panel', array(
	'type'		=> 'theme_mod',
	'default'	=> 0,
	'transport'	=> 'refresh',
));

$smartpanels = array( 0 => '--' . esc_html__( 'choose Smart Panel', 'bon' ) . '--');
$found_smartpanels = get_posts(array(
	'posts_per_page'    => -1,
	'post_type'         => 'smart_panel'
));

foreach ($found_smartpanels as $smartpanel) {
	$smartpanels[$smartpanel->ID] = $smartpanel->post_title;
}

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_smart_panel_ext',
	array(
		'label'		=> esc_html__( 'Select home Smart Panel component', 'bon' ),
		'section'	=> 'smart_panel_section',
		'type'		=> 'select',
		'choices'	=> $smartpanels,
		'settings' => 'home_smart_panel'
	)
));

$wp_customize->add_setting( 'home_smart_panel_layout', array(
	'type'      => 'theme_mod',
	'default'   => false,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_smart_panel_layout_ext',
	array(
		'label'     => esc_html__( 'Layout Width', 'bon' ),
		'description' => esc_html__( 'Half content width, full content width  or fullscreen on wider screens.', 'bon' ),
		'section'   => 'smart_panel_section',
		'type'      => 'select',
		'choices'   => [ 'narrow-section' => esc_html__('Narrow', 'bon'), 'container' =>esc_html__('Content', 'bon'), 'full-width' => esc_html__('Fullscreen', 'bon')],
		'settings'  => 'home_smart_panel_layout',
	)
));

$wp_customize->add_setting( 'home_smart_panel_background', array(
	'type'      => 'theme_mod',
	'default'   => 0,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_smart_panel_background_ext',
	array(
		'label'     => esc_html__( 'Background Color', 'bon' ),
		'description' => esc_html__( 'Section background. Determines text color. Default is transparent. See actual colors in Theme colors section. Main color adds some decoration outside the content area. ', 'bon' ),
		'section'   => 'smart_panel_section',
		'type'      => 'select',
		'choices'   => [ 0 => '--' . esc_html__('Default (transparent)', 'bon') . '--','white-bgr' => esc_html__('White', 'bon'), 'light-bgr' =>esc_html__('Light color ', 'bon'), 'accent-bgr' => esc_html__('Accent color', 'bon'), 'main-bgr' => esc_html__('Main color', 'bon')],
		'settings'  => 'home_smart_panel_background',
	)
));

/* end home smart panels section */
/* End smart panels section component */

/*
 * News section
 __________________________________________________________________________*/
$wp_customize->add_section( 'news_section', array(
	'title'         => esc_html__( 'News Section', 'bon' ),
	'description'   => '<p>'. esc_html__( 'News section lets you display number of posts from selected categories.', 'bon' ) . '</p>',
	'priority'      => 10,
	'panel'         => 'bon_components_panel',
));

/* Home News section */
$wp_customize->add_setting( 'enable_home_news_section', array(
	'type'		=> 'theme_mod',
	'default'	=> 1,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_news_ext',
	array(
		'label'		=> esc_html__( 'Enable the News Section section on home page', 'bon' ),
		'section'	=> 'news_section',
		'type'		=> 'checkbox',
		'settings' => 'enable_home_news_section'
	)
));
$wp_customize->add_setting( 'home_news_section', array(
	'type'		=> 'theme_mod',
	'default'	=> 0,
	'transport'	=> 'refresh',
));

$categories = array(0 => '--' . esc_html__( 'choose categories', 'bon' ) . '--');
$found_categories = get_categories( array(
		'hide_empty' => false
));
foreach ($found_categories as $category) {
	$categories[$category->term_id] = $category->name;
}

$wp_customize->add_control( new MultiSelect(
	$wp_customize,
	'home_news_section_ext',
	array(
		'label'		=> esc_html__( 'Select post categories displayed in home page News section.', 'bon' ),
		'description' => esc_html__( 'You can select multiple categories by holding Ctrl+Space keys. Post category names will be displayed on hover over the post thumbnail.', 'bon' ),
		'section'	=> 'news_section',
		'type'		=> 'multiselect',
		'choices'	=> $categories,
		'settings' => 'home_news_section'
	)
));

$wp_customize->add_setting( 'home_news_count', array(
	'type'		=> 'theme_mod',
	'default'	=> 3,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_news_count_ext',
	array(
		'label'		=> esc_html__( 'Number of posts in home page News.', 'bon' ),
		'section'	=> 'news_section',
		'type'		=> 'number',
		'settings' => 'home_news_count'
	)
));
$wp_customize->add_setting( 'home_news_columns', array(
	'type'		=> 'theme_mod',
	'default'	=> 3,
	'transport'	=> 'refresh',
));
$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_news_columns_ext',
	array(
		'label'		=> esc_html__( 'Number of columns in grid view on home page.', 'bon' ),
		'section'	=> 'news_section',
		'type'		=> 'number',
		'settings' => 'home_news_columns'
	)
));
$wp_customize->add_setting( 'home_news_layout', array(
	'type'      => 'theme_mod',
	'default'   => false,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_news_layout_ext',
	array(
		'label'     => esc_html__( 'Layout Width', 'bon' ),
		'description' => esc_html__( 'Half content width, full content width  or fullscreen on wider screens.', 'bon' ),
		'section'   => 'news_section',
		'type'      => 'select',
		'choices'   => [ 'narrow-section' => esc_html__('Narrow', 'bon'), 'container' =>esc_html__('Content', 'bon'), 'full-width' => esc_html__('Fullscreen', 'bon')],
		'settings'  => 'home_news_layout',
	)
));
$wp_customize->add_setting( 'home_news_background', array(
	'type'      => 'theme_mod',
	'default'   => 0,
	'transport' => 'refresh',
));

$wp_customize->add_control( new WP_Customize_Control(
	$wp_customize,
	'home_news_background_ext',
	array(
		'label'     => esc_html__( 'Background Color', 'bon' ),
		'description' => esc_html__( 'Section background. Determines text color. Default is transparent. See actual colors in Theme colors section. Main color adds some decoration outside the content area. ', 'bon' ),
		'section'   => 'news_section',
		'type'      => 'select',
		'choices'   => [ 0 => '--' . esc_html__('Default (transparent)', 'bon') . '--','white-bgr' => esc_html__('White', 'bon'), 'light-bgr' =>esc_html__('Light color ', 'bon'), 'accent-bgr' => esc_html__('Accent color', 'bon'), 'main-bgr' => esc_html__('Main color', 'bon')],
		'settings'  => 'home_news_background',
	)
));
/* end home News section */
/* End News section component */

