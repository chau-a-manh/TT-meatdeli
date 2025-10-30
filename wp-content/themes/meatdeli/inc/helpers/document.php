<?php

add_action('wp_ajax_load_more_documents', 'ajax_load_more_documents');
add_action('wp_ajax_nopriv_load_more_documents', 'ajax_load_more_documents');

function ajax_load_more_documents() {
  $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
  $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 3;

  $args = [
    'post_type' => 'document',
    'posts_per_page' => $posts_per_page,
    'paged' => $paged,
    'fields' => 'ids'
  ];

  $query = new WP_Query($args);

  ob_start();
  if ($query->have_posts()) {
    foreach ($query->posts as $post_id) {
      echo '<div class="col-12 mb-1 document-list__col">';
      get_template_part('templates/blocks/document-item', null, [
        'post_id' => $post_id
      ]);
       echo '</div>';
    }
  }
  $html = ob_get_clean();

  wp_send_json_success([
    'html' => $html
  ]);
}
