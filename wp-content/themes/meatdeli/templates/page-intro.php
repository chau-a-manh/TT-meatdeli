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
        'desktop_image' => '//uploads/2025/10/img-page-intro-header.png',
        'mobile_image' => '/uploads/2025/10/page-intro-logo-mobile.png',
      ]
    ],
  ]);
  ?>

</div>

<?php get_footer(); ?>
