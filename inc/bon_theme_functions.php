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
        add_meta_box(
			'bon-people',   // Unique ID
			__( 'Related team members', 'bon' ),      // Box title
			'people_box_html',  // Content callback, must be of type callable
			$screen,              // Post type
			'side',
			'high'
		);
	}
    /* Posts as Events functionality
     *
     */
	add_meta_box(
		'event_post',
		'<span></span><span style="font-size:1.5em; font-weight: 700;"><span style="color:darkred;">&#128970;&#128970;&#128970; </span>' .esc_html__( 'Event - schedule displaying', 'bon'). '<span style="color:darkred;"> &#128970;&#128970;&#128970; </span></span><span></span>',
		'bon_post_event_metabox_html',
		'post',
		'side', // change to something other then normal, advanced or side
		'high'
	);
}

/**
 * Renders custom metaboxes on posts edit screen
 */

function child_pages_html( $post ) {
    wp_nonce_field( 'bon_save_child_pages_' . $post->ID, 'bon_child_pages_nonce', false );

	$show = get_post_meta($post->ID, 'display_children', true);
	$checked = ($show === '1') ? ' checked' : '';

	?>
	<label for="display_children"><?php _e('Display the list of child pages under the page header?','bon'); ?>
	<input type="checkbox" name="display_children" id="display_children" value="1" <?php echo $checked;?> >
	</label>
	<?php
}
function canonical_box_html($post) {
    wp_nonce_field( 'bon_save_canonical_' . $post->ID, 'bon_canonical_nonce', false );

	$current_canonical = get_post_meta($post->ID, 'custom_canonical_url', true);
	echo '<p><input type="url" id="custom_canonical_url" name="custom_canonical_url" value="'. esc_attr( $current_canonical ).'" aria-describedby="custom_canonical_url_help" style="width: 100%;"><br>';
	echo '<label for="custom_canonical_url"><strong>'.esc_html__('Custom canonical URL', 'bon').'</strong></label></p>';
	echo '<p id="custom_canonical_url_help">'.esc_html__('You can set this URL to tell search engines that the remote version of the content should be indexed. If this is the original version of your content, leave this field empty.', 'bon').'</p>';
}
function nocache_box_html($post) {
    wp_nonce_field( 'bon_save_no_cache_' . $post->ID, 'bon_no_cache_nonce', false );

	$current_cache = get_post_meta($post->ID, 'bon_no_cache', true);
	$checked = ($current_cache === '1') ? 'checked' : '';
	echo '<p><label for="bon_no_cache">';
	echo '<input type="checkbox" id="bon_no_cache" name="bon_no_cache" value="1" aria-describedby="bon_no_cache_help" '.$checked.'>';
	echo '<strong>'.esc_html__('No cache for this Post / Page', 'bon').'</strong></label></p>';
	echo '<p id="bon_no_cache_help">'.esc_html__('Adds no cache headers for this post', 'bon').'</p>';
}
function people_box_html($post) {
    wp_nonce_field( 'bon_save_people_' . $post->ID, 'bon_people_nonce', false );

	$current_people = get_post_meta($post->ID, 'bon_people', true);

	$config =  ( is_array($current_people) ) ? $current_people : array( 'title' => '', 'people' => array() );
    $people_posts = get_posts(
            array(
                'post_type' => 'person',
                'posts_per_page'=>-1,
                'order' => 'ASC'
            )
    );
    $people = array();

	echo '<p><label for="people_widget_title">';
	echo '<strong>'.esc_html__( 'Sidebar widget title', 'bon' ).'</strong></label>';
    echo '<input type="text" id="people_widget_title" name="people_widget_title" value="' . $config['title'] . '" </p>';
    echo '<div id="person-images">';
	foreach ( $people_posts as $person_post ) {
		$people[$person_post->ID] = $person_post->post_title;
		if (in_array($person_post->ID, $config['people'])) {
			$blocks = parse_blocks($person_post->post_content);
			foreach ( $blocks as $block ) {
				echo '<div class="selected-person" data-selected-person="'.$person_post->ID.'">';
		        echo $block['innerBlocks'][0]['innerBlocks'][0]['innerHTML'];
                echo '</div>';
	        }
		}
	}
    echo '</div>';
    echo '<p><label id="people_list">' . esc_html__( 'Selected team members', 'bon' ) . '</label></p>';
    echo '<p>';
    echo '<select aria-describedby="people_list" id="people_list" name="people_list[]" multiple>';
    echo '<option>--'.esc_html__('Select Person', 'bon').'--</option>';

    foreach ( $people as $person_id => $person_name ) {
		    $selected = ( in_array( $person_id,  $config['people']  )) ? 'selected' : '';
		    echo '<option value="' . $person_id . '" ' . $selected . '>' . $person_name . '</option>';
	    }
    echo '</select>';
    echo '</p>';
}

/** Renders metabox for posts Event functionality
 * @param $post
 *
 * @return void
 */
function bon_post_event_metabox_html($post) {
    $is_event = get_post_meta($post->ID, 'event_post', true);
	$e_days = '<strong>' . get_option('event_days', 14) . '</strong>';
	$draft_expired = ( get_option( 'event_expiring', '0' ) === '1' );   
    $trash_expired = get_post_meta($post->ID, 'trash_expired_event', true);
    $expire_checked = ( (!$draft_expired && $trash_expired  === '') || $trash_expired === '1') ? 'checked' : '';
    $option_link = '<a href="' . admin_url('/options-writing.php') . '"><strong>' . esc_html__( 'global option "Days to display Event..."', 'bon' ) . '</strong></a>';
    $checked =  '';
    $open = '';
    $required = '';
    $e_date = '';
    $e_start = '';
    if ( $is_event === '1' ) {
        $checked = 'checked';
        $open = 'open';
        $required = 'required';
        $e_date = get_post_meta($post->ID, 'e_date', true);
        if ( '' === $e_date ) {
            $checked = '';
        }
        $e_start = get_post_meta($post->ID, 'e_start', true);
    }
    wp_nonce_field( 'bon_save_event_' . $post->ID, 'bon_event_nonce', false );
    echo '<details><summary style="font-size: 1.2em;"><strong>' . esc_html__( 'Information about Events functionality', 'bon') . '</strong> – ' . esc_html__( 'Click to learn more', 'bon') . '</summary>';
	echo '<p>' . esc_html__( 'Events are just normal WordPress posts, but their behavior differs from other posts. They are displayed for a chosen number of days and then automatically trashed at the end of the day set as the "Event Date".', 'bon');
    echo '<p>' . sprintf(esc_html__( 'To set up an Event properly, one must set the "Event\' Date". It has to be today, or in the future. The post will be displayed like other "normal" posts until that date. If the "Event\' Date" is set further from now than the number of displaying days (which is now %s) the post will be scheduled and published on the calculated date, so it will be visible in your site only for chosen number of days. You can change %s, or you can set the start date for selected post. Just remember, that changing global setting doesn\'t affect already saved posts. To change their display dates, you have to edit and save them again (even without changing anything).' , 'bon') ,  $e_days , $option_link);
    echo '</details>';
	echo '<p><input type="checkbox" name="bon_event_enabled" id="bon_event_enabled" value="1" ' . $checked . '><label for="bon_event_enabled" class="components-checkbox-control__label"><strong>'.esc_html__( 'Make this post an Event', 'bon').'</strong></label></p>';
	echo '<details id="bon-sub-options" ' . $open . '><summary>' . esc_html__( 'Event Dates', 'bon' ) . '</summary>';
    echo '<p>';
	echo '<label for="bon_event_end" class="bon-opt-label">'.esc_html__( 'Event\'s Date (end date): ', 'bon').'<span style="color:darkred;">* ' . esc_html__( 'Required', 'bon' ) . '</span></label>';
    echo '<br><i style="font-weight: 400;">' . esc_html__( 'Date earlier than now will be saved as today.', 'bon' ) . '</i>';
    echo '<input type="date" name="bon_event_end" id="bon_event_end" value="' . $e_date . '" ' . $required . '>';
    echo '</p><p>';
	echo '<label for="bon_event_start" class="bon-opt-label">'.esc_html__( 'Start displaying on: ', 'bon').'</label>';
    echo '<input type="date" name="bon_event_start" id="bon_event_start" value="' . $e_start .'">';
	echo '</p><p>';
    echo '<label for="bon_event_expire_action" class="bon-opt-label">'.esc_html__( 'Move to trash when expires', 'bon').'</label>';
    echo '<input type="checkbox" name="bon_event_expire_action" id="bon_event_expire_action" value="1" '.$expire_checked.'>';
	echo '</p></details>';
    echo "<script>document.getElementById('bon_event_enabled').addEventListener('click', (e)=>{const sub = document.getElementById('bon-sub-options'); const eDate= document.getElementById('bon_event_end'); sub.open = (e.target.checked); eDate.required = (e.target.checked); if ('' === eDate.value) eDate.valueAsDate = new Date();})</script>";
}

/**
 * Checks if bon specific  metabox was submitted.
 *
 * @param string $box
 * @param int    $post_id
 *
 * @return bool
 */
function bon_metabox_submitted( $box, $post_id ) {
    $nonce = $_POST[ 'bon_' . $box . '_nonce' ] ?? '';

    return is_string( $nonce )
           && false !== wp_verify_nonce(
                    sanitize_text_field( wp_unslash( $nonce ) ),
                    'bon_save_' . $box . '_' . $post_id
            );
}

add_action( 'save_post', 'bon_save_post', 10, 2 );

/** Saving custom post metadata
 * @param $post_id
 * @param $post
 *
 * @return void
 * @throws Exception
 */
function bon_save_post( $post_id , $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
    if (
            ! in_array( $post->post_type, array( 'post', 'page' ), true )
            || ! current_user_can( 'edit_post', $post_id )
    ) {
        return;
    }

    if ( 'page' === $post->post_type && bon_metabox_submitted( 'child_pages', $post_id ) ) {
        $show_children = '1' === ( $_POST['display_children'] ?? '' );
        update_post_meta( $post_id, 'display_children', $show_children ? '1' : '' );
    }

    $canonical_url = $_POST['custom_canonical_url'] ?? null;
    if ( bon_metabox_submitted( 'canonical', $post_id ) && is_string( $canonical_url ) ) {
        update_post_meta( $post_id, 'custom_canonical_url', sanitize_url( wp_unslash( $canonical_url ) ) );
    }

    if ( bon_metabox_submitted( 'no_cache', $post_id ) ) {
        $no_cache = '1' === ( $_POST['bon_no_cache'] ?? '' );
        update_post_meta( $post_id, 'bon_no_cache', $no_cache ? '1' : '' );
    }

    $raw_ids = $_POST['people_list'] ?? array();
    if ( bon_metabox_submitted( 'people', $post_id ) && is_array( $raw_ids ) ) {
        $people_ids = array_map( 'absint', array_filter( $raw_ids, 'is_string' ) );
        $people_ids = array_values( array_filter( $people_ids ) );

        $raw_title = $_POST['people_widget_title'] ?? '';
        $people_title = is_string( $raw_title )
                ? sanitize_text_field( wp_unslash( $raw_title ) )
                : '';

        $people = array(
                'title'  => $people_title,
                'people' => $people_ids,
        );

        update_post_meta( $post_id, 'bon_people', $people_ids ? wp_slash( $people ) : '' );
    }

    if ( 'post' === $post->post_type ) {
        $nonce = sanitize_text_field( wp_unslash( $_POST['bon_event_nonce'] ?? '' ) );

        if (
                ! wp_verify_nonce( $nonce, 'bon_save_event_' . $post_id )
                || ! current_user_can( 'edit_post', $post_id )
                || ! current_user_can( 'publish_posts' )
        ) {
            return;
        }
        if ( isset( $_POST['bon_event_enabled'] ) ) {
	        $global_start_time = true;
            update_post_meta( $post_id, 'event_post', sanitize_text_field( $_POST['bon_event_enabled'] ) ) ;
            if ( isset( $_POST['bon_event_end'] ) &&  $_POST['bon_event_end'] !== '' ) {
                $today = time();
                $e_date = sanitize_text_field( $_POST['bon_event_end'] );
                $e_date_ob = strtotime($e_date);
                if ( $e_date_ob < $today ) $e_date = date('Y-m-d');
	            update_post_meta( $post_id, 'e_date', $e_date ) ;
            } else {
	            $date = new DateTimeImmutable($post->post_date);
	            $val = $date->format('Y-m-d');
	            update_post_meta( $post_id, 'e_date', $val );
            }
            if ( isset( $_POST['bon_event_start'] ) &&  $_POST['bon_event_start'] !== '' ) {
                $end = get_post_meta( $post_id, 'e_date', true );
                $end = new DateTimeImmutable($end);
                $start = sanitize_text_field( $_POST['bon_event_start'] );
                $start_date = new DateTimeImmutable($start);
                if ($start_date > $end ) $start = $end->format('Y-m-d');
	            update_post_meta( $post_id, 'e_start', $start ) ;
                $global_start_time = false;
            } else {
	            update_post_meta( $post_id, 'e_start', '' );
            }

            bon_set_event_start( $post, $global_start_time);

        } else {
	        update_post_meta( $post_id, 'event_post', '' );
	        update_post_meta( $post_id, 'e_date', '' );
	        update_post_meta( $post_id, 'e_start', '' );
        }
        if (isset($_POST['bon_event_expire_action'])) {
            update_post_meta($post_id, 'trash_expired_event', sanitize_text_field($_POST['bon_event_expire_action']));
        } else {
	        update_post_meta($post_id, 'trash_expired_event', '0');
        }
    }
}

/** Setting Event publish date
 * @param $post
 * @param $global_setting
 *
 * @return void
 */
function bon_set_event_start( $post, $global_setting = true ) {
	/* unhooking action temporary to avoid infinite loop */
	remove_action('save_post', 'bon_save_post');
    $stop = strtotime( get_post_meta( $post->ID, 'e_date', true ) );
    if ( $global_setting ) {
	    $e_days = get_option( 'event_days', 14 ) * 24 * 60 * 60;
        $start = date('Y-m-d', $stop - $e_days );
    } else {
        $start = get_post_meta( $post->ID, 'e_start', true );
    }
    $status = ( $start > time() ) ? 'future' : 'publish';
	wp_update_post( array( 'ID' => $post->ID, 'post_status' => $status, 'post_date' => $start, 'post_date_gmt' => $start ) );
	add_action( 'save_post', 'bon_save_post', 10, 2 );
}



/** Theme settings
 *
 */
add_action( 'admin_init', 'bon_writing_setting');
function bon_writing_setting() {
	register_setting(
            'writing',
            'event_days',
            array(
	            'type' => 'integer',
                'show_in_rest' => true,
	            'sanitize_callback' => 'sanitize_text_field',
	            'default' => 14,
            )
    );
    add_settings_field(
            'bon_event_display_start',
        esc_html__( 'Days to display Event posts before event\'s end date', 'bon'),
        'event_display_start_html',
        'writing',
    );
	register_setting(
		'writing',
		'event_expiring',
		array(
			'type' => 'string',
			'show_in_rest' => true,
			'sanitize_callback' => 'sanitize_text_field',
			'default' => '',
		)
	);
    add_settings_field(
            'bon_event_expire_type',
        esc_html__( 'Set expired Events as Drafts.', 'bon'),
        'bon_event_expire_type_html',
        'writing',
    );

	/*
	 * Simple history plugin support
	 */
    if (is_plugin_active('simple-history/index.php')) {

		register_setting(
			'general',
			'simple_history_emails',
			array(
				'type' => 'string',
				'show_in_rest' => true,
				'sanitize_callback' => 'sanitize_text_field',
				'default' => get_option('admin_email'),
			)
		);
		add_settings_field(
			'bon_simple_history_emails',
			esc_html__( 'User emails to wiew Simple History plugin.', 'bon'),
			'simple_history_emails_html',
			'general',
		);
	}

}

/*  Rendering theme option fields
 */
function event_display_start_html() {
    $e_days = get_option( 'event_days', 14 );
	echo '<input type="number" name="event_days" id="event_days" size="4" min="1" max="365" step="1" value="' . $e_days . '">';
    echo  '<br>'.esc_html__( 'This setting is added by the BON-UW Theme. Sets standard number of days to display posts with Event functionality. You can override this for individual posts on post edit screen.', 'bon' );

}
function simple_history_emails_html() {
    $emails = get_option( 'simple_history_emails', get_option('admin_email') );
	echo '<input type="text" name="simple_history_emails" id="bon_simple_history_emails" value="' . $emails . '" class="regular-text code">';
    echo  '<br>'.esc_html__( 'This setting is added by the BON-UW Theme. Sets user emails allowed to see Simple History plugin.', 'bon' );
}

function bon_event_expire_type_html() {
    $draft_expired = get_option( 'event_expiring', '0' );
    $checked = ( isset( $draft_expired ) && $draft_expired === '1' ) ? 'checked' : '';
    echo '<input type="checkbox" name="event_expiring" id="event_expiring" value="1" ' . $checked . '>';
	echo  '<br>'.esc_html__( 'You can change default Event expiring action. Instead moving to Trash, expired Events will be saved as drafts. That way they can be reusable.', 'bon' );
}

/**
 * Adds a custom label field to navigation menu items.
 *
 * The value is used for the automatic first link inserted into a submenu
 * when the parent item has both a valid URL and child items.
 *
 * @param string       $item_id           Menu item ID.
 * @param WP_Post      $menu_item         Menu item object.
 * @param int          $depth             Menu item depth.
 * @param stdClass|null $args             Menu item arguments.
 * @param int          $current_object_id Current menu ID.
 */
function bon_nav_menu_overview_label_field(
        $item_id,
        $menu_item,
        $depth,
        $args,
        $current_object_id
) {
    $label = get_post_meta(
            (int) $item_id,
            '_bon_overview_link_label',
            true
    );
    ?>
    <div class="bon-overview-link-field description-wide field-bon-overview-link-label">
        <div class="bon-overview-link-heading">
		<span
                class="dashicons dashicons-admin-links"
                aria-hidden="true"
        ></span>

            <strong>
                <?php esc_html_e(
                        'Automatic submenu link',
                        'bon'
                ); ?>
            </strong>
        </div>

        <label
                for="edit-menu-item-bon-overview-link-label-<?php echo esc_attr( $item_id ); ?>"
        >
		<span class="bon-overview-link-label-text">
			<?php esc_html_e(
                    'First submenu link label',
                    'bon'
            ); ?>
		</span>

            <input
                    type="text"
                    id="edit-menu-item-bon-overview-link-label-<?php echo esc_attr( $item_id ); ?>"
                    class="widefat edit-menu-item-bon-overview-link-label"
                    name="menu-item-bon-overview-link-label[<?php echo esc_attr( $item_id ); ?>]"
                    value="<?php echo esc_attr( $label ); ?>"
                    placeholder="<?php echo esc_attr__(
                            'General information',
                            'bon'
                    ); ?>"
                    aria-describedby="bon-overview-link-description-<?php echo esc_attr( $item_id ); ?>"
            >
        </label>

        <p
                id="bon-overview-link-description-<?php echo esc_attr( $item_id ); ?>"
                class="description bon-overview-link-description"
        >
            <?php esc_html_e(
                    'This item’s address will be added automatically as the first link in the submenu. Leave this field empty to use “General information”.',
                    'bon'
            ); ?>
        </p>
    </div>
    <?php
}

add_action(
        'wp_nav_menu_item_custom_fields',
        'bon_nav_menu_overview_label_field',
        10,
        5
);

/**
 * Saves the custom overview-link label assigned to a menu item.
 *
 * @param int   $menu_id         Menu ID.
 * @param int   $menu_item_db_id Menu item ID.
 * @param array $args            Saved menu item arguments.
 */
function bon_save_nav_menu_overview_label(
        $menu_id,
        $menu_item_db_id,
        $args
) {
    if ( ! current_user_can( 'edit_theme_options' ) ) {
        return;
    }

    $field_name = 'menu-item-bon-overview-link-label';

    if (
            ! isset( $_POST[ $field_name ] ) ||
            ! is_array( $_POST[ $field_name ] ) ||
            ! array_key_exists(
                    $menu_item_db_id,
                    $_POST[ $field_name ]
            )
    ) {
        return;
    }

    $label = sanitize_text_field(
            wp_unslash(
                    $_POST[ $field_name ][ $menu_item_db_id ]
            )
    );

    if ( '' === $label ) {
        delete_post_meta(
                $menu_item_db_id,
                '_bon_overview_link_label'
        );

        return;
    }

    update_post_meta(
            $menu_item_db_id,
            '_bon_overview_link_label',
            $label
    );
}

add_action(
        'wp_update_nav_menu_item',
        'bon_save_nav_menu_overview_label',
        10,
        3
);