<?php
/**
 * Template part for displaying Culinaries
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package MeatDeli
 */

?>

<div class="content-culinary">
  <div class="container">
    <?php if (has_post_thumbnail()) {
      get_template_part('templates/core-blocks/image', null, [
        'class' => 'position-relative overflow-hidden content-culinary__banner',
        'image_id' => get_post_thumbnail_id(),
        'image_class' => 'position-absolute w-100 h-100 top-0 start-0 end-0 bottom-0',
        'image_size' => 'full',
        'lazyload' => true,
      ]);
    }
    ?>
    <div class="position-relative z-2 content-culinary__main">
      <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
          <div class="bg-white p-2 content-culinary__main-wrapper">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
              <header class="py-2 mb-3 border-bottom entry-header">
                 <?php
                    $terms = get_the_terms( get_the_ID(), 'meat' );
                    if ( $terms && ! is_wp_error( $terms ) ) {
                      $first = reset( $terms );
                      echo '<p class="text-center text-red mb-0 text-uppercase">' . esc_html( $first->name ) . '</p>';
                    } ?>
                <?php
                the_title('<h1 class="mb-0 text-center entry-title">', '</h1>');
                ?>
              </header>
              <div class="entry-content content-culinary__entry-content ">
                <?php the_content(); ?>
              </div>
            </article>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>