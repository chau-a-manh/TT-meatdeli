<?php

add_action('wp_ajax_load_culinary_grid', 'ajax_load_culinary_grid');
add_action('wp_ajax_nopriv_load_culinary_grid', 'ajax_load_culinary_grid');

function ajax_load_culinary_grid()
{
  $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
  $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 9;
  $post_not_in = isset($_POST['post_not_in']) ? intval($_POST['post_not_in']) : '';
  $meat = isset($_POST['meat']) ? $_POST['meat'] : '';
  $dish = isset($_POST['dish']) ? $_POST['dish'] : '';

  $post_args = [
    'post_type' => 'culinary',
    'post_status' => 'publish',
    'paged' => $paged,
    'posts_per_page' => $posts_per_page,
    'fields' => 'ids'
  ];

  if (!empty($post_not_in)) {
    $post_args['post_not_in'] = [$post_not_in];
  }

  $tax_query = [];

  if (!empty($meat)) {
    $tax_query[] = [
      'taxonomy' => 'meat',
      'field' => 'slug',
      'terms' => $meat,
    ];
  }

  if (!empty($dish)) {
    $tax_query[] = [
      'taxonomy' => 'dish',
      'field' => 'slug',
      'terms' => $dish,
    ];
  }
  if (!empty($tax_query)) {
    $post_args['tax_query'] = array_merge(['relation' => 'AND'], $tax_query);
  }

  $query = new WP_Query($post_args);

  ob_start();

  if ($query->have_posts()): ?>
    <div class="row">
      <?php
      foreach ($query->posts as $post_id): ?>
        <div class="col-12 col-md-2 col-lg-4 mt-2 culinary-grid__col">
          <?php get_template_part('templates/blocks/culinary-card', '', [
            	'class' => 'flex-grow-1 d-flex flex-column',
              'post_id' => $post_id
          ]); ?>
        </div>
      <?php endforeach; ?>
    </div>
    <?php
  endif;

  $posts_html = ob_get_clean();

  $total_pages = $query->max_num_pages;

  ob_start();
  get_template_part('templates/blocks/pagination', '', [
    'paged' => $paged,
    'total_pages' => $total_pages,
  ]);
  $pagination_html = ob_get_clean();

  wp_reset_postdata();

  wp_send_json_success([
    'posts_html' => $posts_html,
    'pagination_html' => $pagination_html,
    'paged' => $paged,
    'total_pages' => $total_pages,
  ]);
}
