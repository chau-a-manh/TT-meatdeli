<?php

/**
 * Block: Section Stores
 *
 *
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => __('List of our stores', 'meatdeli'),
  'image' => '',
]);

$class = 'position-relative section-stores';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

?>

<div class="<?php echo esc_html($class); ?>" data-block="section-stores">
  <?php if (!empty($data['image'])):
    echo wp_get_attachment_image($data['image'], 'full', null, [
      'class' => 'pe-none position-absolute w-100 h-100 top-0 left-0 object-fit-cover section-stores__image',
    ]);
    ?>
  <?php else: ?>
    <img class="pe-none position-absolute w-100 h-100 top-0 left-0 object-fit-cover section-stores__image"
      src="<?php echo get_theme_file_uri('static-assets/images/bg-liststore.jpg'); ?>"
      alt="<?php echo esc_html($data['title']); ?>" width="1600" height="1000" loading="lazy">
  <?php endif; ?>
  <div class="position-relative container">
    <div class="section-stores__header">
      <h1 class="text-center section-title section-stores__title"><?php echo esc_html($data['title']); ?></h1>
    </div>
    <div class="mt-2 section-stores__main">
      <div class="row">
        <div class="col-12 col-lg-6 section-stores__col section-stores__col--search">
          <div class="section-stores__filter">
            <div class="d-flex flex-column gap-1 gap-md-0 flex-md-row section-stores__filter-form">
              <div class="w-md-80 pe-md-1">
                <div class="h-100 d-flex flex-column gap-1 gap-md-0 flex-md-row">
                  <div class="w-md-50">
                    <select id="city" name="city"
                      class="form-select h-100 w-100 border-0 text-white bg-red px-1 py-1 cursor-pointer section-stores__select js-select-city">
                      <option value="">-- <?php echo __('Select City', 'meatdeli'); ?> --</option>
                      <?php
                      $cities = get_terms([
                        'taxonomy' => 'store-location',
                        'parent' => 0,
                        'hide_empty' => true,
                        'orderby' => 'name',
                        'order' => 'ASC',
                      ]);
                      foreach ($cities as $city) {
                        echo '<option value="' . $city->term_id . '">' . esc_html($city->name) . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="w-md-50">
                    <select id="district" name="district"
                      class="form-select h-100 w-100 border-0 text-white bg-red px-1 py-1 cursor-pointer section-stores__select js-select-district">
                      <option value="">-- <?php echo __('Select District', 'meatdeli'); ?> --</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="w-md-20">
                <button type="button" id="btn-near-me"
                  class="btn px-0 fs-13 text-uppercase cursor-pointer fw-bold px-1 px-md-0 h-100 w-md-100 bg-red text-white section-stores__btn js-btn-near-me">
                  <span class="pe-none"><?php echo meatdeli_get_svg_icon('location'); ?></span>
                  <span class="pe-none"><?php echo __('Near me', 'meatdeli'); ?></span>
                </button>
              </div>
            </div>
          </div>
          <p class="my-2 text-center text-uppercase fw-bold"><?php echo __('Or type to search', 'meatdeli'); ?></p>
          <form action="" class="section-stores__search-form border-bottom border-2 border-red js-search-form">
            <div class="input-group border-bottom border-1 border-light d-flex">
              <input type="text" class="form-control flex-fill border-0 bg-transparent"
                placeholder="<?php echo __('Enter your address', 'meatdeli'); ?>"
                aria-label="<?php echo __('Enter your address', 'meatdeli'); ?>" aria-describedby="button-addon2">
              <button class="btn border-0 px-0" type="submit"
                id="button-addon2"><?php echo meatdeli_get_svg_icon('search'); ?> </button>
            </div>
          </form>
        </div>
        <div class="col-12 col-lg-6 section-stores__col mt-2 mt-lg-0 section-stores__col--content">
          <div class="shadow-lg pb-1 bg-white section-stores__list">
            <div
              class="px-2 py-2 gap-1 fs-13 shadow-sm border-bottom d-flex justify-content-between bg-white section-stores__list-header">
              <div class="">
                <span class="section-stores__number-location js-number-location"></span>
                <span><?php echo __('Locations', 'meatdeli'); ?></span>
              </div>
              <div class="js-distance-label">
                <?php echo __('Distance from me', 'meatdeli'); ?>
              </div>
            </div>
            <div id="store-results"
              class="p-1 pb-0 d-flex flex-column gap-1 section-stores__list-content js-store-list"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>