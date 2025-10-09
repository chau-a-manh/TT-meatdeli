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

class meatdeli_walker_nav_menu extends Walker_Nav_menu {
    function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $title       = $item->title;
        $description = $item->description;
        $permalink   = $item->url;

        // 🧹 Làm sạch danh sách class
        $classes = array_filter((array) $item->classes);
        $classes = array_map('trim', $classes);

        if ( !empty($args->has_children) && $depth == 0 ) {
            $classes[] = 'js-has-child-depth-0';
        }

        $class_names = implode(' ', $classes);

        // 🔹 Tạo thẻ <li>
        $output .= '<li class="' . esc_attr($class_names) . '">';

        // 🔹 Tạo link
        $output .= '<a href="' . esc_url($permalink) . '" class="text-decoration-none nav-link">';
        $output .= esc_html($title);

        // 🔽 Icon dropdown nếu có submenu
        if ( !empty($args->has_children) && $depth < 2 ) {
            $output .= '<span role="presentation" class="dropdown-menu-toggle">'
                    . meatdeli_get_svg_icon('arrow-down')
                    . '</span>';
        }

        // 🔸 Mô tả chỉ hiện ở cấp đầu
        if ( !empty($description) && $depth == 0 ) {
            $output .= '<small class="description">' . esc_html($description) . '</small>';
        }

        $output .= '</a>';
    }
}
