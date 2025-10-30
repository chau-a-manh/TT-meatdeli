<?php
/**
 * Block: Store Card
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
  'post_id' => '',
  'distance' => 0
]);

if (!empty($data['post_id'])):
  $post_id = (int) $data['post_id'];
  $title = get_the_title($post_id);
  $address = get_field('address', $post_id);
  $map = get_field('map', $post_id);
  $phone = get_field('phone', $post_id);
  $business_hours = get_field('business_hours', $post_id);

  ?>
  <div class="position-relative store-card border border-1">
    <div class="d-md-flex store-card__content">
      <div class="store-card__map-wrapper">
        <div class="position-relative overflow-hidden store-card__map">
          <?php if (!empty($map)): ?>
            <?php echo $map; ?>
          <?php endif; ?>
        </div>
      </div>
      <div class="flex-fill d-flex p-1 pe-0">
        <div class="flex-fill pe-1 store-card__info">
          <?php if (!empty($title)): ?>
            <p class="fw-bold store-card__title">
              <span><?php echo esc_html($title); ?></span>
            </p>
          <?php endif; ?>
          <?php if (!empty($address)): ?>
            <p class="m-0 d-flex fs-13 store-card__address">
              <span class="text-red"><?php echo meatdeli_get_svg_icon('map-pin'); ?></span>
              <span><?php echo esc_html($address); ?></span>
            </p>
          <?php endif; ?>
          <?php if (!empty($phone)): ?>
            <p class="m-0 d-flex fs-13 store-card__phone">
              <span class="text-red"><?php echo meatdeli_get_svg_icon('phone'); ?></span>
              <span><?php echo esc_html($phone); ?></span>
            </p>
          <?php endif; ?>
          <?php if (!empty($business_hours)): ?>
            <p class="m-0 d-flex fs-13 store-card__business-hours">
              <span class="text-red"><?php echo meatdeli_get_svg_icon('clock'); ?></span>
              <span><?php echo esc_html($business_hours); ?></span>
            </p>
          <?php endif; ?>
        </div>
        <?php if (!empty($data['distance'])): ?>
          <div class="store-card__distance text-end fs-13 fw-bold">
            <?php echo $data['distance']; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>