<?php

add_action('wp_ajax_load_post_grid', 'ajax_load_post_grid');
add_action('wp_ajax_nopriv_load_post_grid', 'ajax_load_post_grid');

function ajax_load_post_grid() {
  $paged = isset($_POST['page']) ? intval($_POST['page']) : 1;
  $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 6;
  $category = isset($_POST['category']) ? array_map('intval', explode(',', $_POST['category'])) : [];

  $query = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => $posts_per_page,
    'paged'          => $paged,
    'category__in'   => $category,
    'fields'         => 'ids',
  ]);

  ob_start();

  if ($query->have_posts()):
    foreach ($query->posts as $post_id): ?>
      <div class="col-12 col-md-4 mb-2 post-grid__col">
        <?php get_template_part('templates/blocks/post-card', '', [
          'image' => get_post_thumbnail_id($post_id),
          'title' => get_the_title($post_id),
          'meta'  => get_the_date('d/m/Y', $post_id),
          'url'   => get_the_permalink($post_id),
        ]); ?>
      </div>
    <?php endforeach;
  endif;

  $posts_html = ob_get_clean();

  $total_pages = $query->max_num_pages;

  ob_start();
  get_template_part('templates/blocks/post-grid-pagination', '', [
    'paged'        => $paged,
    'total_pages'  => $total_pages,
  ]);
  $pagination_html = ob_get_clean();

  wp_reset_postdata();

  wp_send_json_success([
    'posts_html'       => $posts_html,
    'pagination_html'  => $pagination_html,
    'paged'            => $paged,
    'total_pages'      => $total_pages,
  ]);
}
