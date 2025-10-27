<?php
/**
 * Block: Document List
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'post_per_page' => 3
]);

$post_per_page = $data['post_per_page'];

$document_args = [
  'post_type' => 'document',
  'posts_per_page' => $post_per_page,
  'update_post_meta_cache' => false,
  'update_post_term_cache' => false,
  'fields' => 'ids'
];

$document_query = new WP_Query($document_args);
$total_posts = $document_query->found_posts;
$data_page_total = ceil($total_posts / $post_per_page);

$_class = 'document-list';
$_class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';

if ($document_query->have_posts()): ?>
  <div class="<?php echo esc_attr($_class); ?>" data-paged="1"
    data-posts-per-page="<?php echo esc_attr($post_per_page); ?>"
    data-page-total="<?php echo esc_attr($data_page_total); ?>" data-block="document-list">
    <div class="container document-list__container">
      <?php if (!empty($data['title'])): ?>
        <div class="mb-2 mb-lg-4 text-center document-list__header">
          <h2 class="h4 d-inline-flex text-uppercase fw-bold m-0 border-bottom border-dark document-list__title">
            <?php echo esc_html($data['title']); ?></h2>
        </div>
      <?php endif; ?>
      <div class="document-list__main js-document-list">
        <?php foreach ($document_query->posts as $post_id): ?>
          <div class="col-12 mb-1 document-list__col">
            <?php get_template_part('templates/blocks/document-item', null, [
              'post_id' => $post_id
            ]); ?>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if ($total_posts > $post_per_page): ?>
        <div class="mt-2 mt-lg-3 mb-2 text-center document-list__footer js-document-list-footer">
          <?php get_template_part('templates/core-blocks/button', null, [
            'button_text' => __('Download more document', 'meatdeli'),
            'type' => 'gray',
            'class' => 'fs-14 btn-sm document-list__footer-button js-load-more-button'
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif;
