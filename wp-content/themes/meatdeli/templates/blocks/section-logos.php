<?php 

/**
 * Block: Section awards
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'description' => '',
  'items' => '',
]);

$data = wp_parse_args($args, [
  'class' => '',
  'items' => []
]);

$class = 'section-logos';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
$items = $data['items'];
if (!empty($items)):
  $swiper_items = [];
  foreach ($items as $item) {
    if (!empty($item['image'])) {
      ob_start();
      ?>
      <div class="section-logos__item">
        <div class="position-relative section-logos__item-inner">
        <?php
        get_template_part('templates/core-blocks/image', null, [
          'class' => 'rounded-2 position-relative section-logos__item-image',
          'image_id' => $item['image'],
          'image_class' => 'w-100 h-auto',
          'image_size' => 'full',
          'lazyload' => false,
        ]);
        
        if (!empty($item['url'])): ?>
          <a href="<?php echo esc_url($item['url']); ?>" class="position-absolute top-0 end-0 start-0 bottom-0"></a>
        <?php endif;
        ?>
        </div>
      </div>
      <?php
      $slide_html = ob_get_clean();
      $swiper_items[] = [
        'content' => $slide_html,
        'lazyload' => false,
      ];
    }
  }
  if (!empty($swiper_items)): ?>
    <div class="<?php echo esc_html($class); ?>" data-block="section-logos">
      <div class="container">
       <?php if (!empty($data['title']) || !empty($data['description'])): ?>
        <div class="mb-2 section-logos__header">
          <?php if (!empty($data['title'])): ?>
            <h1 class="px-2 px-md-0 text-center section-title section-logos__title"><?php echo $data['title']; ?></h1>
          <?php endif; ?>
          <?php if (!empty($data['description'])): ?>
            <div class="text-center section-logos__description"><?php echo $data['description']; ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
       <?php
          get_template_part('templates/core-blocks/swiper', null, [
            'class' => 'section-logos__swiper js-swiper',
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
 <?php endif;
endif;