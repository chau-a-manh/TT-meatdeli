<?php
/**
 * Template Name: Intro
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.0.0
 */

get_header();

// Lấy dữ liệu từ ACF (nếu có)
$section_header = get_field('section_header');
$section_slider = get_field('section_slider');
?>

<div class="layout-intro">

  <?php
  // ----- HEADER -----
  get_template_part('templates/blocks/section-header', null, [
    'logo' => $section_header['logo'] ?? '/bitrix/templates/Meatdeli/img/gnlc/logo-mobile.svg',
    'menu_items' => $section_header['menu_items'] ?? [
      ['title' => 'Trang Chủ', 'url' => '/'],
      ['title' => 'Gà Ngon LaChanh', 'url' => '#'],
      ['title' => 'Góc Ẩm Thực', 'url' => '#gocamthuc'],
      ['title' => 'Mua Hàng', 'url' => '#muangay1'],
    ],
  ]);

  // ----- SLIDER -----
  get_template_part('templates/blocks/section-slider', null, [
    'items' => $section_slider ?: [
      [
        'desktop_image' => '/upload/iblock/221/221c575d39a2d96e80142fc8e95b26fd.png',
        'mobile_image' => '/upload/iblock/9ee/9ee284c14d69c0ea44a7e051698e7d81.png',
      ]
    ],
  ]);
  ?>

</div>

<?php get_footer(); ?>
