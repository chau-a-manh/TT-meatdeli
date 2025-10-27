<?php

/**
 * Template Name: Stores
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

$section_story = get_field('section_stores');
$section_contact = get_field('section_contact');
?>

<div class="layout-stores">
  <?php
    get_template_part('templates/blocks/section-stores', null, [
      'image' => $section_story['background_image'],
      'title' => $section_story['title'],
    ]);

    get_template_part('templates/blocks/section-contact', null, [
      'class' => 'py-3',
      'content_left' => $section_contact['content_left'],
      'hotline' => $section_contact['hotline'],
      'content_right' => $section_contact['content_right'],
      'address' => $section_contact['address'],
      'email' => $section_contact['email'],
    ]);
  ?>
</div>

<?php get_footer();
