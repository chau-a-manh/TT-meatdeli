<?php

/**
 * Template Name: Culinary
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

get_template_part('templates/blocks/hero-image', null, [
  'class' => 'mb-2 mb-lg-4',
  'title' => get_the_title(),
  'static_mobile_filename' => 'bg-culinary.png',
  'static_pc_filename' => 'bg-culinary.png',
  'overlay_opacity' => 0.3,
]);

get_template_part('templates/blocks/culinary-intro', null, [
  'class' => 'mb-2 mb-lg-4',
  'title' => 'MEATDeli',
  'image_left_filename' => 'imgleft.png',
  'image_right_filename' => 'imgright.png'
]);

$latest_culinary = get_posts([
  'post_type' => 'culinary',
  'posts_per_page' => 1,
  'orderby' => 'date',
  'order' => 'DESC',
  'fields' => 'ids',
]);


$post_args = [
  'post_type' => 'culinary',
  'post_status' => 'publish',
  'posts_per_page' => 9,
  'fields' => 'ids'
];

if (!empty($latest_culinary)):
  $post_args['post_not_in'] = [$latest_culinary[0]];
  ?>

  <?php get_template_part('templates/blocks/culinary-big-card', null, [
    'class' => 'mt-2',
    'post_id' => $latest_culinary[0]
  ]); ?>

<?php endif;

// get_template_part('templates/blocks/filter-section', null, [
//   'taxonomies' => ['dish', 'meat'],
//   'post_type' => 'culinary'
// ]);


$uri = trim($_SERVER['REQUEST_URI'], '/');

$parts = explode('/', $uri);

$page_slug = basename(get_permalink(get_the_ID()));
if (!empty($parts) && $parts[0] === $page_slug) {
  array_shift($parts);
}

$meat_cat_slug = $parts[0];
$dish_cat_slug = $parts[1];

$post_query = new WP_Query($post_args);

if ($post_query->have_posts()): ?>

  <?php
  if (count($post_query->posts) > 1) {
    get_template_part('templates/blocks/culinary-grid', null, [
      'post_ids' => $post_query->posts
    ]);
  }

endif;

get_footer();
