<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package MeatDeli
 */

get_header();

$image_html = '';

$title = '';

if ('post' === get_post_type()) {
   $page_news_id = get_field('page_news', 'option');
  $categories = get_the_category();
  if (!empty($categories)) {
    $first = reset($categories);
    if (!empty($categories)) {
      $first = reset($categories);
      $category_ids = wp_list_pluck($categories, 'term_id');
    } else {
      $category_ids = [];
    }
  }

  if(!empty( $page_news_id )) {
    $title = get_the_title(  $page_news_id );
  } else {
    $title = __('News', 'meatdeli');
  }

  $related_posts_args = [
    'category__in' => $category_ids,
    'post__not_in' => [get_the_ID()],
    'posts_per_page' => 6,
  ];

  $related_posts_query = new WP_Query($related_posts_args);
} elseif ('culinary' === get_post_type()) {

  $page_culinaries_id = get_field('page_culinaries', 'option');

  if(!empty( $page_culinaries_id )) {
    $title = get_the_title(  $page_culinaries_id );
  } else {
    $title = __('Culinary corner', 'meatdeli');
  }


  ob_start(); ?>
   <img class="pe-none w-100 h-auto hero-banner__image"
      src="<?php echo get_theme_file_uri('static-assets/images/banner-culinary.png'); ?>" alt="<?php echo esc_html($data['title']); ?>" width="3200" height="1314"
      loading="lazy">
      <?php
  $image_html = ob_get_clean();
}


	$parent_page = get_page_by_path('tin-tuc');
	$parent_title = !empty($parent_page) ? $parent_page->post_title : get_the_title();

	get_template_part('templates/blocks/hero-image', null, [
		'class' => 'mb-2 mb-lg-4',
		'title' => $parent_title,
		'static_mobile_filename' => 'banner.png',
		'static_pc_filename' => 'banner.png',
	]);

while (have_posts()):
  the_post();
  get_template_part('templates/content', get_post_type());
endwhile;

if (!empty($related_posts_query) && $related_posts_query->have_posts()) : ?>
  <div class="mt-3 related-posts">
    <div class="container">
      <div class="border-top pt-3 related-posts__inner">
        <h2 class="section-title text-center mb-1"><?php echo __('Related posts', 'meatdeli'); ?></h2>
        <div class="row g-3">
        <?php
          while ($related_posts_query->have_posts()) : $related_posts_query->the_post();  ?>
            <div class="col-12 col-sm-2 col-md-4">
              <?php
                get_template_part('templates/blocks/post-card', null, [
                  'title' => get_the_title(),
                  'image' => get_post_thumbnail_id(),
                  'meta'  =>get_the_date('d/m/Y'),
                  'url' => get_the_permalink()
                ]);
              ?>
            </div>
          <?php endwhile;
          ?>
        </div>
      </div>
    </div>
  </div>
 <?php
endif;
wp_reset_postdata();
?>
<?php

get_footer();
