<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MeatDeli
 */

?>

<div class="single-content">
  <div class="container">
    <div class="row justify-content-center">
    <div class="col-12 col-lg-8">
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
        <header class="py-2 mb-3 border-bottom entry-header">
          <p class="mb-1 fw-bold text-center entry-header__date">
            <?php echo __('Posted on ','meatdeli'); ?>
            <span class="text-red"><?php echo get_the_date('d/m/Y'); ?></span>
          </p>
          <?php
          if ( is_singular() ) :
            the_title( '<h1 class="mb-0 text-center entry-title">', '</h1>' );
          else :
            the_title( '<h2 class="mb-0 text-center entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
          endif;
        ?>
        </header>
        <div class="entry-content">
          <?php the_content(); ?>
        </div>
      </article>
    </div>
    </div>
  </div>
</div>

