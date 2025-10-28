<?php
/**
 * Block: Section process
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
  'class' => '',
  'header_image' => '',
  'video_url' => '',
  'steps' => [],
]);

$class = 'position-relative overflow-hidden section-process';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
?>

<div class="<?php echo esc_html($class); ?>">

  <?php if (!empty($data['header_image'])):
    get_template_part('templates/core-blocks/image', null, [
      'class' => 'mb-lg-3 text-center section-process__header is-animation fade-in-bottom',
      'image_id' => $data['header_image'],
      'image_class' => 'w-auto h-auto mx-auto section-process__header-image',
      'image_size' => 'full',
      'lazyload' => true,
    ]);
  endif; ?>
  <?php if (!empty($data['video_url'])): ?>
    <div class="d-flex justify-content-center text-center section-process__video-wrapper">
      <video autoplay="" loop="" muted="" playsinline="" class="position-relative section-process__video w-100 h-auto">
        <source src="<?php echo esc_html($data['video_url']); ?>" type="video/mp4">
      </video>
    </div>
  <?php endif; ?>
  <?php if (!empty($data['steps'])): ?>
    <div class="mt-3 container">
      <div class="row g-2">
        <?php foreach ($data['steps'] as $item): ?>
          <div class="col-12 col-md-4 d-flex flex-column">
            <div class="text-center d-flex flex-column gap-1 h-100 section-process__step">
              <?php if (!empty($item['title'])): ?>
                <h3 class="fs-36 mb-0 fst-italic text-uppercase"><?php echo $item['title']; ?></h3>
              <?php endif; ?>
              <?php if (!empty($item['image'])):
                get_template_part('templates/core-blocks/image', null, [
                  'class' => 'text-center is-animation fade-in-bottom',
                  'image_id' => $item['image'],
                  'image_class' => 'w-auto h-auto mx-auto',
                  'image_size' => 'full',
                  'lazyload' => true,
                ]);
              endif; ?>
              <?php if (!empty($item['note'])): ?>
                <div class="rounded rounded-md mt-auto px-1 bg-red text-white"><?php echo $item['note']; ?></div>
              <?php endif; ?>
              <?php if (!empty($item['description'])): ?>
                <div class="fs-20 fst-italic mt-auto section-process__step-description"><?php echo $item['description']; ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>