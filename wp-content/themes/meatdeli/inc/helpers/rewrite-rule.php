<?php

add_action('init', function() {
  $culinary_pages = get_pages([
    'meta_key'   => '_wp_page_template',
    'meta_value' => 'templates/page-culinary.php',
  ]);

  if (!empty($culinary_pages)) {
    foreach ($culinary_pages as $page) {
      $page_id   = $page->ID;
      $page_slug = basename(get_permalink($page_id));

      add_rewrite_rule(
        '^' . $page_slug . '/([^/]+)/([^/]+)/?$',
        'index.php?page_id=' . $page_id . '&culinary_meat=$matches[1]&culinary_dish=$matches[2]',
        'top'
      );
    }
  }

  add_rewrite_tag('%culinary_meat%', '([^&]+)');
  add_rewrite_tag('%culinary_dish%', '([^&]+)');

  $page_news_id = get_field('page_news', 'option');
  $page_culinaries_id = get_field('page_culinaries', 'option');

  $page_news_slug = $page_news_id ? basename(get_permalink($page_news_id)) : 'tin-tuc';
  $page_culinaries_slug = $page_culinaries_id ? basename(get_permalink($page_culinaries_id)) : 'goc-am-thuc';

  add_rewrite_rule(
    "^{$page_news_slug}/([^/]+)\.html?$",
    'index.php?post_type=post&name=$matches[1]',
    'top'
  );

  add_rewrite_rule(
    "^{$page_culinaries_slug}/([^/]+)\.html?$",
    'index.php?post_type=culinary&name=$matches[1]',
    'top'
  );
});

function md_custom_permalink($permalink, $post) {
  if ($post->post_type === 'post') {
    $page_id = get_field('page_news', 'option');
    $slug = $page_id ? basename(get_permalink($page_id)) : 'tin-tuc';
    return home_url("/{$slug}/{$post->post_name}.html");
  }

  if ($post->post_type === 'culinary') {
    $page_id = get_field('page_culinaries', 'option');
    $slug = $page_id ? basename(get_permalink($page_id)) : 'goc-am-thuc';
    return home_url("/{$slug}/{$post->post_name}.html");
  }

  return $permalink;
}
add_filter('post_type_link', 'md_custom_permalink', 10, 2);
add_filter('post_link', 'md_custom_permalink', 10, 2);


add_action('acf/save_post', function($post_id) {
  if ($post_id === 'options') {
    flush_rewrite_rules();
  }
});


add_action('template_redirect', function() {
  if (is_category()) {
    $page_news_id = get_field('page_news', 'option');

    if ($page_news_id) {
      $page_url = get_permalink($page_news_id);

      wp_redirect($page_url, 301);
      exit;
    }
  }
});
