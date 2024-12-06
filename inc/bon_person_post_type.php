<?php
/*
 *  Person post type
 */

function register_bon_persons() {
	$labels = [
		"name" => esc_html__( "Persons", "bon" ),
		"singular_name" => esc_html__( "Person", "bon" ),
		"menu_name" => esc_html__( "Person Profiles", "bon" ),
		"all_items" => esc_html__( "All Persons", "bon" ),
		"add_new" => esc_html__( "New", "bon" ),
		"add_new_item" => esc_html__( "New Person", "bon" ),
		"edit_item" => esc_html__( "Edit Person", "bon" ),
		"new_item" => esc_html__( "New Person", "bon" ),
		"view_item" => esc_html__( "View Person", "bon" ),
		"view_items" => esc_html__( "View Persons", "bon" ),
		"search_items" => esc_html__( "Search Persons", "bon" ),
		"not_found" => esc_html__( "No Person found", "bon" ),
		"not_found_in_trash" => esc_html__( "No Person found in trash", "bon" ),
		"parent" => esc_html__( "Parent Person:", "bon" ),
		"featured_image" => esc_html__( "Person Portrait", "bon" ),
		"set_featured_image" => esc_html__( "Set Person Portrait", "bon" ),
		"remove_featured_image" => esc_html__( "Delete Person Portrait", "bon" ),
		"use_featured_image" => esc_html__( "Use as Person Portrait", "bon" ),
		"archives" => esc_html__( "Person Archives", "bon" ),
		"insert_into_item" => esc_html__( "Insert into Person", "bon" ),
		"uploaded_to_this_item" => esc_html__( "Uploaded to this Person", "bon" ),
		"filter_items_list" => esc_html__( "Filter Persons List", "bon" ),
		"items_list_navigation" => esc_html__( "Persons List Navigation", "bon" ),
		"items_list" => esc_html__( "Persons List", "bon" ),
		"attributes" => esc_html__( "Person Attributes", "bon" ),
		"name_admin_bar" => esc_html__( "New Person", "bon" ),
		"item_published" => esc_html__( "Person published", "bon" ),
		"item_published_privately" => esc_html__( "Private Person published", "bon" ),
		"item_reverted_to_draft" => esc_html__( "Person saved as draft", "bon" ),
		"item_scheduled" => esc_html__( "Person scheduled", "bon" ),
		"item_updated" => esc_html__( "Person updated.", "bon" ),
		"parent_item_colon" => esc_html__( "Parent Person:", "bon" ),
	];

	$args = [
		"label" => esc_html__( "Persons", "bon" ),
		"labels" => $labels,
		"description" => "",
		"public" => true,
		"publicly_queryable" => true,
		"show_ui" => true,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"rest_namespace" => "wp/v2",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => true,
		"delete_with_user" => false,
		"exclude_from_search" => false,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => true,
		"rewrite" => [ "slug" => "person", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title", "editor"],
		"taxonomies" => [ "person_addon" ],
		"show_in_graphql" => false,
		"template" => array(
			array( 'bon/bon-persons' )
		)
	];

	register_post_type( "person", $args );
}
add_action( 'init', 'register_bon_persons' );


/**
 * Registers the blocks used by theme
 * @see https://developer.wordpress.org/reference/functions/register_block_type/
 */
function bon_person_block_init() {
	// Person block - available only in Person post type
	register_block_type( get_template_directory() . '/inc/blocks/person' , array(
		'api_version' => 3,
		'render_callback' => 'bon_render_person_content',
	) );
	// Person inserter block - to select and insert person post type block in posts and pages
	register_block_type(get_template_directory() . '/inc/blocks/person-inserter');

}
add_action( 'init', 'bon_person_block_init' );



/** Renders Person block in front-end
 *
 */
if (!function_exists('bon_render_person_content')) {
	function bon_render_person_content( $atts, $content ) {
		$person_block = '<div ' . get_block_wrapper_attributes( [ 'class' => "person-block-wrapper" ] ) . '>';
		$person_block .= $content;
		$person_block .= '</div>';

		return $person_block;
	}
}