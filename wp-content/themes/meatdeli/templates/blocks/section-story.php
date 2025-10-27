<?php

/**
 * Block: Section story
 *
 *
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'description' => '',
  'image' => '',
  'image_mobile' => '',
  'button_text' => '',
  'button_url' => '',
]);

$class = 'section-story position-relative overflow-hidden';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
$site_logo = get_field('site_logo', 'option');
?>
<div class="<?php echo esc_html($class); ?>" data-block="section-hero-parallax">
  <?php if (!empty($data['image'])):
    echo wp_get_attachment_image($data['image'], 'full', null, [
      'class' => !empty($data['image_mobile']) ? ' img-parallax d-none d-md-block pe-none position-absolute top-0 start-50 translate-middle-x w-100 h-100 object-fit-cover img-parallax section-story__image section-story__image--pc' : 'pe-none position-absolute top-0 start-50 translate-middle-x w-100 h-100 object-fit-cover section-story__image--pc img-parallax',
    ]);

    ?>
  <?php endif; ?>
  <?php if (!empty($data['image_mobile'])):
    echo wp_get_attachment_image($data['image_mobile'], 'full', null, [
      'class' => 'd-md-none pe-none position-absolute w-100 h-100 bottom-0 left-0 section-story__image'
    ]);

    ?>
  <?php endif; ?>
  <div class="position-relative container">
    <div class="section-story__content">
      <?php if (!empty($data['title'])): ?>
        <h2 class="mb-0 text-red section-title section-story__title"><?php echo $data['title']; ?></h2>
        <?php if (!empty($site_logo)):
          echo wp_get_attachment_image(
            $site_logo,
            'full',
            false,
            array(
              'class' => 'd-none d-md-block section-story__logo-img',
            )
          );
          ?>
        <?php endif; ?>
      <?php endif; ?>
      <?php if (!empty($data['description'])): ?>
        <div class="mt-1 section-story__description"><?php echo $data['description']; ?></div>
      <?php endif; ?>
      <?php if (!empty($data['button_text']) && !empty($data['button_url'])): ?>
        <div class="mt-1 section-story__cta">
          <?php get_template_part('templates/core-blocks/button', null, [
            'class' => 'rounded-2 section-story__button',
            'button_text' => $data['button_text'],
            'button_url' => $data['button_url'],
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
