<?php

/**
 * Block: Section Slider
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'items' => []
]);

$class = 'section-slider';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
$items = $data['items'];

if (!empty($items)):
  $swiper_items = [];
  foreach ($items as $item) {
    if (!empty($item['image'])) {
      ob_start();
      ?>
      <div class="position-relative section-slider__item">
        <?php
        get_template_part('templates/core-blocks/image', null, [
          'class' => !empty($item['image_mobile']) ? 'd-none d-md-block section-slider__item-image' : 'section-slider__item-image',
          'image_id' => $item['image'],
          'image_class' => 'w-100 h-auto',
          'image_size' => 'full',
          'lazyload' => false,
        ]);
        if (!empty($item['image_mobile'])) {
          get_template_part('templates/core-blocks/image', null, [
            'class' => 'd-md-none section-slider__item-image-mobile',
            'image_id' => $item['image_mobile'],
            'image_class' => 'w-100 h-auto',
            'image_size' => 'full',
            'lazyload' => false,
          ]);
        }
        if (!empty($item['url'])): ?>
          <a href="<?php echo esc_url($item['url']); ?>" class="position-absolute top-0 end-0 start-0 bottom-0"></a>
        <?php endif;
        ?>
      </div>
      <?php
      $slide_html = ob_get_clean();
      $swiper_items[] = [
        'content' => $slide_html,
        'lazyload' => false,
      ];
    }
  }
  if (!empty($swiper_items)):
    ?>
    <div class="<?php echo esc_html($class); ?>" data-block="section-slider">
      <?php
      get_template_part('templates/core-blocks/swiper', null, [
        'class' => 'section-slider__swiper js-swiper',
        'items' => $swiper_items,
        'settings' => [
          'autoplay' => 6000,
          'pagination' => false,
          'prevNextButtons' => false
        ]
      ]);
      ?>
      <div class="d-none d-md-block position-absolute end-0 start-0 bottom-0 z-3 mb-2 section-slider__bottom">
        <div class="d-flex gap-1 justify-content-center align-items-center">
          <div class="fs-13 text-uppercase text-white"><?php echo __('Scroll', 'azpet') ?></div>
          <div class="d-flex justify-content-center align-items-center border border-1 border-white text-white overflow-hidden section-slider__btn-scroll rounded-circle js-scroll-to-next-section ">
            <span class="pe-none section-slider__btn-scroll-icon">
                <?php echo meatdeli_get_svg_icon('arrow-down'); ?>
            </span>
          </div>
          <div class="fs-13 text-uppercase text-white"><?php echo __('Down', 'azpet') ?></div>
        </div>
      </div>
    </div>
  <?php endif;
endif;