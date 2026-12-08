<?php
/*
 * Smart box post type
 */

function register_bon_smart_box_section() {

	/**
	 * Post Type: Smart Box Sections
	 */

	$labels = [
		"name" => esc_html__( "Smart-Box Sections", "bon" ),
		"singular_name" => esc_html__( "Smart-Box Section", "bon" ),
		"menu_name" => esc_html__( "Smart-Box Sections", "bon" ),
		"all_items" => esc_html__( "All Smart-Box Sections", "bon" ),
		"add_new" => esc_html__( "New", "bon" ),
		"add_new_item" => esc_html__( "New Smart-Box Section", "bon" ),
		"edit_item" => esc_html__( "Edit Smart-Box Section", "bon" ),
		"new_item" => esc_html__( "New Smart-Box Section", "bon" ),
		"view_item" => esc_html__( "View Smart-Box Section", "bon" ),
		"view_items" => esc_html__( "View Smart-Box Sections", "bon" ),
		"search_items" => esc_html__( "Search Smart-Box Sections", "bon" ),
		"not_found" => esc_html__( "No Smart-Box Section found", "bon" ),
		"not_found_in_trash" => esc_html__( "No Smart-Box Section found in trash", "bon" ),
		"parent" => esc_html__( "Parent Smart-Box Section:", "bon" ),
		"featured_image" => esc_html__( "Smart-Box Section ", "bon" ),
		"set_featured_image" => esc_html__( "Set Smart-Box Section ", "bon" ),
		"remove_featured_image" => esc_html__( "Delete Smart-Box Section ", "bon" ),
		"use_featured_image" => esc_html__( "Use as Smart-Box Section ", "bon" ),
		"archives" => esc_html__( "Smart-Box Section Archives", "bon" ),
		"insert_into_item" => esc_html__( "Insert into Smart-Box Section", "bon" ),
		"uploaded_to_this_item" => esc_html__( "Uploaded to this Smart-Box Section", "bon" ),
		"filter_items_list" => esc_html__( "Filter Smart-Box Sections List", "bon" ),
		"items_list_navigation" => esc_html__( "Smart-Box Sections List Navigation", "bon" ),
		"items_list" => esc_html__( "Smart-Box Sections List", "bon" ),
		"attributes" => esc_html__( "Smart-Box Sections Attributes", "bon" ),
		"name_admin_bar" => esc_html__( "New Smart-Box Section", "bon" ),
		"item_published" => esc_html__( "Smart-Box Section published", "bon" ),
		"item_published_privately" => esc_html__( "Private Smart-Box Section published", "bon" ),
		"item_reverted_to_draft" => esc_html__( "Smart-Box Section saved as draft", "bon" ),
		"item_scheduled" => esc_html__( "Smart-Box Section scheduled", "bon" ),
		"item_updated" => esc_html__( "Smart-Box Section updated.", "bon" ),
		"parent_item_colon" => esc_html__( "Parent Smart-Box Section:", "bon" ),
	];

	$args = [
		"label" => esc_html__( "Smart-Box", "bon" ),
		"labels" => $labels,
		"description" => esc_html__( "Smart-Box components", "bon" ),
		"public" => false,
		"publicly_queryable" => false,
		"show_ui" => true,
		"show_in_rest" => false,
		"rest_base" => "",
		"rest_controller_class" => "WP_REST_Posts_Controller",
		"rest_namespace" => "wp/v2",
		"has_archive" => false,
		"show_in_menu" => true,
		"show_in_nav_menus" => false,
		"delete_with_user" => false,
		"exclude_from_search" => true,
		"capability_type" => "page",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => true,
		"rewrite" => [ "slug" => "smartbox_section", "with_front" => true ],
		"query_var" => true,
		"supports" => [ "title" ],
		"taxonomies" => [ "smart_box" ],
		"show_in_graphql" => false,
	];

	register_post_type( "smartbox_section", $args );
}

add_action( 'init', 'register_bon_smart_box_section' );

function bon_add_smart_section_metabox() {
	$screens = [ 'smartbox_section' ];
	foreach ( $screens as $screen ) {
		add_meta_box(
			'smartbox_composer',   // Unique ID
			__('Smart Box Section Composer', 'bon'),      // Box title
			'smartbox_composer_html',  // Content callback, must be of type callable
			$screen ,              // Post type
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'bon_add_smart_section_metabox' );

/**
 * Metabox for Smart Boxes creation on Smart Box Section edit screen
 */
function smartbox_composer_html( $post ) {
    global $post;
	wp_nonce_field('bon_security', 'smartbox_nonce');
    $json = get_the_content($post->ID);
//    $json = get_post_meta($post->ID, 'smart_box_section', true);
?>
	<div id="smart-boxes-controls">
		<button type="button" id="add-new-smartbox" class="button action">
			<?php esc_html_e('Add new Smart-Box', 'bon'); ?>
		</button>
<!--        <!-- Not implemented yet -->-->
<!--		<select id="smartbox-selector" style="display: none;" >-->
<!--			<option value="">----><?php //esc_html_e('Choose existing Smart-Box', 'bon'); ?><!----</option>-->
<!--			--><?php
//			$found_smartboxes = get_posts(array(
//				'posts_per_page'    => -1,
//				'post_type'         => 'smartbox'
//			));
//			foreach ($found_smartboxes as $smartbox) {
//				echo '<option value="'.$found_smartboxes[$smartbox->ID].'">' . $smartbox->post_title . '</option>';
//			}
//			?>
<!--		</select>-->
<!--		<button type="button" id="add-existing-smartbox" class="button action" style="display: none"; disabled>-->
<!--			--><?php //esc_html_e('Add selected Smart-Box', 'bon'); ?>
<!--		</button>-->
<!--        <!-- End Not implemented yet -->-->
        <span class="tabpanel-info"><?php esc_html_e( 'Shortcode for this Smart Boxes (click to copy to clipboard)', 'bon' );?>:
            <button type="button" style="width: unset;" onclick="(() => {
                    const button = this;
                    button.classList.add('shortcode-copied');
                    navigator.clipboard.writeText(button.innerText).then(function() {
                        const button = document.querySelector('.shortcode-copied');
                        const response = document.createElement('SPAN');
                        response.innerHTML = 'OK';
                        response.style.color = 'darkgreen';
                        response.style.fontWeight = '700';
                        button.parentNode.insertBefore(response, button);
                        button.classList.remove('shortcode-copied');
                    });
                })();">
                [smart_boxes box_id=<?php echo $post->ID ?> width=]
            </button>
        </span>
	</div>
    <div id="smart-boxes-composer">
        <div id="composer-tools">
            <input type="button" class="button button-secondary box_media_button" id="box_media_button"
                   name="box_media_button" value="<?php _e('Add Image', 'bon'); ?>">
            <input type="button" class="button button-secondary box_media_remove" id="box_media_remove"
                   name="box_media_remove" value="<?php _e('Remove Image', 'bon'); ?>">
            <label><?php _e('Smart-Box link: ', 'bon'); ?><input type="url" name="box-url" id="box-url" value=""></label>
        </div>
        <div id="composer-spinner" style="display: none;"></div>
        <div class="empty-slot">
            <span class="empty-slot-desc">
                <?php esc_html_e('Add Smart-Box', 'bon'); ?>
            </span>
        </div>
    </div>
    <textarea cols="40" rows="5" id="smart_box_section" name="post_content" style="display: none;"><?php echo esc_textarea( $json ); ?></textarea>
<?php
}

add_action('save_post ', 'bon_save_form_meta', 1, 2);

function bon_save_form_meta($post_id, $post) {
	if (!isset($_POST['smartbox_nonce'])) {
		return $post_id;
	}
	$nonce = $_POST['smartbox_nonce'];
	if (!wp_verify_nonce($nonce, 'bon_security')) {
		return $post_id;
	}
	/* Nothing to do when autosave occurs      */
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return $post_id;
	}
	// Checking user priviledges
	if ('page' == $_POST['post_type']) {
		if (!current_user_can('edit_page', $post_id)) {
			return $post_id;
		}
	} else {
		if (!current_user_can('edit_post', $post_id)) {
			return $post_id;
		}
	}
	/* Sanitizing and saving*/
    /*
     * Getting JSON string describing Smart-Box section and saving smartboxes and section posts
     */
	if (isset ($_POST['smart_box_section'])) {

		$json = stripslashes(sanitize_text_field($_POST['smart_box_section']));
		update_post_meta($post_id, 'smart_box_section',$json);
    }
}