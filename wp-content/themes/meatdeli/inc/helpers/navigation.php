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
        'items_wrap'     => '<ul class="d-flex gap-2 list-unstyled navigation">%3$s</ul>',
    ]);
    return ob_get_clean();
}