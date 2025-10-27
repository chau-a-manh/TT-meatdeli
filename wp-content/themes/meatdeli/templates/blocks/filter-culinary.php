<?php 
/**
 * Block: Filter culinary
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
  'class' => '',
  'dish_options' => [],
  'dish_active' => '',
  'meat_options' => [],
  'meat_active' => '',
  'permalink' => ''
]);

$_class = 'filter-culinary';
$_class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';
?>
<div id="filtertool" class="<?php echo esc_attr($_class); ?>" data-block="filter-culinary">
  <div class="container">
    <form class="filter-culinary__form" method="get" data-page="<?php echo esc_url($data['permalink']); ?>">
      <div class="d-flex 	justify-content-center align-items-center filter-culinary__selects">
        <div class="filter-culinary__select" class="position-relative">
          <select id="meat-filter" name="meat" class="position-relative border-0">
            <?php if(empty($data['meat_active'])) : ?>
              <option value="" >
                <?php echo __('-- Select meat --', 'meatdeli'); ?>
              </option>
            <?php
            endif;
            foreach ($data['meat_options'] as $option): ?>
              <option
                value="<?php echo esc_attr($option['value'] ?? $option['slug']); ?>"
                <?php selected($data['meat_active'], $option['value'] ?? $option['slug']); ?>>
                <?php echo esc_html($option['label'] ?? $option['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="filter-culinary__select" class="position-relative">
          <select id="dish-filter" name="dish" class="position-relative  border-0">
              <?php if(empty($data['dish_active'])) : ?>
              <option  value="" >
                <?php echo __('-- Select Dish --', 'meatdeli'); ?>
              </option>
            <?php
            endif;
            foreach ($data['dish_options'] as $option): ?>
              <option
                value="<?php echo esc_attr($option['value'] ?? $option['slug']); ?>" 
                <?php selected($data['dish_active'], $option['value'] ?? $option['slug']); ?>>
                <?php echo esc_html($option['label'] ?? $option['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
    </form>
  </div>
</div>

