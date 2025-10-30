<?php
/**
 * Block: Section Post Story
 */

$data = wp_parse_args($args, [
  'class' => '',
  'header_image' => '',
  'categories' => [],
  'posts_per_page' => 9,
]);

$class = 'section-post-story';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

$posts_per_page = $data['posts_per_page'];
$category_ids = is_array($data['categories']) ? $data['categories'] : [];
$paged = $data['paged'];

$query_args = [
  'post_type' => 'post',
  'posts_per_page' => $posts_per_page,
  'paged' => $paged,
  'category__in' => $category_ids,
  'fields' => 'ids'
];

$post_query = new WP_Query($query_args);
?>

<?php if ($post_query->have_posts()):
  $swiper_items = [];
  foreach ($post_query->posts as $post_id):
    $image = get_post_thumbnail_id($post_id);
    $title = get_the_title($post_id);
    $url = get_the_permalink($post_id);
    ob_start();
    ?>
    <div class="position-relative section-post-story__post is-animation fade-in-bottom">
      <div class="position-relative mb-1 section-post-story__post-img-wrapper">
      <?php if (!empty($image)) {
              get_template_part('templates/core-blocks/image', null, [
                'class' => 'position-relative overflow-hidden section-post-story__image',
                'image_id' => $image,
                'image_class' => 'position-absolute object-fit-cover w-100 h-100 top-0 start-0 end-0 bottom-0',
                'image_size' => 'full',
                'lazyload' => true,
              ]);
            } else { ?>
              <figure class="position-relative overflow-hidden section-post-story__image">
                <img src="<?php echo get_theme_file_uri('static-assets/images/banner.png'); ?>"
                  class="image__img position-absolute object-fit-cover w-100 h-100 top-0 start-0 end-0 bottom-0" width="3200" height="1314"
                  loading="lazy">
              </figure>
              <?php
            } ?>
      </div>
      <div class="section-post-story__post-content">
        <h3 class="mt-0 mb-0 fs-16 text-center section-post-story__title"><?php echo esc_html($title); ?></h3>
      </div>
      <a href="<?php echo esc_url($url); ?>" class="position-absolute top-0 end-0 start-0 bottom-0"></a>
    </div>
    <?php
    $slide_html = ob_get_clean();
    $swiper_items[] = [
      'content' => $slide_html,
      'lazyload' => false,
    ];
  endforeach;
  ?>
  <div class="<?php echo esc_attr($class); ?>" data-block="section-post-story">
    <?php if (!empty($data['header_image'])):
      get_template_part('templates/core-blocks/image', null, [
        'class' => 'mb-lg-3 text-center section-post-story__header is-animation fade-in-bottom',
        'image_id' => $data['header_image'],
        'image_class' => 'w-100 h-auto mx-auto section-post-story__header-image',
        'image_size' => 'full',
        'lazyload' => true,
      ]);
    endif; ?>

    <div class="container">
      <?php
      get_template_part('templates/core-blocks/swiper', null, [
        'class' => 'section-post-story__swiper js-swiper',
        'items' => $swiper_items,
        'settings' => [
          'autoplay' => 6000,
          'pagination' => false,
          'prevNextButtons' => false
        ]
      ]);
      ?>
    </div>
  </div>
  <?php wp_reset_postdata(); ?>
<?php endif; ?>