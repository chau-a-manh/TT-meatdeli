<?php
function exclude_category_from_blog($query) {
    $popular_category = get_field('popular_category', 'option'); 

    if (!is_admin() && $query->is_main_query() && $query->is_home() && !empty($popular_category)) {

        if (!is_array($popular_category)) {
            $popular_category = [$popular_category];
        }

        $query->set('category__not_in', $popular_category);
    }
}
add_action('pre_get_posts', 'exclude_category_from_blog');