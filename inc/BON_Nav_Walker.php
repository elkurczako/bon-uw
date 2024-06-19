<?php

class BON_Nav_Walker extends Walker_Nav_Menu {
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

		$item_output  = $args->before;
		$item_output .= '<a' . $attributes . '>';
		$item_output .= $args->link_before . $title . $args->link_after;
		if (in_array('menu-item-has-children', $data_object->classes) ) {
			if ( '#' !== $data_object->url ) $item_output .= '<span class="you-can-tap-me-twice" >&nbsp;('. esc_html__( 'double tap to open', 'bon') . ')</span>';
		}
		$item_output .= '</a>';
		$item_output .= $args->after;
		$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $menu_item, $depth, $args );
		if (in_array('menu-item-has-children', $data_object->classes) ) {
			$button_arrow = '<svg width="100" role="img" aria-label="' . sprintf( esc_html__('Expand %1$s', 'bon' ), $data_object->title ) . '" height="59.17" version="1.1" viewBox="0 0 26.46 15.66" xmlns="http://www.w3.org/2000/svg"><path id="svg-arrow-body" style="fill:#ffffff" d="m12.27 15.26c0.5293 0.5293 1.381 0.5293 1.911 0l11.88-11.88c0.5293-0.5293 0.5293-1.381 0-1.911l-1.075-1.075c-0.5293-0.5293-1.381-0.5293-1.911 0l-9.846 9.846-9.846-9.846c-0.5293-0.5293-1.381-0.5293-1.911-9.1e-7l-1.075 1.075c-0.5293 0.5293-0.5293 1.381 7.6e-7 1.911l10.8 10.8z" /></svg>';
			if ( '#' === $data_object->url ) {
				$indicator = '<span class="menu-item-toggle">' . $button_arrow . '</span>';
				$output .= $indicator;
			} else {
				$button = '<a href="#" class="menu-item-toggle">' . $button_arrow . '</a>';
				$output .= $button;
			}
		}
	}

}

