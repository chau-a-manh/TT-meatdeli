<?php
/**
 * Block: Post Grid
 */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'category' => [],
  'pagination' => true,
  'posts_per_page' => 6,
  'paged' => 1
]);

$class = 'post-grid';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

$posts_per_page = $data['posts_per_page'];
$category_ids = is_array($data['category']) ? $data['category'] : [$data['category']];
$paged = $data['paged'];

$query_args = [
  'post_type' => 'post',
  'posts_per_page' => $posts_per_page,
  'paged' => $paged,
  'order' => 'DESC',
  'category__in' => $category_ids,
  'fields' => 'ids'
];

$post_query = new WP_Query($query_args);
$total_pages = $post_query->max_num_pages;
?>

<?php if ($post_query->have_posts()): ?>
  <div class="<?php echo esc_attr($class); ?>" data-block="post-grid">
    <div class="container">
      <?php if (!empty($data['title'])): ?>
        <h2 class="text-center section-title"><?php echo esc_html($data['title']); ?></h2>
      <?php endif; ?>
      <div class="mt-2 post-grid__main">
        <div class="row js-post-grid-wrapper">
          <?php foreach ($post_query->posts as $post_id): ?>
            <div class="col-12 col-md-4 mb-2 post-grid__col">
              <?php get_template_part('templates/blocks/post-card', '', [
                'image' => get_post_thumbnail_id($post_id),
                'title' => get_the_title($post_id),
                'meta' => get_the_date('d/m/Y', $post_id),
                'url' => get_the_permalink($post_id),
              ]); ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php if ($total_pages > 1): ?>
        <div class="post-grid__pagination js-post-grid-pagination" data-current-page="<?php echo $paged; ?>"
          data-total-pages="<?php echo $total_pages; ?>" data-posts-per-page="<?php echo $posts_per_page; ?>"
          data-category="<?php echo implode(',', $category_ids); ?>">
          <?php get_template_part('templates/blocks/post-grid-pagination', '', [
              'paged' => $paged,
              'total_pages' => $total_pages,
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php wp_reset_postdata(); ?>
<?php endif; ?>