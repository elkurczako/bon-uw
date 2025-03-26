<?php
/* Custom styles for core WordPress blocks
 * package BON-UW theme
 */

add_action('init', 'bon_custom_block_styles');

/** Adds functionality to core WordPress blocks
 * @return void
 */
function bon_custom_block_styles() {
	/* Add excerpt support to pages	and persons */
	add_post_type_support( 'page', 'excerpt' );
	add_post_type_support( 'person', 'excerpt' );

	/* Custom block styles / variants */
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			array(
				'core/paragraph',
				'core/heading',
			),
			array(
				'name'         => 'info-highlight',
				'label'        => __( 'Add Info Icon', 'bon' ),
				'is_default'   => false,
				'inline_style' => ' .is-style-step1, 
									.is-style-step2, 
									.is-style-step3, 
									.is-style-step4, 
									.is-style-highlight, 
									.is-style-info-highlight {
									    position: relative;
									    list-style:none;
									    min-height: 2rem;
									    margin-left: 2.3rem !important;
									}
									li[class^="is-style-step"] {
										margin-left: initial !important;
										min-height: 3rem;
									}
									.is-layout-flex [class^="is-style-step"],
									.is-layout-flex [class="is-style-highlight"],
									.is-layout-flex [class^="is-style-info-highlight"] {
										margin: 0.5rem;
									}
									.is-style-step1::before,
									.is-style-step2::before,
									.is-style-step3::before,
									.is-style-step4::before,
									.is-style-info-highlight::before {
									    content: "";
									    display: block;
									    width: 2rem;
									    height: 2rem;
									    position: absolute;
									    left: -2.3rem;
                                        top: 0;
									    background-repeat: no-repeat;
									    background-size: contain;
									    margin-right: 1rem;
									    background-color: var(--accent, #1f71b1);
									    mask-position: center;
									    mask-size: contain;
									}
									.is-style-info-highlight::before { mask-image: url("' . get_template_directory_uri() . '/images/info-icon.svg");}
									.is-style-light-bgr div p:last-child {
										margin-bottom: 1rem;
									}',

				)
	);
		register_block_style(
			array(
				'core/paragraph',
				'core/list-item',
				'core/heading',
			),
			array(
				'name'         => 'step1',
				'label'        => __( 'Add Number 1', 'bon' ),
				'is_default'   => false,
				'inline_style' => '.is-style-step1::before {
									    mask-image: url("' . get_template_directory_uri() . '/images/step1-arrow.svg");
									}',
			)
		);
		register_block_style(
			array(
				'core/paragraph',
				'core/list-item',
				'core/heading',
			),
			array(
				'name'         => 'step2',
				'label'        => __( 'Add Number 2', 'bon' ),
				'is_default'   => false,
				'inline_style' => '.is-style-step2::before {
									    mask-image: url("' . get_template_directory_uri() . '/images/step2-arrow.svg");
									}',

			)
		);
		register_block_style(
			array(
				'core/paragraph',
				'core/list-item',
				'core/heading',
			),
			array(
				'name'         => 'step3',
				'label'        => __( 'Add Number 3', 'bon' ),
				'is_default'   => false,
				'inline_style' => '.is-style-step3::before {
									    mask-image: url("' . get_template_directory_uri() . '/images/step3-arrow.svg");
									}',
			)
		);
		register_block_style(
			array(
				'core/paragraph',
				'core/list-item',
				'core/heading',
			),
			array(
				'name'         => 'step4',
				'label'        => __( 'Add Number 4', 'bon' ),
				'is_default'   => false,
				'inline_style' => '.is-style-step4::before {
									    mask-image: url("' . get_template_directory_uri() . '/images/step4-arrow.svg");
									}',
			)
		);
		register_block_style(
			array(
				'core/columns',
				'core/group',
			),
			array(
				'name'         => 'light-bgr',
				'label'        => __( 'Light Color Background', 'bon' ),
				'is_default'   => false,
				'inline_style' => '.is-style-light-bgr { 
										background-color: var(--light, #f2f2f2); 
										padding: 0.3em; 
									} ',
			)
		);

		register_block_style(
			array(
				'core/heading',
				'core/categories',
				'core/group',
			),
			array(
				'name'         => 'hide-on-pages',
				'label'        => __( 'Hide on pages', 'bon' ),
				'is_default'   => false,
				'inline_style' => '.page .is-style-hide-on-pages {display: none;} ',
			)
		);

		/*
		 * Styles to display widget on selected language only
		 * Works with Polylang free
		 */
		if ( function_exists('pll_languages_list') ) {
			$languages =  pll_languages_list(array('fields'=> 'name'));
			$lang_ids = pll_languages_list(array('fields'=> 'slug'));
			$lang_list = array();
			for ($i=0 ; $i < count($lang_ids); $i++) {
				$lang_list[$lang_ids[$i]] = $languages[$i];
			}
			foreach ($lang_list as $lang => $lang_name) {
				register_block_style(
					array(
						'core/heading',
						'core/categories',
					),
					array(
						'name'         => 'display-for-'.$lang,
						'label'        => sprintf(__( 'Display for %s', 'bon' ), $lang_name),
						'is_default'   => false,
						'inline_style' => '.polylang-enabled:not(.lang-'.$lang.') .is-style-display-for-'.$lang.' {display: none;} 
											.polylang-enabled:not(.lang-'.$lang.') .widget_block:has(.is-style-hide-on-pages .is-style-display-for-'.$lang.') {display:none;}',
					)
				);
			}
		}

	}
}