<?php
/**
 * AJAX Handlers for City and District Store Filters
 */

add_action('wp_ajax_change_city', 'theme_handle_change_city');
add_action('wp_ajax_nopriv_change_city', 'theme_handle_change_city');

function theme_handle_change_city()
{
  check_ajax_referer('meatdeli-theme-nonce', 'nonce');

  $city_id = isset($_POST['city_id']) ? intval($_POST['city_id']) : 0;

  $args = [
    'post_type' => 'meatdeli_store',
    'posts_per_page' => -1,
    'fields' => 'ids',
  ];

  $district_results = [];

  // --- If a city is selected, get its districts and filter stores by city ---
  if (!empty($city_id)) {
    $args['tax_query'] = [
      [
        'taxonomy' => 'store-location',
        'field' => 'term_id',
        'terms' => $city_id,
      ],
    ];

    $districts = get_terms([
      'taxonomy' => 'store-location',
      'parent' => $city_id,
      'orderby' => 'name',
      'order' => 'ASC',
      'hide_empty' => false,
    ]);

    if (!is_wp_error($districts)) {
      foreach ($districts as $district) {
        $district_results[] = [
          'id' => $district->term_id,
          'name' => $district->name,
        ];
      }
    }
  }

  // --- Query stores ---
  $store_query = new WP_Query($args);

  $store_html = __('No stores available in this area.', 'meatdeli');
  $store_count = 0;

  if ($store_query->have_posts()) {
    $store_count = count($store_query->posts);
    ob_start();
    foreach ($store_query->posts as $post_id) {

      get_template_part('templates/blocks/store-card', null, [
        'post_id' => $post_id,
      ]);
    }
    wp_reset_postdata();
    $store_html = ob_get_clean();
  }

  wp_send_json_success([
    'districts' => $district_results,
    'stores_html' => $store_html,
    'count' => $store_count,
  ]);
}


add_action('wp_ajax_change_district', 'theme_handle_change_district');
add_action('wp_ajax_nopriv_change_district', 'theme_handle_change_district');

function theme_handle_change_district()
{
  check_ajax_referer('meatdeli-theme-nonce', 'nonce');

  $city_id = isset($_POST['city_id']) ? intval($_POST['city_id']) : 0;
  $district_id = isset($_POST['district_id']) ? intval($_POST['district_id']) : 0;

  if (!$city_id) {
    wp_send_json_error(['message' => __('Missing city ID.', 'meatdeli')]);
  }

  // Use district ID if available, otherwise fall back to city ID
  $term_id = !empty($district_id) ? $district_id : $city_id;

  $store_query = new WP_Query([
    'post_type' => 'meatdeli_store',
    'posts_per_page' => -1,
    'fields' => 'ids',
    'tax_query' => [
      [
        'taxonomy' => 'store-location',
        'field' => 'term_id',
        'terms' => $term_id,
      ],
    ],
  ]);

  $store_html = __('No stores available in this area.', 'meatdeli');
  $store_count = 0;

  if ($store_query->have_posts()) {
    $store_count = count($store_query->posts);
    ob_start();
    foreach ($store_query->posts as $post_id) {
      get_template_part('templates/blocks/store-card', null, [
        'post_id' => $post_id,
      ]);
    }
    wp_reset_postdata();
    $store_html = ob_get_clean();
  }

  wp_send_json_success([
    'stores_html' => $store_html,
    'count' => $store_count,
  ]);
}
