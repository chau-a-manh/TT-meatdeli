<?php

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'category' => '',
  'posts_per_page' => 3
]);

$class = 'mt-2 position-relative overflow-hidden popular-posts';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
$title = $data['title'];
$posts_per_page =  !empty($data['posts_per_page']) ? $data['posts_per_page']: 3;
$category_ids = $data['category'];

if (!empty($category_ids)):
  if (!is_array($category_ids)) {
    $category_ids = [$category_ids];
  }

  $popular_posts = new WP_Query([
    'post_type' => 'post',
    'posts_per_page' => $posts_per_page,
    'order' => 'DESC',
    'category__in' => $category_ids,
  ]);

  if ($popular_posts->have_posts()): ?>
    <section class="<?php echo esc_html($class); ?>">
      <div class="container">
        <?php if (!empty($title )) :?>
        <h2 class="text-center section-title popular-posts__title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
        <div class="mt-2 popular-posts__main">
          <?php while ($popular_posts->have_posts()):
            $popular_posts->the_post(); ?>
            <div class="text-white  d-flex p-1 align-items-end position-relative overflow-hidden popular-posts__item">
              <?php if (has_post_thumbnail()) {
                echo wp_get_attachment_image(get_post_thumbnail_id(get_the_ID()), 'large', false, [
                  'class' => 'pe-none position-absolute w-100 h-100 top-0 start-0 popular-posts__item-image',
                ]);
              }
              ?>
              <div class="position-relative z-1">
                <h3 class="fs-16 mb-0 popular-posts__item-title">
                  <?php the_title(); ?>
                </h3>
              </div>
              <span class="position-absolute top-0 start-0 end-0 bottom-0 opacity-75 popular-posts__overlay"></span>
              <a href="<?php the_permalink(); ?>" class="position-absolute top-0 start-0 end-0 bottom-0 z-3"
                title="<?php the_title(); ?>"></a>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
    <?php wp_reset_postdata(); ?>
  <?php endif;
endif;
