<?php
/**
 * Custom Walker for Mega Menu
 */
class Mega_Menu_Walker extends Walker_Nav_Menu {
	
	/**
	 * Start Level - for submenu wrapper
	 */
	function start_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat("\t", $depth);
		
		if ( $depth == 0 ) {
			// First level dropdown - mega menu
			$output .= "\n$indent<div class=\"mega-menu-dropdown hidden absolute left-0 right-0 bg-white shadow-lg border-t-2 border-orange-500 z-50\">\n";
			$output .= "$indent\t<div class=\"container mx-auto px-4\">\n";
			$output .= "$indent\t\t<div class=\"mega-menu-content py-8\">\n";
		} else {
			// Nested submenus
			$output .= "\n$indent<ul class=\"sub-menu\">\n";
		}
	}
	
	/**
	 * End Level
	 */
	function end_lvl( &$output, $depth = 0, $args = array() ) {
		$indent = str_repeat("\t", $depth);
		
		if ( $depth == 0 ) {
			$output .= "$indent\t\t</div>\n";
			$output .= "$indent\t</div>\n";
			$output .= "$indent</div>\n";
		} else {
			$output .= "$indent</ul>\n";
		}
	}
	
	/**
	 * Start Element - for menu item
	 */
	function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';
		
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;
		
		// Get custom fields
		$icon_class = get_post_meta( $item->ID, '_menu_item_icon', true );
		$mega_menu_enabled = get_post_meta( $item->ID, '_menu_item_mega_menu', true );
		$column_class = get_post_meta( $item->ID, '_menu_item_column_class', true );
		
		if ( $depth == 0 ) {
			// Top level items
			$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
			$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . ' relative group"' : ' class="relative group"';
			
			$output .= $indent . '<li' . $class_names . '>';
			
			$atts = array();
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';
			$atts['class'] = 'block px-4 py-2 text-gray-700 hover:text-orange-500 font-medium transition-colors';
			
			if ( $mega_menu_enabled && in_array( 'menu-item-has-children', $classes ) ) {
				$atts['class'] .= ' has-mega-menu';
			}
			
			$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );
			
			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}
			
			$title = apply_filters( 'the_title', $item->title, $item->ID );
			
			$item_output = $args->before;
			$item_output .= '<a' . $attributes . '>';
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</a>';
			$item_output .= $args->after;
			
			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
			
		} else if ( $depth == 1 && $column_class ) {
			// Mega menu items with custom column classes
			$output .= $indent . '<div class="' . esc_attr( $column_class ) . '">';
			
			$atts = array();
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';
			$atts['class'] = 'flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50 transition-colors';
			
			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}
			
			$title = apply_filters( 'the_title', $item->title, $item->ID );
			
			$item_output = '<a' . $attributes . '>';
			
			if ( $icon_class ) {
				$item_output .= '<div class="menu-icon w-10 h-10 flex items-center justify-center bg-orange-50 rounded-lg text-orange-500">';
				$item_output .= '<i class="' . esc_attr( $icon_class ) . '"></i>';
				$item_output .= '</div>';
			}
			
			$item_output .= '<span class="text-gray-700 font-medium">' . $title . '</span>';
			$item_output .= '</a>';
			
			$output .= $item_output;
			
		} else {
			// Regular submenu items
			$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
			$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';
			
			$output .= $indent . '<li' . $class_names . '>';
			
			$atts = array();
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';
			$atts['class'] = 'block py-2 text-gray-700 hover:text-orange-500';
			
			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}
			
			$title = apply_filters( 'the_title', $item->title, $item->ID );
			
			$item_output = $args->before;
			$item_output .= '<a' . $attributes . '>';
			$item_output .= $args->link_before . $title . $args->link_after;
			$item_output .= '</a>';
			$item_output .= $args->after;
			
			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}
	}
	
	/**
	 * End Element
	 */
	function end_el( &$output, $item, $depth = 0, $args = array() ) {
		$column_class = get_post_meta( $item->ID, '_menu_item_column_class', true );
		
		if ( $depth == 1 && $column_class ) {
			$output .= "</div>\n";
		} else {
			$output .= "</li>\n";
		}
	}
}
