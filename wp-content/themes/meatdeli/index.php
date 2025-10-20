<?php
/**
 * Main Template
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */
get_header();

if (is_home() && !is_front_page()):
  $blog_page_id = get_option('page_for_posts');
  get_template_part('templates/blocks/hero-banner', null, [
    'class' => 'position-relative',
    'title' => get_the_title($blog_page_id),
    'title_tag' => 'h1',
  ]);

  get_template_part('templates/blocks/popular-posts', null, [
    'class' => 'mb-3'
  ]);
?>
<?php
endif;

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