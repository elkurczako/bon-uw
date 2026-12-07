<?php
/**
 * Template part for displaying posts on archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package bon
 */
global $post;
$is_event = (get_post_meta(get_the_ID(), 'event_post', true) === '1') ? "bon-event" : '';
$sticky = ( is_sticky() ) ? 'bon-sticky' : '';
echo '<article id="post-'. get_the_ID() . '" ';
post_class( array( $is_event, $sticky )	);
echo'>';
	echo '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark" class="archive-entry ';
	if (!has_post_thumbnail() && 'person' !== get_post_type() ) echo 'no-thumbnail';
	echo '">';
		if (is_search()) {
			echo '<span class="thumbnail-overlay-text">';
			if ( !is_page() && !is_front_page() && 0 < count(get_the_category())) {
				echo esc_html__( 'category:', 'bon'  ) . ' ' . get_the_category()[0]->name ;
			} else {
				$post_type = get_post_type();
				if ( 'person' === $post_type ) {
					echo esc_html__( 'person', 'bon'  );
				} else {
					echo esc_html__( 'page', 'bon' );
				}
			}
			echo '</span>';
		}
		echo '<span class="archive-post-thumbnail">';
			if (!has_post_thumbnail()) {
				if ('person' === get_post_type() ) {
					$doc = new DOMDocument();
					@$doc->loadHTML($post->post_content, LIBXML_NOERROR );
					$tags = $doc->getElementsByTagName('img');
					echo '<img width="2456" height="1044" src="' . esc_url( $tags[0]->getAttribute('src') ) . '" class="attachment-large size-large lazyautosizes lazyloaded" alt="">';
				} else {
					$default_thumbnail_id = get_theme_mod( 'default_thumbnail', 0 );
					echo wp_get_attachment_image( $default_thumbnail_id, 'large' );
				}
			}
			the_post_thumbnail();
		echo '</span>';
		echo '<span class="archive-entry-content">';
			echo '<h2 class="archive-entry-title">' . bon_trim_words( get_the_title(), 7, "...", 68). '</h2>';
			if ( !is_page(get_the_ID()) ) echo '<span class="archive-entry-date">' . get_the_date() . '</span>';
			echo  '<p class="archive-excerpt">' . bon_trim_words(get_the_excerpt(), 12, "...", 140) . '</p>';
		echo '</span>';
	echo '</a>';
echo '</article>';
