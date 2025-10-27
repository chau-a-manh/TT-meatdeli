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

]);

get_template_part('templates/blocks/culinary-intro', null, [
	'class' => 'mb-2 mb-lg-4',
	'title' => 'MEATDeli',
	'image_left_filename' => 'imgleft.png',
  'image_right_filename' => 'imgright.png',
	'image_line_filename' => 'line.png'
]);

$latest_culinary = get_posts([
  'post_type' => 'culinary',
  'posts_per_page' => 1,
  'orderby' => 'date',
  'order' => 'DESC',
  'fields' => 'ids',
]);

$posts_per_page = 9;

$post_args = [
  'post_type' => 'culinary',
  'post_status' => 'publish',
  'posts_per_page' => $posts_per_page,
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

$option_all_label = __('All', 'meatdeli');
$option_all_value = sanitize_title($option_all_label);
$meat_active = get_query_var('culinary_meat');
$dish_active = get_query_var('culinary_dish');

$dish_options = [
  [
    'label' => $option_all_label,
    'value' => $option_all_value
  ]
];

$dish_options = [
  [
    'label' => $option_all_label,
    'value' => $option_all_value
  ]
];

$meat_options = [
  [
    'label' => $option_all_label,
    'value' => $option_all_value
  ]
];


$dish_terms = get_terms([
  'taxonomy' => 'dish',
  'hide_empty' => true
]);

$meat_terms = get_terms([
  'taxonomy' => 'meat',
  'hide_empty' => true
]);


foreach ($meat_terms as $term) {
  $meat_options[] = [
    'name' => $term->name,
    'slug' => $term->slug
  ];
}

foreach ($dish_terms as $term) {
  $dish_options[] = [
    'name' => $term->name,
    'slug' => $term->slug
  ];
}

get_template_part('templates/blocks/filter-culinary', null, [
  'class' => 'my-2 mt-3',
  'dish_options' => $dish_options,
  'dish_active' => (!empty($dish_active) && $dish_active !== $option_all_value ) ? $dish_active : '',
  'meat_options' => $meat_options,
  'meat_active' =>(!empty($meat_active) && $meat_active !== $option_all_value )? $meat_active : '',
  'permalink' => get_permalink(get_the_ID())
]);

$tax_query = [];

if (!empty($meat_active) && $meat_active !== $option_all_value) {
  $tax_query[] = [
    'taxonomy' => 'meat',
    'field' => 'slug',
    'terms' => $meat_active,
  ];
}

if (!empty($dish_active) && $dish_active !== $option_all_value) {
  $tax_query[] = [
    'taxonomy' => 'dish',
    'field' => 'slug',
    'terms' => $dish_active,
  ];
}

if (!empty($tax_query)) {
  $post_args['tax_query'] = array_merge(['relation' => 'AND'], $tax_query);
}


$post_query = new WP_Query($post_args);


get_template_part('templates/blocks/culinary-grid', null, [
  'class' => 'my-2',
  'title' => __('Other delicious dishes', 'meatdeli'),
  'meat' =>(!empty($meat_active) && $meat_active !== $option_all_value )? $meat_active : '',
  'dish' =>(!empty($dish_active) && $dish_active !== $option_all_value) ? $dish_active : '',
  'posts_per_page' => $posts_per_page,
  'post_not_in' => !empty($latest_culinary) ? $latest_culinary[0] : '',
  'post_ids' => $post_query->have_posts() && $post_query->posts > 1 ? $post_query->posts : [],
  'total_pages' => $post_query->max_num_pages
]);




get_footer();
