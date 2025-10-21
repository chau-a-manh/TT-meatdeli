<?php
/**
 * Main Template
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */
get_header();

if (have_posts()): ?>
  <div class="container">
    <h2 class="section-title"><?php echo __('Other news', 'meatdeli'); ?></h2>
    <div class="row">
      <?php while (have_posts()):
        the_post(); ?>
          <div class="col-12 col-md-4">
        <?php
        get_template_part('templates/blocks/post-card', null, [
          'title' => get_the_title(),
          'image' => get_post_thumbnail_id(),
          'meta' => get_the_date('d/m/Y'),
          'url' => get_the_permalink()
        ]); ?>
          </div>
        <?php   endwhile; ?>
    </div>
    <?php
    the_posts_navigation();

else:

  get_template_part('template-parts/content', 'none');
  ?>
  </div>
  <?php
endif;

get_footer();
