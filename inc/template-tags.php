<?php
/**
 * Custom template tags for this theme
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package bon
 */

if ( ! function_exists( 'bon_posted_on' ) ) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function bon_posted_on() {
		$time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
		if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);

		$posted_on = sprintf( esc_html_x( 'Posted on %s', 'post date', 'bon' ), $time_string );

		echo '<span class="posted-on">' . $posted_on . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'bon_posted_by' ) ) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function bon_posted_by() {
		$byline = sprintf(
			/* translators: %s: post author. */
			esc_html_x( 'by %s', 'post author', 'bon' ),
			'<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>'
		);

		echo '<span class="byline"> ' . $byline . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

	}
endif;

if ( ! function_exists( 'bon_entry_header_meta' ) ) :
	/**
	 * Prints HTML with meta information for the categories and post edit link.
	 */
	function bon_entry_header_meta() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$categories_list = get_the_category_list( esc_html__( ', ', 'bon' ) );
			if ( $categories_list ) {
				/* translators: 1: list of categories. */
				printf( '<span class="cat-links">' . esc_html__( 'in %1$s', 'bon' ) . '</span>', $categories_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}
	}
endif;

if ( ! function_exists( 'bon_entry_footer' ) ) :
	/**
	 * Prints HTML with meta information for the tags.
	 */
	function bon_entry_footer() {
		// Hide category and tag text for pages.
		if ( 'post' === get_post_type() ) {
			/* translators: used between list items, there is a space after the comma */
			$tags_list = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'bon' ) );
			if ( $tags_list ) {
				/* translators: 1: list of tags. */
				printf( '<span class="tags-links">' . esc_html__( 'Tagged %1$s', 'bon' ) . '</span>', $tags_list ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}
	}
endif;

if ( ! function_exists( 'bon_post_thumbnail' ) ) :
	/**
	 * Displays an optional post thumbnail.
	 *
	 * Wraps the post thumbnail in an anchor element on index views, or a div
	 * element when on single views.
	 */
	function bon_post_thumbnail() {
		if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
			return;
		}

		if ( is_singular() ) :
			?>

			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div><!-- .post-thumbnail -->

		<?php else : ?>

			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php
					the_post_thumbnail(
						'post-thumbnail',
						array(
							'alt' => the_title_attribute(
								array(
									'echo' => false,
								)
							),
						)
					);
				?>
			</a>

			<?php
		endif; // End is_singular().
	}
endif;

if ( ! function_exists( 'wp_body_open' ) ) :
	/**
	 * Shim for sites older than 5.2.
	 *
	 * @link https://core.trac.wordpress.org/ticket/12563
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
endif;

if ( ! function_exists('the_bon_custom_logo') ) {
    function the_bon_custom_logo( $theme_mod = '' ) {
	    $logo_img_id = get_theme_mod($theme_mod, '');
	    $logo_img_id_inv = get_theme_mod($theme_mod . '_inv', ''); //logo for dark color scheme
	    if ($logo_img_id !== '') {
		    $logo_link = '';
		    $image_alt = '';
            switch ($theme_mod) {
                case 'custom_logo':
	                $logo_link = get_home_url();
                    $image_alt = get_bloginfo('name') . ' – ' . esc_html__( 'Home page', 'bon');
                    break;
                case 'custom_logo_additional':
	                $logo_link = get_theme_mod('custom_logo_additional_link', '');
	                $image_alt = get_post_meta( $logo_img_id, '_wp_attachment_image_alt', true );
                    break;
            }

		    $logo_img = wp_get_attachment_image_url($logo_img_id, 'full');
		    $logo_img_inv = wp_get_attachment_image_url($logo_img_id_inv, 'full');
            if ( $logo_img ) { // displaying only when logo image is set
                echo '<div id="' . $theme_mod . '" class="custom-logo" aria-label="' . $image_alt . '">';
                if ( "" !== $logo_link ) echo '<a class="custom-logo-link" href="' . $logo_link . '" aria-labelledby="' . $theme_mod . '">';
                if ( "" !== $logo_link ) echo '</a>';
                echo '</div>';
                echo '<style>';
                echo ' #' . $theme_mod . '{ background-image: url("' . $logo_img . '");} ';
                if ($logo_img_inv) {
                    echo '.nd-contrast, .nd-dark {' . ' #' . $theme_mod . '{ background-image: url("' . $logo_img_inv . '");} ';
                    echo '@media (prefers-color-scheme: dark) { #' . $theme_mod . '{ background-image: url("' . $logo_img_inv . '"); }';
                }
                echo '</style>';
            }
	    }
    }
}

if ( ! function_exists('archive_control')) {
    function archive_control( $post_id = false ) {
	    $archive_layout = get_archive_layout();
        $listView = ($archive_layout === 'list') ? 'true' : 'false';
        $gridView = ($archive_layout !== 'list') ? 'true' : 'false';
        ?>
        <div class="archive-control">
            <span class="archive-control-label sr-only"><?php esc_html_e('Change view', 'bon');?></span>
            <button type="button" class="control-btn button button-primary" id="list-view-btn" aria-pressed="<?php echo $listView; ?>"><img src="<?php echo get_template_directory_uri() . '/images/list-icon.svg'; ?>" alt="<?php esc_html_e('List view', 'bon'); ?>" ></button>
            <button type="button" class="control-btn button button-primary" id="grid-view-btn" aria-pressed="<?php echo $gridView; ?>"><img src="<?php echo get_template_directory_uri() . '/images/grid-icon.svg'; ?>" alt="<?php esc_html_e('Grid view', 'bon'); ?>" ></button>
	        <?php
	        if ( $post_id ) {
		        echo '<h2 class="page-children-title">' . esc_html__( 'In this topic:', 'bon' ) . '</h2>';
	        }
	        ?>
        </div>
    <?php
    }
}

if ( ! function_exists('get_archive_layout')) {
    function get_archive_layout() {
	    $archive_layout = get_theme_mod('archive_view', 'grid');
	    if (isset($_COOKIE['ArchView'])) {
		    $archive_layout = $_COOKIE['ArchView'];
	    }
	    return $archive_layout;
    }
}

if ( ! function_exists( 'page_children_list')) {
    function page_children_list() {
        if ( is_page() ) {
	        $post_id = get_queried_object_id();
	        $display = ( get_post_meta( $post_id, 'display_children', true ) === '1' );

	        if ( $display ) {

		        $args = array(
			        'post_type'   => 'page',
			        'post_parent' => $post_id,
                    'orderby'     => 'menu_order',
                    'order'       => 'ASC',
			        'posts_per_page'=>-1
		        );

		        $child_pages = new WP_Query( $args );

		        if ( $child_pages->have_posts() ) {
			        $archive_layout = get_archive_layout();
			        archive_control( $post_id );
			        echo '<div id="post-list" class="' . esc_attr( $archive_layout ) . '">';
			        while ( $child_pages->have_posts() ) {
				        $child_pages->the_post();
				        get_template_part( 'template-parts/content-archive', get_post_type() );
			        }
			        echo '</div>';
		        }

		        wp_reset_postdata();
	        }
        }
    }
}