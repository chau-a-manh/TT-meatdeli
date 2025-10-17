<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MeatDeli
 */

get_header();

get_template_part('templates/blocks/hero-banner', null, [
  'class' => 'position-relative',
  'title' => '<h1 class="entry-title">'.get_the_title() .'</h1>',
]);

?>
<div class="py-2 content-page">
  <div class="container">
    <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="entry-content">
          <?php the_content(); ?>
        </div>
    </div>
    </div>
  </div>
</div>


<?php

get_footer();
