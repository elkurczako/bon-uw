<?php

class BON_Nav_Walker extends Walker_Nav_Menu {

	private string $pending_submenu_id = '';
	private ?array $pending_overview_link = null;

	/**
	 * Returns the label for the automatic first submenu link.
	 *
	 * @param WP_Post $menu_item Menu item object.
	 * @return string
	 */
	private function get_overview_link_label( $menu_item ): string {
		$label = get_post_meta(
			(int) $menu_item->ID,
			'_bon_overview_link_label',
			true
		);

		if ( ! is_string( $label ) || '' === trim( $label ) ) {
			return __( 'General information', 'bon' );
		}

		return $label;
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		// function copied from original parent class
		$menu_item = $data_object;

		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
		} else {
			$t = "\t";
		}
		$indent = ( $depth ) ? str_repeat( $t, $depth ) : '';

		$classes   = empty( $menu_item->classes ) ? array() : (array) $menu_item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$submenu_id = $has_children
			? 'submenu-' . $menu_item->ID
			: '';
		$menu_item_url = trim( (string) $menu_item->url );

		$has_overview_link = $has_children
		                     && '' !== $menu_item_url
		                     && '#' !== $menu_item_url;
		$classes[] = 'menu-item-' . $menu_item->ID;
		$args = apply_filters( 'nav_menu_item_args', $args, $menu_item, $depth );
		$class_names = implode( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $menu_item, $args, $depth ) );
		$id = apply_filters( 'nav_menu_item_id', 'menu-item-' . $menu_item->ID, $menu_item, $args, $depth );
		$li_atts          = array();
		$li_atts['id']    = ! empty( $id ) ? $id : '';
		$li_atts['class'] = ! empty( $class_names ) ? $class_names : '';
		$li_atts       = apply_filters( 'nav_menu_item_attributes', $li_atts, $menu_item, $args, $depth );
		$li_attributes = $this->build_atts( $li_atts );
		$output .= $indent . '<li' . $li_attributes . '>';
		$atts           = array();
		$atts['title']  = ! empty( $menu_item->attr_title ) ? $menu_item->attr_title : '';
		$atts['target'] = ! empty( $menu_item->target ) ? $menu_item->target : '';
		if ( '_blank' === $menu_item->target && empty( $menu_item->xfn ) ) {
			$atts['rel'] = 'noopener';
		} else {
			$atts['rel'] = $menu_item->xfn;
		}
		if ( ! empty( $menu_item->url ) ) {
			if ( get_privacy_policy_url() === $menu_item->url ) {
				$atts['rel'] = empty( $atts['rel'] ) ? 'privacy-policy' : $atts['rel'] . ' privacy-policy';
			}

			$atts['href'] = $menu_item->url;
		} else {
			$atts['href'] = '';
		}
		$atts['aria-current'] = $menu_item->current ? 'page' : '';
		$atts       = apply_filters( 'nav_menu_link_attributes', $atts, $menu_item, $args, $depth );
		$attributes = $this->build_atts( $atts );
		$title = apply_filters( 'the_title', $menu_item->title, $menu_item->ID );
		$title = apply_filters( 'nav_menu_item_title', $title, $menu_item, $args, $depth );

		$item_output = $args->before;

		if ( $has_children ) {
			$this->pending_submenu_id = $submenu_id;
			$this->pending_overview_link = null;

			if ( $has_overview_link ) {
				$this->pending_overview_link = array(
					'attributes' => $attributes,
					'label'      => $this->get_overview_link_label( $menu_item ),
				);
			}

			$item_output .= sprintf(
				'<button type="button" class="submenu-toggle" aria-expanded="false" aria-controls="%s">',
				esc_attr( $submenu_id )
			);
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</button>';
		} else {
			$item_output .= '<a' . $attributes . '>';
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</a>';
		}

		$item_output .= $args->after;
		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );

	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$indent = str_repeat( "\t", $depth );

		$submenu_id = $this->pending_submenu_id;
		$this->pending_submenu_id = '';

		$id_attribute = $submenu_id !== ''
			? ' id="' . esc_attr( $submenu_id ) . '"'
			: '';

		$output .= "\n{$indent}<ul{$id_attribute} class=\"sub-menu\">\n";

		if ( null !== $this->pending_overview_link ) {
			$overview_link = $this->pending_overview_link;
			$this->pending_overview_link = null;

			$output .= $indent . "\t<li class=\"menu-item menu-overview-item\">";
			$output .= '<a' . $overview_link['attributes'] . '>';
			$output .= esc_html( $overview_link['label'] );
			$output .= '</a>';
			$output .= "</li>\n";
		}
	}
}

