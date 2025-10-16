<?php

/**
 * Template Name: Home
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

$section_slider = get_field('section_slider');
$section_intro = get_field('section_intro');
$section_story = get_field('section_story');
$section_culinaries = get_field('section_culinaries');
$section_awards = get_field('section_awards');
$section_logos = get_field('section_logos');
?>

<div class="layout-home">
  <?php
  get_template_part('templates/blocks/section-slider', null, [
    'class' => 'position-relative',
    'items' => $section_slider
  ]);

  get_template_part('templates/blocks/section-intro', null, [
     'class' => 'position-relative overflow-hidden',
    'title' => $section_intro['title'],
    'description' => $section_intro['description'],
    'image' => $section_intro['image'],
    'image_mobile' => $section_intro['image_mobile'],
  ]);

  get_template_part('templates/blocks/section-story', null, [
    'title' => $section_story['title'],
    'logo' => get_field('site_logo', 'option'),
    'description' => $section_story['description'],
    'image' => $section_story['image'],
    'image_mobile' => $section_story['image_mobile'],
    'button_text' => $section_story['button_text'],
    'button_url' => $section_story['button_url'],
  ]);

  get_template_part('templates/blocks/section-culinaries', null, [
    'title' => $section_culinaries['title'],
    'description' => $section_culinaries['description'],
    'sub_description' => $section_culinaries['sub_description'],
    'button_text' => $section_culinaries['button_text'],
    'button_url' => $section_culinaries['button_url'],
  ]);

  get_template_part('templates/blocks/section-awards', null, [
    'class' => 'position-relative',
    'title' => $section_awards['title'],
    'description' => $section_awards['description'],
    'items' => $section_awards['awards'],
  ]);
   get_template_part('templates/blocks/section-logos', null, [
    'class' => 'position-relative',
    'title' => $section_logos['title'],
    'description' => $section_logos['description'],
    'items' => $section_logos['logos'],
  ]);
  ?>
</div>

<?php get_footer();
