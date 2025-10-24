<?php

add_action('init', function() {
  // Lấy tất cả các page đang dùng template Culinary
  $culinary_pages = get_pages([
    'meta_key'   => '_wp_page_template',
    'meta_value' => 'templates/page-culinary.php', // đổi đúng tên file template của bạn
  ]);

  if (empty($culinary_pages)) return;

  foreach ($culinary_pages as $page) {
    $page_id = $page->ID;
    $page_slug = basename(get_permalink($page_id));

    // Rule 1: /slug/child/
    add_rewrite_rule(
      '^' . $page_slug . '/([^/]+)/?$',
      'index.php?page_id=' . $page_id,
      'top'
    );

    // Rule 2: /slug/child/subchild/
    add_rewrite_rule(
      '^' . $page_slug . '/([^/]+)/([^/]+)/?$',
      'index.php?page_id=' . $page_id,
      'top'
    );

    // Rule 3: /slug/.../.../.../
    add_rewrite_rule(
      '^' . $page_slug . '/(.+)/?$',
      'index.php?page_id=' . $page_id,
      'top'
    );
  }
});
