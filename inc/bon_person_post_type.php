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
	register_block_type(
		get_template_directory() . '/inc/blocks/person' , array(
			'api_version' => 3,
			'title'           => _x( 'Person Profile', 'block title', 'bon' ),
			'render_callback' => 'bon_render_person_content',
	) );
	// Person inserter block - to select and insert person post type block in posts and pages
	register_block_type(
		get_template_directory() . '/inc/blocks/person-inserter',array(
			'title' => _x( 'Person', 'block title', 'bon' ),
		)
	);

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

/**
 * Adds person field to Category add screen
 *
 */
add_action('category_add_form_fields', 'bon_add_category_person', 10, 2);
function bon_add_category_person($taxonomy)
{
	$person_args = array(
		'post_type' => 'person',
		'posts_per_page' => -1,
		'order' => 'ASC'
	);
	$persons = get_posts($person_args);

    echo '<hr>';
	echo '<div class="form-field term-group">';
	echo '<h2>'.esc_html__( 'Team members related to this category', 'bon' ).'</h2>';
	echo '<p><label for="people_widget_title">';
	echo '<strong>'.esc_html__( 'Sidebar widget title', 'bon' ).'</strong></label>';
	echo '<input type="text" id="people_widget_title" name="people_widget_title" value="" </p>';
	echo '</p><p>';
	echo '<select aria-describedby="people_list" id="people_list" name="people_list[]" multiple>';
    echo '<option>--'.esc_html__('Select Person', 'bon').'--</option>';
	foreach ($persons as $person) {
		echo '<option value="'.esc_attr($person->ID).'">'.$person->post_title.'</option>';
	}
    echo '</select></div>';
    echo '<hr>';
}

/**
 * Add person field to Category edit screen
 *
 */
add_action('category_edit_form_fields', 'bon_update_category_person', 10, 2);
function bon_update_category_person($term, $taxonomy)
{
		$people_posts = get_posts(
		array(
			'post_type' => 'person',
			'posts_per_page'=>-1,
			'order' => 'ASC'
		)
	);

	$current_people = get_term_meta($term->term_id, 'bon_people', true);
	$config =  ( is_array($current_people) ) ? $current_people : array( 'title' => '', 'people' => array() );

	$people = array();
	foreach ( $people_posts as $person_post ) {
		$people[$person_post->ID] = $person_post->post_title;
	}
	echo '<tr class="form-field term-group-wrap">';
	echo '<th scope="row">';
	echo '<label for="people_widget_title">';
	echo '<strong>'.esc_html__( 'Team members widget title', 'bon' ).'</strong></label>';
	echo '</th>';
    echo '<td>';
	echo '<input type="text" id="people_widget_title" name="people_widget_title" value="' . $config['title'] . '">';
	echo '</td>';
	echo '</tr>';
	echo '<tr class="form-field term-group-wrap">';
	echo '<th scope="row">';
	echo '<label id="people_list">' . esc_html__( 'Team members related to this category', 'bon' ) . '</labe';
	echo '</th>';
	echo '<td>';
	echo '<select aria-describedby="people_list" id="people_list" name="people_list[]" multiple>';
	echo '<option>--'.esc_html__('Select Person', 'bon').'--</option>';

	foreach ( $people as $person_id => $person_name ) {
	$selected = ( in_array( $person_id,  $config['people']  )) ? 'selected' : '';
	echo '<option value="' . $person_id . '" ' . $selected . '>' . $person_name . '</option>';
	}
	echo '</select>';
	echo '</td>';
	echo '</tr>';

}

/**
 * Saving category person
 */
add_action('created_category', 'bon_save_category_person', 10, 2);
function bon_save_category_person($term_id, $tt_id)
{
	if (array_key_exists('people_list', $_POST)) {
		$people_title = (array_key_exists('people_widget_title', $_POST)) ? sanitize_text_field( $_POST['people_widget_title']) : '';
		$people_ids = $_POST['people_list'];
		$people = array(
			'title' => $people_title,
			'people' => $people_ids
		);
		add_term_meta($term_id, 'bon_people', $people, true);
	}
}

/**
 * Updating saved category person
 */
add_action('edited_category', 'bon_updated_category_person', 10, 2);
function bon_updated_category_person($term_id, $tt_id)
{
	if (array_key_exists('people_list', $_POST)) {
		$people_title = (array_key_exists('people_widget_title', $_POST)) ? sanitize_text_field( $_POST['people_widget_title']) : '';
		$people_ids = $_POST['people_list'];
		$people = array(
			'title' => $people_title,
			'people' => $people_ids
		);
		update_term_meta( $term_id, 'bon_people', $people);
	} else {
		update_term_meta( $term_id, 'bon_people', '' );
	}
}