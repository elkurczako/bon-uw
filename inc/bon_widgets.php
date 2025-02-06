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
	register_widget('BON_Widget_Title');
	register_widget('Sibling_Pages');
}
add_action('widgets_init', 'register_bon_widgets');

/**
 *  Really silly widget to display widgets headings/titles
 *  Use this because block headings are compatible with Polylang Pro only
 */

class BON_Widget_Title extends WP_Widget {

	public function __construct()
	{
		parent::__construct(
			'bon_widget_title', // Base ID
			__('Widget Title', 'bon'), // Name
			array('description' => esc_html__('Title/Heading you can use on multilingual pages without Polylang Pro', 'bon')) // Args - options
		);
	}

	public function widget( $args, $instance ) {
		echo $args['before_widget'];
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
		}
		echo $args['after_widget'];
	}
	public function form( $instance ) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'enter heading text', 'bon' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_attr_e( 'Heading:', 'bon' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<?php
	}
	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';

		return $instance;
	}
} // Class WidgetTitle




/**
 *  Widget to display menu of sibling pages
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

	public function widget($args, $instance)
	{
        if (is_page()) :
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
			        echo '<ul class="bon-widget-list">';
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
	}
}

