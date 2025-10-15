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
$section_posts = get_field('section_posts');
$section_awards = get_field('section_awards');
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
    'class' => 'position-relative',
    'title' => $section_story['title'],
    'description' => $section_story['description'],
    'image' => $section_story['image'],
    'image_mobile' => $section_story['image_mobile'],
    'button_text' => $section_story['button_text'],
    'button_url' => $section_story['button_url'],
  ]);

  get_template_part('templates/blocks/section-posts', null, [
    'class' => 'position-relative',
    'title' => $section_posts['title'],
    'description' => $section_posts['description'],
    'categories' => $section_posts['categories'],
    'sub_description' => $section_posts['sub_description'],
    'button_text' => $section_posts['button_text'],
    'button_url' => $section_posts['button_url'],
  ]);

  get_template_part('templates/blocks/section-awards', null, [
    'class' => 'position-relative',
    'title' => $section_awards['title'],
    'description' => $section_awards['description'],
    'awards' => $section_awards['awards'],
  ]);
  ?>
</div>

<?php get_footer();
