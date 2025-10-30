<?php

/**
 * Block: Hero Banner
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'image' => '',
  'title' => '',
  'meta' => '',
  'url' => ''
]);

$class = 'position-relative post-card';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

?>
<?php if (!empty($data['title'])): ?>
  <div class="<?php echo esc_html($class); ?>">
    <?php if (!empty($data['image'])) {
      get_template_part('templates/core-blocks/image', null, [
        'class' => 'position-relative overflow-hidden post-card__item-image',
        'image_id' => $data['image'],
        'image_class' => 'position-absolute w-100 h-100 top-0 start-0 end-0 bottom-0',
        'image_size' => 'full',
        'lazyload' => true,
      ]);
    } else { ?>
      <figure class="position-relative overflow-hidden image post-card__item-image has-image-size-full">
        <img src="<?php echo get_theme_file_uri('static-assets/images/banner.png'); ?>"
          class="image__img position-absolute w-100 h-100 top-0 start-0 end-0 bottom-0" width="3200" height="1314"
          loading="lazy">
      </figure>
      <?php
    }
    ?>
    <h3 class="mt-1 fs-16"><?php echo esc_html($data['title']); ?></h3>
    <?php if (!empty($data['meta'])): ?>
      <p class="fs-14 fw-bold text-red"><?php echo esc_html($data['meta']); ?></p>
    <?php endif; ?>
    <?php if (!empty($data['url'])): ?>
      <a href="<?php echo esc_url($data['url']); ?>" class="position-absolute top-0 start-0 end-0 bottom-0"
        title="<?php echo esc_html($data['title']); ?>"></a>
    <?php endif; ?>
  </div>

<?php endif; ?>