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
	/**
	 *  Custom customizer classes
	 */

	require_once get_template_directory() . '/inc/bon_customizer_controls.php';

	/**
	 *  Theme colors section
	 */
	require_once get_template_directory() . '/inc/bon_customizer_colors.php';

	/**
	 *  Theme custom settings section
	 */
    require_once get_template_directory() . '/inc/bon_customizer_theme_settings.php';

	/**
	 *  Theme components panel
	 */
    require_once get_template_directory() . '/inc/bon_customizer_theme_components.php';

	/**
	 *  Controls in Title/tagline section
	 * ****************************************************************
	 */

	// meta description
	$wp_customize->add_setting('meta_description', array(
		'type'       => 'theme_mod',
		'default'    => '',
		'transport' => 'refresh',
		'sanitize_callback' => ''
	));
	$wp_customize->add_control(new WP_Customize_Control(
		$wp_customize,
		'meta_description_ext',
		array(
			'label'      => __('Meta Description', 'bon'),
			'description'	=> __( 'Short description of your site for search engines. Used on home page.', 'bon' ),
			'section'    => 'title_tagline',
			'settings'   => 'meta_description',
			'type'       => 'text',
			'priority'   => 8,
		)
	));
	// end meta description

// meta description other lang
	if ( function_exists('pll_current_language') ) {
		$wp_customize->add_setting( 'meta_description_lang', array(
			'type'              => 'theme_mod',
			'default'           => '',
			'transport'         => 'refresh',
			'sanitize_callback' => ''
		) );
		$wp_customize->add_control( new WP_Customize_Control(
			$wp_customize,
			'meta_description_lang_ext',
			array(
				'label'       => __( 'Meta Description for translations', 'bon' ),
				'description' => __( 'Used when language is other than default. Requires Polylang plugin installed and activated.', 'bon' ),
				'section'     => 'title_tagline',
				'settings'    => 'meta_description_lang',
				'type'        => 'text',
				'priority'    => 8,
			)
		) );
	}
	// end meta description other lang


	//custom logo image for dark color schemes
	$wp_customize->add_setting( 'custom_logo_inv' , array(
		'type'		=> 'theme_mod',
		'default'	=> '',
		'transport'	=> 'refresh',
	) );

	$wp_customize->add_control(new WP_Customize_Media_Control(
		$wp_customize,
		'custom_logo_inv_ext',
		array(
			'label'		=> __( 'Logo for dark color schemes:', 'bon' ),
			'description'	=> __( 'Optional. Should be an image prepared for dark background.', 'bon' ),
			'section'	=> 'title_tagline',
			'settings'  => 'custom_logo_inv',
			'mime_type' => 'image',
			'priority'  => 9,
		) ) );
	//end additional logo image

	//Polylang support. Only if Polylang installed and activated
	if ( function_exists('pll_current_language') ) {

		//custom logo image for secondary languages
		$wp_customize->add_setting( 'custom_logo_lang', array(
			'type'      => 'theme_mod',
			'default'   => '',
			'transport' => 'refresh',
		) );

		$wp_customize->add_control( new WP_Customize_Media_Control(
			$wp_customize,
			'custom_logo_lang_ext',
			array(
				'label'       => __( 'Logo for secondary site language:', 'bon' ),
				'description' => __( 'Optional. Can contain text in other language.', 'bon' ),
				'section'     => 'title_tagline',
				'settings'    => 'custom_logo_lang',
				'mime_type'   => 'image',
				'priority'    => 9,
			) ) );
		//end  logo image for secondary languages


		////custom logo image for secondary languages for dark shemes
		$wp_customize->add_setting( 'custom_logo_lang_inv' , array(
			'type'		=> 'theme_mod',
			'default'	=> '',
			'transport'	=> 'refresh',
		) );

		$wp_customize->add_control(new WP_Customize_Media_Control(
			$wp_customize,
			'custom_logo_lang_inv_ext',
			array(
				'label'		=> __( 'Logo for secondary site language:', 'bon' ),
				'description'	=> __( 'Optional. Can contain text in other language for dark color schemes.', 'bon' ),
				'section'	=> 'title_tagline',
				'settings'  => 'custom_logo_lang_inv',
				'mime_type' => 'image',
				'priority'  => 9,
			) ) );
		//end  logo image for secondary languages for dark shemes
	} // end Polylang support.

	// organization
	$wp_customize->add_setting('schema_organization', array(
		'type'       => 'theme_mod',
		'default'    => '',
		'transport' => 'refresh',
		'sanitize_callback' => ''
	));
	$wp_customize->add_control(new WP_Customize_Control(
		$wp_customize,
		'schema_organization',
		array(
			'label'      => __('Organization Name', 'bon'),
			'description'	=> __( 'Used for schema markup. ', 'bon' ),
			'section'    => 'title_tagline',
			'settings'   => 'schema_organization',
			'type'       => 'text',
			'priority'   => 11,
		)
	));
	// end organization

	//additional logo image
	$wp_customize->add_setting( 'custom_logo_additional' , array(
		'type'		=> 'theme_mod',
		'default'	=> '',
		'transport'	=> 'refresh',
	) );

	$wp_customize->add_control(new WP_Customize_Media_Control(
		$wp_customize,
		'custom_logo_additional_ext',
		array(
			'label'		=> __( 'Additional header logo:', 'bon' ),
			'description'	=> __( 'Adds custom image near main logo in the header. ', 'bon' ),
			'section'	=> 'title_tagline',
			'settings'  => 'custom_logo_additional',
			'mime_type' => 'image',
		) ) );
	//end additional logo image
//custom logo image for dark color schemes
	$wp_customize->add_setting( 'custom_logo_additional_inv' , array(
		'type'		=> 'theme_mod',
		'default'	=> '',
		'transport'	=> 'refresh',
	) );

	$wp_customize->add_control(new WP_Customize_Media_Control(
		$wp_customize,
		'custom_logo_additional_inv_ext',
		array(
			'label'		=> __( 'Additional logo for dark color schemes:', 'bon' ),
			'description'	=> __( 'Optional. Should be an image prepared for dark background.', 'bon' ),
			'section'	=> 'title_tagline',
			'settings'  => 'custom_logo_additional_inv',
			'mime_type' => 'image',
		) ) );
	//end additional logo image
	// additional image link
	$wp_customize->add_setting('custom_logo_additional_link', array(
		'type'       => 'theme_mod',
		'default'    => '',
		'transport' => 'refresh',
		'sanitize_callback' => ''
	));
	$wp_customize->add_control(new WP_Customize_Control(
		$wp_customize,
		'custom_logo_additional_link',
		array(
			'label'      => __('Additional logo link:', 'bon'),
			'description'	=> __( 'You can leave this empty. Requires logo to be didplayed ', 'bon' ),
			'section'    => 'title_tagline',
			'settings'   => 'custom_logo_additional_link',
			'type'       => 'url',
		)
	));
	// end additional image link

	/**
	 *  GOOGLE tags section
	 * ******************************************************
	 */
	// Google Tags in HEAD
	$wp_customize->add_section( 'gtag_inserter' , array(
		'title'    => __('Code to be inserted in head/body','bon'),
		'capability' => 'edit_theme_options',
		'priority' => 40
	) );
	$wp_customize->add_setting( 'gtag_block', array(
		'default'           => '',
		'sanitize_callback' => 'clean_sanitize_code'
	) );
	$wp_customize->add_control( new WP_Customize_Control(
			$wp_customize,
			'gtag_text',
			array(
				'label'    => __( 'Custom Google code in HEAD', 'bon' ),
				'section'  => 'gtag_inserter',
				'settings' => 'gtag_block',
				'type'     => 'textarea'
			)
		)
	);
	// Google Tags in BODY
	$wp_customize->add_setting( 'gtag_body_block', array(
		'default'           => '',
		'sanitize_callback' => 'clean_sanitize_code'
	) );
	$wp_customize->add_control( new WP_Customize_Control(
			$wp_customize,
			'gtag_body_text',
			array(
				'label'    => __( 'Custom Google code in BODY', 'bon' ),
				'section'  => 'gtag_inserter',
				'settings' => 'gtag_body_block',
				'type'     => 'textarea'
			)
		)
	);
}
add_action( 'customize_register', 'bon_customize_register' );
// Sanitize text
function clean_sanitize_code( $text ) {
	return $text;
}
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

