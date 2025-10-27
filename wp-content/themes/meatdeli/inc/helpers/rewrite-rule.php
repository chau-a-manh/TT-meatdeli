<?php
add_action('init', function() {

  $culinary_pages = get_pages([
    'meta_key'   => '_wp_page_template',
    'meta_value' => 'templates/page-culinary.php',
  ]);

  if (empty($culinary_pages)) return;

  foreach ($culinary_pages as $page) {
    $page_id   = $page->ID;
    $page_slug = basename(get_permalink($page_id));


    add_rewrite_rule(
      '^' . $page_slug . '/([^/]+)/([^/]+)/?$',
      'index.php?page_id=' . $page_id . '&culinary_meat=$matches[1]&culinary_dish=$matches[2]',
      'top'
    );
  }

  add_rewrite_tag('%culinary_meat%', '([^&]+)');
  add_rewrite_tag('%culinary_dish%', '([^&]+)');
});
