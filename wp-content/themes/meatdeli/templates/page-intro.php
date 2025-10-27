<?php
/**
 * Template Name: Page-intro
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

$section_title = get_field('section-title');
$section_description = get_field('section-description');
$product_image = get_field('product-image');
?>

<div class="layout-intro">
  <?php

  get_template_part('templates/sections/section-title', null, [
    'title' => $section_title
  ]);

  get_template_part('templates/sections/section-description', null, [
    'description' => $section_description
  ]);

  get_template_part('templates/sections/section-image', null, [
    'image' => $product_image
  ]);
  ?>
</div>

<?php get_footer(); ?>
