<?php

/**
 * Block: Section About
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'description' => '',
  'image' => '',
  'image_mobile' => '',
]);

$class = 'section-intro';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

?>
<?php if (!empty($data['title']) || !empty($data['description'])): ?>
  <div class="<?php echo esc_html($class); ?>">
    <?php if (!empty($data['image'])):
      echo wp_get_attachment_image($data['image'], 'full', null, [
        'class' => !empty($data['image_mobile']) ? 'd-none d-xxl-block pe-none position-absolute w-100 h-auto top-0 start-0 section-intro__image' : 'pe-none position-absolute w-100 h-auto top-0 left-0 section-intro__image',
      ]);

      ?>
    <?php endif; ?>
    <?php if (!empty($data['image_mobile'])):
      echo wp_get_attachment_image($data['image_mobile'], 'full', null, [
        'class' => 'd-md-none pe-none position-absolute w-100 h-auto bottom-0 left-0 section-intro__image'
      ]);

      ?>
    <?php endif; ?>
    <div class="position-relative container">
      <div class="section-intro__content">
        <?php if (!empty($data['title'])): ?>
          <h1 class="text-center section-title section-intro__title"><?php echo $data['title']; ?></h1>
        <?php endif; ?>

        <?php if (!empty($data['description'])): ?>
          <div class="text-center section-intro__description"><?php echo $data['description']; ?></div>
        <?php endif; ?>
      </div>

    </div>

  </div>
<?php endif; ?>