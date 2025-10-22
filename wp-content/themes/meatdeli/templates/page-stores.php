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

?>

<div class="layout-stores">
  <?php
    get_template_part('templates/blocks/section-stores', null, [
      'image' => get_post_thumbnail_id()
    ]);
  ?>
</div>

<?php get_footer();
