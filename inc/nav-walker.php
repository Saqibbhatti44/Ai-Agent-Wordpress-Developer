<?php
defined( 'ABSPATH' ) || exit;

/**
 * DGS_Nav_Walker
 *
 * Custom nav menu walker.
 * - Top-level items with children get a wrapper div + optional "View All" link.
 * - "View All" URL is stored in the menu item's Description field.
 */
class DGS_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="sub-menu">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes     = empty( $item->classes ) ? [] : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		$class_str   = implode( ' ', array_filter( array_map( 'sanitize_html_class', $classes ) ) );

		$output .= '<li class="' . esc_attr( $class_str ) . '">';

		if ( $depth === 0 && $has_children ) {
			$output .= '<div class="menu-link-wrapper">';
		}

		$output .= '<a href="' . esc_url( $item->url ) . '" class="menu-link"'
			. ( $item->target ? ' target="' . esc_attr( $item->target ) . '"' : '' )
			. ( $item->xfn    ? ' rel="'    . esc_attr( $item->xfn )    . '"' : '' )
			. '>' . esc_html( $item->title ) . '</a>';

		// Optional "View All" button — set the link in the item's Description field
		if ( $depth === 0 && $has_children && ! empty( $item->description ) ) {
			$output .= '<a href="' . esc_url( $item->description ) . '" class="view-all-btn">'
				. esc_html__( 'View All', DGS_TEXTDOMAIN ) . '</a>';
		}

		if ( $depth === 0 && $has_children ) {
			$output .= '</div>'; // .menu-link-wrapper
		}
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}
