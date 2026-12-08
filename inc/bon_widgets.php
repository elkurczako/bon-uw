<?php
/*
 *  Widgets used in sidebar
 */

/**
 * Registering widgets
 */


function register_bon_widgets()
{
	load_theme_textdomain( 'bon', get_template_directory() . '/languages' );
	register_widget('Sibling_Pages');
	register_widget('Team_Members_Widget');
}
add_action('widgets_init', 'register_bon_widgets');


/**
 *  Classic Widget to display menu of sibling pages
 */
class Sibling_Pages extends WP_Widget
{
	public function __construct()
	{
		parent::__construct(
			'sibling_pages', // Base ID
			__('Sibling Pages', 'bon'), // Name
			array('description' => esc_html__('Tree of Child / Sibling pages for currently displayed page.', 'bon')) // Args - options
		);
	}
	public function form($instance) {
		echo '<p>'.esc_html__('Displays the tree of Child / Sibling pages for currently displayed page.', 'bon').'</p>';
	}
	public function update($new_instance, $old_instance) {
		return $new_instance;
	}
	public function widget($args, $instance)
	{
        if (is_page()) : // show sibling pages
	        $current_post = get_queried_object();
	        $current_post_id = $current_post->ID;

	        $top_level_parent = $current_post->post_parent;
	        if ( $top_level_parent > 0 ) {
		        $level_parent = $top_level_parent;
		        while ( $level_parent > 0 ) {
			        $second_level_parent = get_post_parent( $level_parent );
			        if ( null !== $second_level_parent ) {
				        $level_parent     = $second_level_parent->ID;
				        $top_level_parent = $level_parent;
			        } else {
				        $level_parent = 0;
			        }
		        }
	        } else {
		        $top_level_parent = $current_post_id;
	        }
	        $check_args = array(
		        'post_parent' => $top_level_parent, // Current post's ID
	        );
	        $children = get_children( $check_args );
	        // Check if the post has any child
	        if ( ! empty($children) ) {
		        extract( $args );

		        echo $before_widget;
			    echo $before_title . get_post( $top_level_parent )->post_title . $after_title;

		        echo '<!-- Content of Widget -->';


		        $query_args = array(   //first children
			        'post_type'   => 'page',
			        'post_parent' => $top_level_parent,
			        'post_status' => 'publish',
			        'orderby'     => 'menu_order',
			        'order'       => 'ASC'
		        );

		        $first_children = new WP_Query( $query_args );

		        if ( $first_children->have_posts() ) {
			        echo '<ul class="bon-widget-list"><!-- Sibling Pages -->';
			        while ( $first_children->have_posts() ) {
				        global $post;
				        $first_children->the_post();
				        $current    = ( $current_post_id === get_the_ID() );
				        $link_class = ( $current ) ? 'class="current" aria-current="page"' : '';

				        echo '<li><a href="' . get_permalink() . '" ' . $link_class . '>' . get_the_title() . '</a>';
				        $first_level_post = $post; // backup outer query $post

				        //inner loop
				        $child_query_args = array(   //second level children
					        'post_type'   => 'page',
					        'post_parent' => get_the_ID(),
					        'post_status' => 'publish',
					        'orderby'     => 'menu_order',
					        'order'       => 'ASC'
				        );
				        $second_children  = new WP_Query( $child_query_args );
				        if ( $second_children->have_posts() ) {
					        echo '<ul>';
					        while ( $second_children->have_posts() ) {
						        $second_children->the_post();
						        $current_child = ( $current_post_id === get_the_ID() );
								$class_parent = ( bon_page_has_children( get_the_ID() ) ) ? "page-has-children" : "";
						        $link_class    = ( $current_child ) ? 'class="current ' . $class_parent . '" aria-current="page"' : 'class="' . $class_parent . '"';
						        echo '<li><a href="' . get_permalink() . '" ' . $link_class . '>' . get_the_title() . '</a></li>';
					        }
					        echo '</ul>';
				        }
				        $second_children->reset_postdata();
				        //end of inner loop
				        $post = $first_level_post; //restore previous query $post
                        echo '</li>';
			        }
			        echo '</ul><!-- End of Sibling Pages -->';
		        }
		        $first_children->reset_postdata();
		        echo $after_widget;
	        }
        endif;
		if ( is_archive() || is_single()) : // show 2 levels of categories from common top level category
			$single = 0;
			$archive = 0;
            if ( is_archive()) $archive = get_queried_object();
            if ( is_single()) {
				$single = get_queried_object_id();
	            $archive = ( get_post_type( $single ) == 'post' ) ? get_the_category($single)[0] : false;
            }

			if ( ! $archive ) return;
			$top_level_parent = $archive;
			$level_parent = $archive->term_id;
			while ( $level_parent > 0 ) {
				$level_parent = $top_level_parent->parent;
				if ( 0 !== $level_parent ) {
					$top_level_parent = get_term($level_parent);
				}
			}
			if (isset($top_level_parent->slug) && $top_level_parent->slug === 'redakcyjne') return;
			extract( $args );
			echo $before_widget;
		    echo $before_title . '<a aria-current="page" href="' . get_term_link($top_level_parent) . '">' . $top_level_parent->name . '</a>' .  $after_title;

			$children = get_term_children($top_level_parent->term_id, $top_level_parent->taxonomy);
			echo '<ul class="bon-widget-list"><!-- Sibling Categories -->';
			if ( ! empty($children) ) {
				rsort($children);
				foreach ( $children as $child ) {

					$child_term = get_term( $child );
					if ( $child_term->parent === $top_level_parent->term_id ) {
						$html = '';
						$term_class = '';
						$inner_children = get_term_children( $child, 'category' );
						if ( ! empty( $inner_children ) ) {
							$html .= '<ul>';
							foreach ( $inner_children as $inner_child ) {
								$inner_child_term = get_term( $inner_child );
								$term_class = ( $inner_child_term->term_id === $archive->term_id ||  post_is_in_a_subcategory( $inner_child_term->term_id, $single ) ) ? 'current' : '';
								$aria_current_child = ( 'current' === $term_class ) ? 'aria-current="page"' : '';
								if ( $inner_child_term->parent === $child_term->term_id ) {
									$html .= '<li><a class="' . $term_class . '" ' . $aria_current_child . ' href="' . get_term_link( $inner_child_term ) . '">' . $inner_child_term->name . '</a></li>';
								}
							}
							$html .= '</ul>';
						}
						if ( '' === $term_class) {
							$term_class = ( $child_term->term_id === $archive->term_id || post_is_in_a_subcategory( $child_term->term_id, $single  ) ) ? 'current' : '';
						}
						$aria_current = ('current' === $term_class ) ? 'aria-current="page"' : '';
						echo '<li><a class="' . $term_class . '" ' . $aria_current . ' href="' . get_term_link( $child_term ) . '">' . $child_term->name . '</a>';
						echo $html;
						echo '</li>';
					}
				}
			} else { //we are in top level category so displaying all top level categories only
				$top_level_terms = get_terms( array(
					'taxonomy' => $top_level_parent->taxonomy,
					'hide_empty' => true,
					'parent' => 0,
				));
				foreach ( $top_level_terms as $term ) {
					if ( $term->slug === 'redakcyjne' ) continue;
					$current = ( $term->term_id === $archive->term_id ) ? 'current' : '';
					$aria_current = ('current' === $current ) ? 'aria-current="page"' : '';
					echo '<li><a class="'.$current.'" '.$aria_current.' href="' . get_term_link( $term ) . '">' . $term->name . '</a></li>';
				}
			}
			echo '</ul><!-- End of Sibling Categories -->';
        endif;
	}
}

if ( ! function_exists( 'post_is_in_a_subcategory' ) ) {
	function post_is_in_a_subcategory( $categories, $_post = null ) {
		foreach ( (array) $categories as $category ) {
			// get_term_children() only accepts integer ID
			$subcats = get_term_children( (int) $category, 'category' );
			if ( $subcats && in_category( $subcats, $_post ) )
				return true;
		}
		return false;
	}
}

class Team_Members_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'team_members_widget',
			esc_html__('Team Members Widget', 'bon'),
			array('description' => esc_html__('Displays a list of team members based on the current post or category.', 'bon'))
		);
	}

	public function widget($args, $instance) {
		$current_id = get_queried_object_id();

		if ( is_customize_preview() ) {
			$people_array['people'] = get_posts( array(
				'post_type'=> 'person',
				'orderby' => 'rand',
				'posts_per_page' => '1',
				'fields' => 'ids',
			) );
			$people_array['title'] = esc_html__('Team Members', 'bon');
			write_log($people_array);
		}
		else if (is_category()) {
			if (function_exists('pll_get_term') && get_option('WPLANG') !== get_locale()) {
				$current_id = pll_get_term($current_id);
			}
			$people_array = get_term_meta($current_id, 'bon_people', true);
		} else {
			if (function_exists('pll_get_post') && get_option('WPLANG') !== get_locale()) {
				$current_id = pll_get_post($current_id);
			}
			$people_array = get_post_meta($current_id, 'bon_people', true);
		}

		if ( is_customize_preview() || ( (is_single() || is_page() || is_category()) && !empty($people_array) ) ) {
			echo $args['before_widget'];
			$widget_title = empty( $people_array['title'] ) ? esc_html__('Team Members', 'bon') : esc_html($people_array['title']);
			echo '<section class="widget widget_block">';
			echo $args['before_title'] . apply_filters( 'widget_title', $widget_title ) . $args['after_title'];

			foreach ($people_array['people'] as $person_id) {
				$person_post = get_post($person_id);
				if (
					$person_post
					&& 'person' === $person_post->post_type
					&& 'publish' === $person_post->post_status
					&& '' === $person_post->post_password
				) {
					echo apply_filters( 'the_content', $person_post->post_content );
				}
			}
			echo '</section>';
			echo $args['after_widget'];
		}
	}

	public function form($instance) {
		echo '<p>'.esc_html__('This widget automatically fetches team members based on the current category or post.', 'bon').'</p>';
	}

	public function update($new_instance, $old_instance) {
		return $new_instance;
	}
}