<?php
/*
 * Projekty post type
 */

function register_bon_projects() {

	/**
	 * Post Type: Projekty.
	 */

	$labels = [
		"name" => esc_html__( "Projects", "bon" ),
		"singular_name" => esc_html__( "Project", "bon" ),
		"menu_name" => esc_html__( "Project Logos", "bon" ),
		"all_items" => esc_html__( "All Projects", "bon" ),
		"add_new" => esc_html__( "New", "bon" ),
		"add_new_item" => esc_html__( "New Project", "bon" ),
		"edit_item" => esc_html__( "Edit Project", "bon" ),
		"new_item" => esc_html__( "New Project", "bon" ),
		"view_item" => esc_html__( "View Project", "bon" ),
		"view_items" => esc_html__( "View Projects", "bon" ),
		"search_items" => esc_html__( "Search Projects", "bon" ),
		"not_found" => esc_html__( "No Project found", "bon" ),
		"not_found_in_trash" => esc_html__( "No Project found in trash", "bon" ),
		"parent" => esc_html__( "Parent Project:", "bon" ),
		"featured_image" => esc_html__( "Project logo", "bon" ),
		"set_featured_image" => esc_html__( "Set Project logo", "bon" ),
		"remove_featured_image" => esc_html__( "Delete Project logo", "bon" ),
		"use_featured_image" => esc_html__( "Use as Project logo", "bon" ),
		"archives" => esc_html__( "Project Archives", "bon" ),
		"insert_into_item" => esc_html__( "Insert into Project", "bon" ),
		"uploaded_to_this_item" => esc_html__( "Uploaded to this Project", "bon" ),
		"filter_items_list" => esc_html__( "Filter Projects List", "bon" ),
		"items_list_navigation" => esc_html__( "Projects List Navigation", "bon" ),
		"items_list" => esc_html__( "Projects List", "bon" ),
		"attributes" => esc_html__( "Project Attributes", "bon" ),
		"name_admin_bar" => esc_html__( "New Project", "bon" ),
		"item_published" => esc_html__( "Project published", "bon" ),
		"item_published_privately" => esc_html__( "Private Project published", "bon" ),
		"item_reverted_to_draft" => esc_html__( "Project saved as draft", "bon" ),
		"item_scheduled" => esc_html__( "Project scheduled", "bon" ),
		"item_updated" => esc_html__( "Project updated.", "bon" ),
		"parent_item_colon" => esc_html__( "Parent Project:", "bon" ),
	];

	$args = [
		"label" => esc_html__( "Projects", "bon" ),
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
		"rewrite" => [ "slug" => "dodatek", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title", "editor", "thumbnail", "custom-fields" ],
		"taxonomies" => [ "project_addon" ],
		"show_in_graphql" => false,
	];

	register_post_type( "dodatek", $args );
}

add_action( 'init', 'register_bon_projects' );


/** ****************************************
 * 	Metabox for posts and pages to show post project selection
 * Metabox for posts and pages to show canonical url override
 *
 */
function bon_post_metabox()
{
	$screens = ['post', 'page'];
	foreach ($screens as $screen) {
		add_meta_box(
			'bon-project',   // Unique ID
			__('Project', 'bon'),      // Box title
			'project_box_html',  // Content callback, must be of type callable
			$screen,              // Post type
			'side',
			'high'
		);

	}
}
add_action( 'add_meta_boxes', 'bon_post_metabox' );



/**
 * 	Saving custom meta values in post meta
 */
function bon_save_post_projekt( $post_id ) {

	if (array_key_exists('project', $_POST)) {
		update_post_meta(
			$post_id,
			'project',
			$_POST['project']
		);
	} else {
		update_post_meta(
			$post_id,
			'project',
			''
		);
	}
}
add_action( 'save_post', 'bon_save_post_projekt' );

/**
 * Renders project metabox in posts edit screen
 */
function project_box_html($post)
{
	$project_args = array(
		'post_type' => 'dodatek',
		'posts_per_page' => -1
	);
	$projects = get_posts($project_args);
	$selectedproject = get_post_meta($post->ID, 'project', true);
	?>
	<select name="project" id="project">
		<option value="0">-- <?php _e('Select project', 'bon'); ?> --</option>
		<?php
		foreach ($projects as $project) {
			?>
			<option value="<?php echo(esc_attr($project->ID)); ?>" <?php if (intval(esc_attr($project->ID)) === intval($selectedproject)) echo 'selected="selected"'; ?> ><?php echo(esc_attr($project->post_title)); ?></option>
			<?php
			//}
		} ?>
	</select>

	<?php
}

/**
 * Adds project field to Category add screen
 *
 */
add_action('category_add_form_fields', 'bon_add_category_project', 10, 2);
function bon_add_category_project($taxonomy)
{
	$project_args = array(
		'post_type' => 'dodatek',
		'posts_per_page' => -1
	);
	$projects = get_posts($project_args);
	echo '<hr>';
	echo '<div class="form-field term-group">';
	echo '<h2>'.esc_html__( 'Project logos displayed on this category pages', 'bon' ).'</h2>';
    echo '<select name="project" id="project">';
    echo '<option value="0">-- '. esc_html__('Select Project', 'bon') .' --</option>';
    foreach ($projects as $project) {
        echo '<option value="'.esc_attr($project->ID).'">'.$project->post_title.'</option>';
    }
    echo '</select></div>';

}

/**
 * Add project field to Category edit screen
 *
 */
add_action('category_edit_form_fields', 'bon_update_category_project', 10, 2);
function bon_update_category_project($term, $taxonomy)
{
	$project_args = array(
		'post_type' => 'dodatek',
		'posts_per_page' => -1
	);
	$projects = get_posts($project_args);
	$selectedproject = get_term_meta($term->term_id, 'project', true);
	?>
    <tr class="form-field term-group-wrap">
        <th scope="row">
            <label for="project"><?php _e('Projekt', 'bon'); ?></label>
        </th>
        <td>
            <select name="project" id="project">
                <option value="0">-- <?php _e('Select Project', 'bon'); ?> --</option>
				<?php
				foreach ($projects as $project) {
					?>
                    <option value="<?php echo(esc_attr($project->ID)); ?>" <?php if (intval(esc_attr($project->ID)) === intval($selectedproject)) echo 'selected="selected"'; ?> ><?php echo(esc_attr($project->post_title)); ?></option>
					<?php
					//}
				} ?>
            </select>
        </td>
    </tr>
	<?php
}

/**
 * Saving category project
 */
add_action('created_category', 'bon_save_category_project', 10, 2);
function bon_save_category_project($term_id, $tt_id)
{
	if (isset($_POST['project']) && '' !== $_POST['project']) {
		$image = sanitize_key($_POST['project']);
		add_term_meta($term_id, 'project', $image, true);
	}
}

/**
 * Updating saved category project
 */
add_action('edited_category', 'bon_updated_category_project', 10, 2);
function bon_updated_category_project($term_id, $tt_id)
{
	if (isset($_POST['project']) && '' !== $_POST['project']) {
		$image = sanitize_key($_POST['project']);
		update_term_meta($term_id, 'project', $image);
	} else {
		update_term_meta($term_id, 'project', '');
	}
}
