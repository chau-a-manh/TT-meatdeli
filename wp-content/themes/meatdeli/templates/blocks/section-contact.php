<?php

/**
 * Block: Section Stores
 *
 *
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'hotline' => '',
  'email' => '',
  'address' => '',
  'content_left' => '',
  'content_right' => '',
]);

$class = 'section-contact';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

$hotline = '';
$hotline_url = '';
if (!empty($data['hotline'])) {
  $hotline = preg_replace('/[^0-9+\s()]/', '', $data['hotline']);
  $hotline_url = 'tel:' . preg_replace('/[^0-9+]/', '', $hotline);
}
if (!empty($data['hotline']) || !empty($data['address']) || !empty($data['email'])):
  ?>

  <div class="<?php echo esc_html($class); ?>">
    <div class="position-relative container">
      <div class="row">
        <div class="col-12 col-lg-6">
          <?php if (!empty($data['content_left'])): ?>
            <div class="fs-24 section-contact__label" >
              <?php echo $data['content_left']; ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($hotline)): ?>
              <p class="mb-0">
                <a href="<?php echo esc_url($hotline_url); ?>"
                  class="text-decoration-none text-red fw-bold fs-35"><?php echo esc_html($hotline); ?>
                </a>
              </p>
          <?php endif; ?>
        </div>
        <div class="col-12 col-lg-6 mt-2 mt-lg-0">
          <?php if (!empty($data['content_right'])): ?>
            <div class="fs-24 section-contact__label">
              <?php echo $data['content_right']; ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($data['address'])): ?>
            <p class="d-flex align-items-start section-contact__address">
              <span class="rounded-circle d-flex align-items-center justify-content-center bg-red text-white section-contact__icon"><?php echo meatdeli_get_svg_icon( 'map-pin'); ?></span>
              <span class="flex-fill"><?php echo $data['address']; ?></span>
            </p>
          <?php endif; ?>
          <?php if (!empty($data['email'])): ?>
            <p class="d-flex align-items-start section-contact__email">
              <span class="rounded-circle d-flex align-items-center justify-content-center bg-red text-white section-contact__icon"><?php echo meatdeli_get_svg_icon('mail'); ?></span>
              <span class="flex-fill"><a href="<?php echo 'mailto:'.$data['email']; ?>" class="text-decoration-none text-black"><?php echo $data['email']; ?></a></span>
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php endif;