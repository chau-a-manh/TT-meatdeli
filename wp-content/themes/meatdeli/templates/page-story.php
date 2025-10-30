<?php

/**
 * Template Name: Story
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

$background = get_field('background');
$banner = get_field('banner');
$section_video = get_field('section_video');
$section_process = get_field('section_process');
$section_advantages = get_field('section_advantages');
$section_posts = get_field('section_posts');
?>

<div class="layout-story position-relative">
  <?php if (!empty($background)) {
    echo wp_get_attachment_image($background, 'full', null, [
      'class' => 'pe-none position-absolute w-100 h-100  object-fit-cover object-position-top-center top-0 left-0 layout-story__background'
    ]);
  }
  ?>
  <?php if (!empty($banner)) {
    get_template_part('templates/blocks/banner-video', null, [
      'image' => $banner['background'],
      'video_url' => $banner['video_url'],
    ]);
  }
  if (!empty($section_video)) {
    get_template_part('templates/blocks/section-video', null, [
      'title_image' => $section_video['title_image'],
      'image' => $section_video['background'],
      'video_url' => $section_video['video_url'],
    ]);
  }
  ?>
  <div class="block-inner pt-1 position-relative">
    <?php if (!empty($background)) {
      echo wp_get_attachment_image($background, 'full', null, [
        'class' => 'pe-none position-absolute w-100 h-100 object-fit-cover object-position-top-center top-0 left-0 layout-story__background'
      ]);
    }
    if (!empty($section_process)) {
      get_template_part('templates/blocks/section-process', null, $section_process);
    }
    if (!empty($section_advantages)) {
      get_template_part('templates/blocks/section-advantages', null, $section_advantages);
    }
    if (!empty($section_posts)) {
      get_template_part('templates/blocks/section-post-story', null, $section_posts);
    }
    ?>
  </div>
</div>

<?php get_footer();
