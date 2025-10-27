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
  $user_lat = floatval($_POST['lat'] ?? 0);
  $user_lng = floatval($_POST['lng'] ?? 0);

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
    $stores_with_distance = [];

    foreach ($store_query->posts as $post_id) {
      $store_lat = get_field('latitude', $post_id);
      $store_lng = get_field('longitude', $post_id);

      $distance = null;
      $distance_value = 999999;

      if ($user_lat && $user_lng && $store_lat && $store_lng) {
        $distance = calculate_distance($user_lat, $user_lng, $store_lat, $store_lng, 'auto');
        $distance_value = floatval(str_replace([' km', ' m'], '', $distance));
      }

      $stores_with_distance[] = [
        'id' => $post_id,
        'distance' => $distance,
        'distance_value' => $distance_value,
      ];
    }

    usort($stores_with_distance, function ($a, $b) {
      return $a['distance_value'] <=> $b['distance_value'];
    });

    ob_start();
    foreach ($stores_with_distance as $store) {
      get_template_part('templates/blocks/store-card', null, [
        'post_id'   => $store['id'],
        'user_lat'  => $user_lat,
        'user_lng'  => $user_lng,
        'distance'  => $store['distance'],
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
  $user_lat = floatval($_POST['lat'] ?? 0);
  $user_lng = floatval($_POST['lng'] ?? 0);

  $term_id = null;
  $args = [
    'post_type' => 'meatdeli_store',
    'posts_per_page' => -1,
    'fields' => 'ids',
  ];

  if(!empty($district_id)) {
     $term_id = $district_id;
  }

  if(empty($term_id)) {
     $term_id = $city_id;
  }

  if(!empty($term_id)) {
    $args['tax_query'] = [
      [
        'taxonomy' => 'store-location',
        'field' => 'term_id',
        'terms' => $term_id,
      ],
    ];
  }

  $store_query = new WP_Query(  $args);

  $store_html = __('No stores available in this area.', 'meatdeli');
  $store_count = 0;
  if ($store_query->have_posts()) {
    $store_count = count($store_query->posts);
    $stores_with_distance = [];

    foreach ($store_query->posts as $post_id) {
      $store_lat = get_field('latitude', $post_id);
      $store_lng = get_field('longitude', $post_id);

      $distance = null;
      $distance_value = 999999;

      if ($user_lat && $user_lng && $store_lat && $store_lng) {
        $distance = calculate_distance($user_lat, $user_lng, $store_lat, $store_lng, 'auto');
        $distance_value = floatval(str_replace([' km', ' m'], '', $distance));
      }

      $stores_with_distance[] = [
        'id' => $post_id,
        'distance' => $distance,
        'distance_value' => $distance_value,
      ];
    }

    usort($stores_with_distance, function ($a, $b) {
      return $a['distance_value'] <=> $b['distance_value'];
    });

    ob_start();
    foreach ($stores_with_distance as $store) {
      get_template_part('templates/blocks/store-card', null, [
        'post_id'   => $store['id'],
        'user_lat'  => $user_lat,
        'user_lng'  => $user_lng,
        'distance'  => $store['distance'],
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

add_action('wp_ajax_find_store', 'find_store');
add_action('wp_ajax_nopriv_find_store', 'find_store');

function find_store() {
  check_ajax_referer('meatdeli-theme-nonce', 'nonce');

  $keyword = sanitize_text_field($_POST['keyword'] ?? '');
  $user_lat = floatval($_POST['lat'] ?? 0);
  $user_lng = floatval($_POST['lng'] ?? 0);

  if (empty($keyword)) {
    wp_send_json_error(['message' => __('No search keyword provided', 'meatdeli')]);
  }

  $keyword = strtolower(remove_accents($keyword));
  $keywords = array_filter(explode(' ', $keyword));

  $stores = get_posts([
    'post_type' => 'meatdeli_store',
    'posts_per_page' => -1,
    'post_status' => 'publish',
  ]);

  $matches = [];

  foreach ($stores as $store) {
    $address = get_field('address', $store->ID);
    $store_lat = get_field('latitude', $store->ID);
    $store_lng = get_field('longitude', $store->ID);
    if (!$address) continue;

    $plain = strtolower(remove_accents($address));

    // Đếm số từ trùng khớp trong địa chỉ
    $score = 0;
    foreach ($keywords as $word) {
      if (strpos($plain, $word) !== false) {
        $score++;
      }
    }

    if ($score > 0) {
      // Nếu có vị trí người dùng thì tính khoảng cách
      $distance = null;
      $distance_value = 999999;

      if ($user_lat && $user_lng && $store_lat && $store_lng) {
        $distance = calculate_distance($user_lat, $user_lng, $store_lat, $store_lng, 'auto');
        $distance_value = floatval(str_replace([' km', ' m'], '', $distance));
      }

      $matches[] = [
        'id' => $store->ID,
        'score' => $score,
        'distance' => $distance,
        'distance_value' => $distance_value,
      ];
    }
  }

  usort($matches, function ($a, $b) {
    if ($a['score'] === $b['score']) {
      return $a['distance_value'] <=> $b['distance_value'];
    }
    return $b['score'] <=> $a['score'];
  });

  $store_html = __('No stores match your search.', 'meatdeli');
  $store_count = 0;

  if (!empty($matches)) {
    $store_count = count($matches);

    ob_start();
    foreach ($matches as $store) {
      get_template_part('templates/blocks/store-card', null, [
        'post_id'   => $store['id'],
        'user_lat'  => $user_lat,
        'user_lng'  => $user_lng,
        'distance'  => $store['distance'],
      ]);
    }
    $store_html = ob_get_clean();
  }

  wp_send_json_success([
    'stores_html' => $store_html,
    'count' => $store_count,
  ]);
}

add_action('acf/save_post', function ($post_id) {
  if (get_post_type($post_id) !== 'meatdeli_store') {
    return;
  }

  $iframe = get_field('map', $post_id);
  $lat = get_field('latitude', $post_id);
  $lng = get_field('longitude', $post_id);

  if ($iframe && (empty($lat) || empty($lng))) {
    if (preg_match('/!2d([-0-9\.]+)!3d([-0-9\.]+)/', $iframe, $matches)) {
      $longitude = $matches[1];
      $latitude = $matches[2];

      update_field('latitude', $latitude, $post_id);
      update_field('longitude', $longitude, $post_id);
    }
  }
}, 20);

function calculate_distance($lat1, $lng1, $lat2, $lng2, $unit = 'km') {
  if (empty($lat1) || empty($lng1) || empty($lat2) || empty($lng2)) {
    return null;
  }

  $earth_radius_km = 6371;

  $dLat = deg2rad($lat2 - $lat1);
  $dLng = deg2rad($lng2 - $lng1);

  $a = sin($dLat / 2) * sin($dLat / 2) +
       cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
       sin($dLng / 2) * sin($dLng / 2);

  $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
  $distance = $earth_radius_km * $c;

  if ($unit === 'auto') {
    if ($distance < 1) {
      $distance_m = round($distance * 1000);
      return "{$distance_m} m";
    } else {
      return round($distance, 2) . " km";
    }
  }

  if ($unit === 'm') {
    return round($distance * 1000) . " m";
  }

  return round($distance, 2) . " km";
}
