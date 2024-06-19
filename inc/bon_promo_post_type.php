<?php
/*
 * Projekty post type
 */

function register_bon_Promos() {

	/**
	 * Post Type: Projekty.
	 */

	$labels = [
		"name" => esc_html__( "Promo", "bon" ),
		"singular_name" => esc_html__( "Promo", "bon" ),
		"menu_name" => esc_html__( "Promo Blocks", "bon" ),
		"all_items" => esc_html__( "All Promos", "bon" ),
		"add_new" => esc_html__( "New", "bon" ),
		"add_new_item" => esc_html__( "New Promo", "bon" ),
		"edit_item" => esc_html__( "Edit Promo", "bon" ),
		"new_item" => esc_html__( "New Promo", "bon" ),
		"view_item" => esc_html__( "View Promo", "bon" ),
		"view_items" => esc_html__( "View Promos", "bon" ),
		"search_items" => esc_html__( "Search Promos", "bon" ),
		"not_found" => esc_html__( "No Promo found", "bon" ),
		"not_found_in_trash" => esc_html__( "No Promo found in trash", "bon" ),
		"parent" => esc_html__( "Parent Promo:", "bon" ),
		"featured_image" => esc_html__( "Promo block", "bon" ),
		"set_featured_image" => esc_html__( "Set Promo block", "bon" ),
		"remove_featured_image" => esc_html__( "Delete Promo block", "bon" ),
		"use_featured_image" => esc_html__( "Use as Promo block", "bon" ),
		"archives" => esc_html__( "Promo Archives", "bon" ),
		"insert_into_item" => esc_html__( "Insert into Promo", "bon" ),
		"uploaded_to_this_item" => esc_html__( "Uploaded to this Promo", "bon" ),
		"filter_items_list" => esc_html__( "Filter Promos List", "bon" ),
		"items_list_navigation" => esc_html__( "Promos List Navigation", "bon" ),
		"items_list" => esc_html__( "Promos List", "bon" ),
		"attributes" => esc_html__( "Promo Attributes", "bon" ),
		"name_admin_bar" => esc_html__( "New Promo", "bon" ),
		"item_published" => esc_html__( "Promo published", "bon" ),
		"item_published_privately" => esc_html__( "Private Promo published", "bon" ),
		"item_reverted_to_draft" => esc_html__( "Promo saved as draft", "bon" ),
		"item_scheduled" => esc_html__( "Promo scheduled", "bon" ),
		"item_updated" => esc_html__( "Promo updated.", "bon" ),
		"parent_item_colon" => esc_html__( "Parent Promo:", "bon" ),
	];

	$args = [
		"label" => esc_html__( "Promos", "bon" ),
		"labels" => $labels,
		"description" => "",
		"public" => false,
		"publicly_queryable" => false,
		"show_ui" => true,
		"show_in_rest" => true,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"rest_namespace" => "wp/v2",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => false,
		"delete_with_user" => false,
		"exclude_from_search" => true,
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => true,
		"rewrite" => [ "slug" => "promo_section", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title", "editor" ],
		"taxonomies" => [ "promo_addon" ],
		"show_in_graphql" => false,
	];

	register_post_type( "promo_section", $args );
}

add_action( 'init', 'register_bon_Promos' );


