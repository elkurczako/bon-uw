<?php
/*
 * Projekty post type
 */

function register_bon_smart_panel() {

	/**
	 * Post Type: Smart Panel - Tabbed panels to insert on home page
	 */

	$labels = [
		"name" => esc_html__( "Smart Panel", "bon" ),
		"singular_name" => esc_html__( "Smart Panel", "bon" ),
		"menu_name" => esc_html__( "Smart Panels", "bon" ),
		"all_items" => esc_html__( "All Smart Panels", "bon" ),
		"add_new" => esc_html__( "New", "bon" ),
		"add_new_item" => esc_html__( "New Smart Panel", "bon" ),
		"edit_item" => esc_html__( "Edit Smart Panel", "bon" ),
		"new_item" => esc_html__( "New Smart Panel", "bon" ),
		"view_item" => esc_html__( "View Smart Panel", "bon" ),
		"view_items" => esc_html__( "View Smart Panels", "bon" ),
		"search_items" => esc_html__( "Search Smart Panels", "bon" ),
		"not_found" => esc_html__( "No Smart Panel found", "bon" ),
		"not_found_in_trash" => esc_html__( "No Smart Panel found in trash", "bon" ),
		"parent" => esc_html__( "Parent Smart Panel:", "bon" ),
		"featured_image" => esc_html__( "Smart Panel ", "bon" ),
		"set_featured_image" => esc_html__( "Set Smart Panel ", "bon" ),
		"remove_featured_image" => esc_html__( "Delete Smart Panel ", "bon" ),
		"use_featured_image" => esc_html__( "Use as Smart Panel ", "bon" ),
		"archives" => esc_html__( "Smart Panel Archives", "bon" ),
		"insert_into_item" => esc_html__( "Insert into Smart Panel", "bon" ),
		"uploaded_to_this_item" => esc_html__( "Uploaded to this Smart Panel", "bon" ),
		"filter_items_list" => esc_html__( "Filter Smart Panels List", "bon" ),
		"items_list_navigation" => esc_html__( "Smart Panels List Navigation", "bon" ),
		"items_list" => esc_html__( "Smart Panels List", "bon" ),
		"attributes" => esc_html__( "Smart Panel Attributes", "bon" ),
		"name_admin_bar" => esc_html__( "New Smart Panel", "bon" ),
		"item_published" => esc_html__( "Smart Panel published", "bon" ),
		"item_published_privately" => esc_html__( "Private Smart Panel published", "bon" ),
		"item_reverted_to_draft" => esc_html__( "Smart Panel saved as draft", "bon" ),
		"item_scheduled" => esc_html__( "Smart Panel scheduled", "bon" ),
		"item_updated" => esc_html__( "Smart Panel updated.", "bon" ),
		"parent_item_colon" => esc_html__( "Parent Smart Panel:", "bon" ),
	];

	$args = [
		"label" => esc_html__( "Smart Panels", "bon" ),
		"labels" => $labels,
		"description" => esc_html__( "Smart Panels - tabbed interface", "bon" ),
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
		"capability_type" => "post",
		"map_meta_cap" => true,
		"hierarchical" => false,
		"can_export" => true,
		"rewrite" => [ "slug" => "smart_panel", "with_front" => true ],
		"query_var" => true,
		"supports" => ['title'],
		"taxonomies" => [ "smartpanel_addon" ],
		"show_in_graphql" => false,
	];

	register_post_type( "smart_panel", $args );
}

add_action( 'init', 'register_bon_smart_panel' );

function bon_add_smart_panel_metabox() {
	$screens = [ 'smart_panel' ];
	foreach ( $screens as $screen ) {
		add_meta_box(
			'smartpanel_composer',   // Unique ID
			__('Tab Panel Composer', 'bon'),      // Box title
			'smartpanel_composer_html',  // Content callback, must be of type callable
			$screen ,              // Post type
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'bon_add_smart_panel_metabox' );

/**
 * Metabox for Smart Boxes creation on Smart Box Section edit screen
 */
function smartpanel_composer_html( $post ) {
	global $post;
    $moveIco = '<svg width="32.454mm" height="21.573mm" version="1.1" viewBox="0 0 32.454 21.573" xml:space="preserve" xmlns="http://www.w3.org/2000/svg" style="transform: rotate(%ddeg);"><path d="m18.149 21.156c-0.92732-0.72942-0.97603-1.309-0.90938-10.82 0.0607-8.6626 0.0735-8.9107 0.48919-9.4704 0.46688-0.62869 1.5741-1.0123 2.3456-0.81269 0.64926 0.16798 11.359 8.7185 11.942 9.5349 0.54908 0.76804 0.58188 1.5033 0.10076 2.2591-0.30115 0.47309-8.6721 7.3531-11.129 9.147-0.97113 0.70901-2.0643 0.77125-2.8393 0.16165zm6.407-7.1364c2.1152-1.6907 3.8458-3.1485 3.8458-3.2396 0-0.17455-7.6012-6.3136-7.8173-6.3136-0.0691 0-0.12569 2.8411-0.12569 6.3136s0.0566 6.3136 0.12569 6.3136c0.0691 0 1.8563-1.3833 3.9715-3.0741zm-20.126 2.9117c-1.936-0.69317-2.9397-1.5861-3.9453-3.5099-0.38714-0.74059-0.4773-1.2329-0.48377-2.6414-7e-3 -1.5025 0.0658-1.8715 0.5507-2.7936 0.30726-0.58434 0.89443-1.3982 1.3048-1.8086 2.4496-2.4496 6.661-2.4374 9.1249 0.02648 2.4639 2.4639 2.4761 6.6753 0.0265 9.1249-1.7148 1.7148-4.4216 2.3741-6.5778 1.6021zm3.2646-3.1705c2.0926-0.87434 2.6027-3.6177 0.97533-5.2451-1.3211-1.3211-3.2075-1.3211-4.5286 0-2.5186 2.5186 0.26042 6.621 3.5532 5.2451z" fill="#2271b1" stroke-width=".76976"/></svg>';
    $removeIco = '<svg width="32.454mm" height="21.573mm" version="1.1" viewBox="0 0 32.454 21.573" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><path d="m23.67 3.2691a10.719 10.578 45 0 0-15.047-0.038003 10.719 10.578 45 0 0 0.13666 15.047 10.719 10.578 45 0 0 15.047 0.0877l0.0486-0.04933a10.719 10.578 45 0 0-0.18599-15.048zm-2.2794 2.3028a7.4359 7.3379 45 0 1 0.12862 10.438l-0.03362 0.03435a7.4359 7.3379 45 0 1-10.438-0.061025 7.4359 7.3379 45 0 1-0.095006-10.438 7.4359 7.3379 45 0 1 10.438 0.026675zm-0.81669 0.86784c-0.66006-0.66006-1.8915-0.49097-2.761 0.37856l-1.5855 1.5855-1.5855-1.5855c-0.86953-0.86953-2.1006-1.0383-2.7607-0.3782-0.66006 0.66006-0.4917 1.8915 0.37783 2.761l1.5855 1.5855-1.5855 1.5855c-0.86953 0.86953-1.0383 2.1006-0.3782 2.7607 0.66006 0.66006 1.8915 0.4917 2.761-0.37783l1.5855-1.5855 1.5855 1.5855c0.86953 0.86953 2.101 1.0379 2.761 0.37783 0.66006-0.66006 0.49134-1.8911-0.3782-2.7607l-1.5855-1.5855 1.5855-1.5855c0.86953-0.86953 1.0383-2.1013 0.3782-2.7614z" fill="#b12222" stroke-dashoffset=".37795" stroke-width=".25947"/></svg>';
    $addIco = '<svg width="32.454mm" height="21.573mm" version="1.1" viewBox="0 0 32.454 21.573" xml:space="preserve" xmlns="http://www.w3.org/2000/svg"><path d="m26.805 10.734a10.719 10.578 90 0 0-10.613-10.667 10.719 10.578 90 0 0-10.543 10.736 10.719 10.578 90 0 0 10.578 10.702l0.06925-5.16e-4a10.719 10.578 90 0 0 10.509-10.772zm-3.2401 0.01655a7.3379 7.4359 0 0 1-7.2898 7.4717l-0.04806 5.16e-4a7.3379 7.4359 0 0 1-7.3376-7.4239 7.3379 7.4359 0 0 1 7.3136-7.448 7.3379 7.4359 0 0 1 7.3619 7.3996zm-1.1911 0.03617c0-0.93347-0.99032-1.6847-2.22-1.6846h-2.2422v-2.2422c0-1.2297-0.75116-2.2195-1.6847-2.2195-0.93347 0-1.6852 0.98981-1.6852 2.2195v2.2422h-2.2422c-1.2297 0-2.2195 0.75116-2.2195 1.6847 0 0.93346 0.98981 1.6852 2.2195 1.6852h2.2422v2.2422c0 1.2297 0.75173 2.2195 1.6852 2.2195 0.93347 0 1.6846-0.98978 1.6847-2.2195v-2.2422h2.2422c1.2297 0 2.22-0.75166 2.22-1.6852z" fill="#2271b1" stroke-dashoffset=".37795" stroke-width=".25947"/></svg>';
    wp_nonce_field( 'bon_save_smart_panel_' . $post->ID, 'smartpanel_nonce', false );
    $slider_mode = get_post_meta( $post->ID, 'slider_mode', true );
    $configuration = bon_get_smart_panel_config( $post->ID );

    if ( empty( $configuration ) ) {
        $configuration = array(
                '' => array( 'content' => '', 'image' => 0 ),
        );
    }

    $tab_count = count( $configuration );
    ?>
        <input type="hidden" name="tab-count" id="tab-count" value="<?php echo $tab_count; ?>">
	<div id="tab-tool">
        <label for="slider_mode" style="display: inline-flex;flex-direction: column;vertical-align: top;"><?php esc_html_e( 'Slider mode', 'bon' );?>
        <div class="checkbox-switch">
            <input type="checkbox" name="slider_mode" id="slider_mode" value="yes" <?php if ($slider_mode) echo 'checked';?> >
            <span class="checkbox-slider square"></span>
        </div>
        </label>
		<button id="add-new-tab"type="button" ><?php esc_html_e( 'Add New Tab', 'bon' );?><?php echo $addIco; ?></button>
        <button class="tab-shift" type="button" data-shift="left"><?php esc_html_e( 'Move left', 'bon' );?><?php printf($moveIco, 180); ?></button>
        <button class="tab-shift" type="button" data-shift="right"><?php esc_html_e( 'Move right', 'bon' );?><?php printf($moveIco, 0) ?></button>
        <button id="tab-remove" type="button"><?php esc_html_e( 'Remove this Tab', 'bon' ); ?><?php echo $removeIco; ?></button>
        <span class="tabpanel-info"><?php esc_html_e( 'Shortcode for this Smart Panel (click to copy to clipboard)', 'bon' );?>:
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
                [smart_panel panel_id=<?php echo $post->ID ?>]
            </button>
        </span>
    </div>
    <?php
        // standard tab panel only in admin
        echo '<div id="tablist" role="tablist" class="smart-panel" data-last-tab-no="'. esc_attr( (string) $tab_count ) .'" aria-label="' .  esc_attr__( 'Tab List', 'bon' ) . '" aria-orientation="horizontal">';
            echo '<div id="tab-list">';
            $tab_no = 1;
            while ($tab_no <= $tab_count) {
                foreach ( $configuration as $tab => $tabpanel ) {
                    echo '<a href="#" id="tab-'.$tab_no.'" class="tab" role="tab" aria-controls="tabpanel-'.$tab_no.'" aria-selected="false"><input type="text" name="tabtitle-'.$tab_no.'" value="'.esc_attr( $tab ).'"></a>';
                    $tab_no++;
                }
            }
            echo '</div>';
            $tab_no = 1;
            $tab_title = ($slider_mode) ? esc_html__('Slide', 'bon') : esc_html__('Panel', 'bon');
            while ($tab_no <= $tab_count) {
                foreach ( $configuration as $tab => $tabpanel ) {
                    $image = '';
                    $image_ID = 0;
                    $tab_content = (isset($tabpanel['content'])) ? $tabpanel['content'] : '';
                    if (isset($tabpanel['image']) && $tabpanel['image'] !== 0) {
                        $image_ID = $tabpanel['image'];
                        $image = '<img class="custom_media_image"  alt="'. sprintf(esc_html_x('%1$s image', 'slide or tab image' ,'bon'), $tab_title.' '.$tab_no ).'" src="'.esc_url( wp_get_attachment_image_url($image_ID, 'full') ).'" />';
	                }
                    echo '<div id="tabpanel-'.$tab_no.'" class="tabpanel" role="tabpanel" aria-labelledby="tab-'.$tab_no.'">';
	                echo '<p class="tabpanel-image-controls">';
                    echo '<label for="panel_image_id-'.$tab_no.'"><strong>' . sprintf(esc_html__('%1$s %2$d Image', 'bon'), $tab_title, $tab_no) . '</strong></label>';
                    echo '<input type="hidden" id="panel_image_id-'.$tab_no.'" name="panel_image_id-'.$tab_no.'" class="custom_media_url" value="'.$image_ID.'">';
                    echo '<input type="button" class="button button-secondary taxonomy_media_button" id="panel_media_button-'.$tab_no.'" name="taxonomy_media_button-'.$tab_no.'" value="' . esc_html__('Add Image', 'bon') . '">';
                    echo '<input type="button" class="button button-secondary taxonomy_media_remove" id="panel_media_remove-'.$tab_no.'" name="taxonomy_media_remove-'.$tab_no.'" value="' . esc_html__('Remove Image', 'bon') . '">';
	                echo '</p><p>';
                    echo '<textarea id="tabeditor-'.$tab_no.'" name="tabeditor-'.$tab_no.'" cols="40" rows="20">'. esc_textarea( $tab_content ) .'</textarea>';
	                echo '<span class="panel_image_wrapper" id="panel_image_wrapper-'.$tab_no.'">'.$image.'</span></p>';
                    echo '</div>';
                    $tab_no++;
                }
            }
        echo '</div>';
    echo '<div id="temp-element"></div>';
}

/**
 *  Saving post type smart_panel
 */
add_action( 'save_post_smart_panel', 'bon_save_smart_panel' );

function bon_save_smart_panel( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    $nonce = $_POST['smartpanel_nonce'] ?? '';

    if (
            ! is_string( $nonce )
            || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'bon_save_smart_panel_' . $post_id )
            || ! current_user_can( 'edit_post', $post_id )
            || ! isset( $_POST['tab-count'] )
    ) {
        return;
    }

    $tab_list = array();

    foreach ( $_POST as $field => $raw_title ) {
        if ( 0 !== strpos( (string) $field, 'tabtitle-' ) ) {
            continue;
        }

        $tab_no = substr( $field, 9 );
        $raw_html = $_POST[ 'tabeditor-' . $tab_no ] ?? null;
        $raw_image = $_POST[ 'panel_image_id-' . $tab_no ] ?? '0';

        if ( ! is_string( $raw_title ) || ! is_string( $raw_html ) || ! is_string( $raw_image ) ) {
            return;
        }

        $title = sanitize_text_field( wp_unslash( $raw_title ) );
        $tab_list[ $title ] = array(
                'content' => wp_kses_post( wp_unslash( $raw_html ) ),
                'image'   => absint( $raw_image ),
        );
    }

    if ( empty( $tab_list ) ) {
        return;
    }

    $json = wp_json_encode( $tab_list );

    if ( false === $json ) {
        return;
    }

    update_post_meta( $post_id, '_bon_smart_panel_config', wp_slash( $json ) );
    update_post_meta( $post_id, 'slider_mode', isset( $_POST['slider_mode'] ) );
}

function bon_get_smart_panel_config( $post_id ) {
    $json = get_post_meta( $post_id, '_bon_smart_panel_config', true );
    $tabs = is_string( $json ) ? json_decode( $json, true ) : null;

    if ( ! is_array( $tabs ) ) {
        return array();
    }

    foreach ( $tabs as $tab ) {
        if (
                ! is_array( $tab )
                || ! isset( $tab['content'], $tab['image'] )
                || ! is_string( $tab['content'] )
                || ! is_int( $tab['image'] )
                || $tab['image'] < 0
        ) {
            return array();
        }
    }

    return $tabs;
}

/**
 * Enqueue the media library
 */
add_action('admin_enqueue_scripts', 'cewis_load_media');
function cewis_load_media()
{
	wp_enqueue_media();
}

/**
 * Add admin script to handle media selection
 */
add_action('admin_footer', 'bon_add_custom_media_script');
function bon_add_custom_media_script()
{ ?>
    <script>jQuery( function ($) {
            function taxonomyMediaUpload(buttonClass) {
                let customMedia = true,
                    originalAttachment = wp.media.editor.send.attachment;
                $('body').on('click', buttonClass, function (e) {
                    const buttonId = '#' + $(this).attr('id');
                    //var sendAttachment = wp.media.editor.send.attachment;
                    const button = $(buttonId);
                    customMedia = true;
                    wp.media.editor.send.attachment = function (props, attachment) {
                        if (customMedia) {
                            const currentPanel = document.querySelector('.tabpanel.active');
                            const imageID = currentPanel.querySelector('input[id^="panel_media_button"]').previousElementSibling;
                            const panelID = imageID.id.slice(-1);
                            $(imageID).val(attachment.id);
                            const wrapper = document.querySelector('#panel_image_wrapper-' + panelID);
                            $(wrapper).html('<img class="custom_media_image" src="" alt="" />');
                            $(wrapper.querySelector('.custom_media_image')).attr('src', attachment.url).css('display', 'block');
                        } else {
                            return originalAttachment.apply(buttonId, [props, attachment]);
                        }
                    }
                    wp.media.editor.open(button);
                    return false;
                });
            }

            taxonomyMediaUpload('.taxonomy_media_button.button');

            $('body').on('click', '.taxonomy_media_remove', function (e) {
                const removeBtn = e.target;
                const imageID = removeBtn.parentNode.querySelector('[type="hidden"]');
                const panelID = imageID.id.slice(-1);

                $(imageID).val('');
                $('#panel_image_wrapper-' + panelID).html('<img class="custom_media_image"  alt="" src="" />');
            });

            $(document).ajaxComplete(function (event, xhr, settings) {
                const currentPanel = document.querySelector('.tabpanel.active');
                const queryStringArr = settings.data.split('&');
                if ($.inArray('action=add-tag', queryStringArr) !== -1) {
                    const xml = xhr.responseXML;
                    let $response = $(xml).find('term_id').text();
                    if ($response !== "") {
                        $( currentPanel.id + ' .panel_image_wrapper').html('');
                    }
                }
            });
        });</script> <?php
}

