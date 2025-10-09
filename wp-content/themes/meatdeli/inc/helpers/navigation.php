<?php 
/**
 * Navigation helpers
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

function get_theme_menu($location) {
    ob_start();
    wp_nav_menu([
        'theme_location' => $location,
        'fallback_cb'    => '__return_false',
        'container'      => false,
        'items_wrap'     => '%3$s',
        'walker'          => new meatdeli_walker_nav_menu()
    ]);
    return ob_get_clean();
}

class meatdeli_walker_nav_menu extends Walker_Nav_Menu {
    function display_element( $element, &$children_elements, $max_depth, $depth = 0, $args = array(), &$output = '' ) {
        if ( ! $element ) return;

        $id_field = $this->db_fields['id'];

        if ( isset( $children_elements[ $element->$id_field ] ) && ! empty( $children_elements[ $element->$id_field ] ) ) {
            $element->has_children = true;
        } else {
            $element->has_children = false;
        }
        parent::display_element( $element, $children_elements, $max_depth, $depth, $args, $output );
    }

    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $title       = $item->title;
        $description = $item->description;
        $permalink   = $item->url;

        $classes = array_filter((array) $item->classes);
        $classes = array_map('trim', $classes);

        if ( !empty($item->has_children) && $depth == 0 ) {
            $classes[] = 'js-has-child-depth-0';
        }

        $class_names = implode(' ', $classes);

        $output .= '<li class="' . esc_attr($class_names) . '">';

        $output .= '<a href="' . esc_url($permalink) . '" class="text-decoration-none nav-link">';
        $output .= esc_html($title);
        if ( !empty($item->has_children) && $depth < 2 ) {
            $output .= '<span role="presentation" class="dropdown-menu-toggle">'
                    . meatdeli_get_svg_icon('chevron-down')
                    . '</span>';
        }

        if ( !empty($description) && $depth == 0 ) {
            $output .= '<small class="description">' . esc_html($description) . '</small>';
        }

        $output .= '</a>';
    }
}

