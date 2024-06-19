<?php

/*
 *  Functions for backend
 */

/**
 *  Adds custom theme metaboxes on posts and pages edit screens
 */
add_action('add_meta_boxes', 'bon_add_meta_boxes');
function bon_add_meta_boxes() {
    /*
     * Display children - pages only
     */
	add_meta_box(
		'child_pages',   // Unique ID
		__('Display list of child pages', 'bon'),      // Box title
		'child_pages_html',  // Content callback, must be of type callable
		'page',              // Post type
		'side',
		'high'
	);
    /*
     * Canonical url and caching contron - posts, pages
     */
	$screens = ['post', 'page'];
	foreach ($screens as $screen) {
		add_meta_box(
			'bon-canonical',   // Unique ID
			__( 'Canonical URL', 'bon' ),      // Box title
			'canonical_box_html',  // Content callback, must be of type callable
			$screen,              // Post type
			'side',
			'high'
		);
		add_meta_box(
			'bon-nocahe',   // Unique ID
			__( 'No content caching', 'bon' ),      // Box title
			'nocache_box_html',  // Content callback, must be of type callable
			$screen,              // Post type
			'side',
			'high'
		);
	}
}

/**
 * Renders custom metaboxes on posts edit screen
 */

function child_pages_html( $post ) {
	$show = get_post_meta($post->ID, 'display_children', true);
	$checked = ($show === '1') ? ' checked' : '';
	?>
	<label for="display_children"><?php _e('Display the list of child pages under the page header?','bon'); ?></label>
	<input type="checkbox" name="display_children" id="display_children" value="1" <?php echo $checked;?> >
	</label>
	<?php
}
function canonical_box_html($post) {
	$current_canonical = get_post_meta($post->ID, 'custom_canonical_url', true);
	echo '<p><input type="url" id="custom_canonical_url" name="custom_canonical_url" value="'.$current_canonical.'" aria-describedby="custom_canonical_url_help" style="width: 100%;"><br>';
	echo '<label for="custom_canonical_url"><strong>'.esc_html__('Custom canonical URL', 'bon').'</strong></label></p>';
	echo '<p id="custom_canonical_url_help">'.esc_html__('You can set this URL to tell search engines that the remote version of the content should be indexed. If this is the original version of your content, leave this field empty.', 'bon').'</p>';
}
function nocache_box_html($post) {
	$current_cache = get_post_meta($post->ID, 'bon_no_cache', true);
	$checked = ($current_cache === '1') ? 'checked' : '';
	echo '<p><label for="bon_no_cache">';
	echo '<input type="checkbox" id="bon_no_cache" name="bon_no_cache" value="1" aria-describedby="bon_no_cache_help" '.$checked.'>';
	echo '<strong>'.esc_html__('No cache for this Post / Page', 'bon').'</strong></label></p>';
	echo '<p id="bon_no_cache_help">'.esc_html__('Adds no cache headers for this post', 'bon').'</p>';
}



add_action( 'save_post', 'bon_save_post', 10, 2 );
function bon_save_post( $post_id , $post ) {

	if ('page' === $post->post_type) {
        if (isset( $_POST['display_children'])) {
            update_post_meta( $post_id, 'display_children', sanitize_text_field( $_POST['display_children'] ));
        } else {
	        update_post_meta( $post_id, 'display_children', '');
        }
    }

	if (array_key_exists('custom_canonical_url', $_POST)) {
		update_post_meta( $post_id, 'custom_canonical_url', sanitize_url( $_POST['custom_canonical_url'] ));
	} else {
		update_post_meta( $post_id,'custom_canonical_url','' );
	}
	if (array_key_exists('bon_no_cache', $_POST)) {
		update_post_meta( $post_id,'bon_no_cache', sanitize_text_field( $_POST['bon_no_cache'] ));
	} else {
		update_post_meta( $post_id, 'bon_no_cache', '' );
	}
}