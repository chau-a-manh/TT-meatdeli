<?php

/**
 * Block: Section About
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'title' => '',
  'description' => '',
  'sub_description' => '',
  'button_text' => '',
  'button_url' => '',
]);

$class = 'section-culinaries';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

$args = [
  'post_type' => 'culinary',
  'posts_per_page' => 4,
];

$query = new WP_Query($args);
if ($query->have_posts()): ?>

  <div class="<?php echo esc_html($class); ?>">
    <div class="position-relative container">
      <?php if (!empty($data['title']) || !empty($data['description'])): ?>
        <div class="mx-auto section-culinaries__header">
          <?php if (!empty($data['title'])): ?>
            <h1 class="text-center section-title section-culinaries__title"><?php echo $data['title']; ?></h1>
          <?php endif; ?>
          <?php if (!empty($data['description'])): ?>
            <div class="text-center section-culinaries__description"><?php echo $data['description']; ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
      <div class="mt-2 section-culinaries__main">
         <?php while ( $query->have_posts() ) : $query->the_post(); ?>
            <div class="text-white text-center d-flex p-1 align-items-center justify-content-center position-relative  overflow-hidden section-culinaries__item">
                <?php if ( has_post_thumbnail() ) {
                   echo wp_get_attachment_image(get_post_thumbnail_id(get_the_ID()), 'large', false, [
                    'class' => 'pe-none position-absolute w-100 h-100 top-0 start-0 section-culinarie__item-image',
                  ]);
                } 
                ?>
                <div class="text-center position-relative z-1">
                    <?php
                    $terms = get_the_terms( get_the_ID(), 'meat' );
                    if ( $terms && ! is_wp_error( $terms ) ) {
                      $first = reset( $terms );
                      echo '<p class="small mb-0 text-uppercase">' . esc_html( $first->name ) . '</p>';
                    } ?>
                  <h3 class="fs-28 section-culinarie__item-title">
                      <?php the_title(); ?>
                  </h3>
                </div>
                <span class="position-absolute top-0 start-0 end-0 bottom-0 opacity-50 bg-black section-culinaries__overlay"></span>
                <a href="<?php the_permalink(); ?>" class="position-absolute top-0 start-0 end-0 bottom-0 z-3" title="<?php the_title(); ?>"></a>
            </div>
          <?php endwhile; ?>
          <?php wp_reset_postdata(); ?>
      </div>
      <?php if (!empty($data['button_text']) && !empty($data['button_url'])): ?>
        <div class="mt-1 text-center section-culinaries__footer">
          <?php if (!empty($data['sub_description'])): ?>
            <div class="text-center section-culinaries__sub_description"><?php echo $data['sub_description']; ?></div>
          <?php endif; ?>
          <?php get_template_part('templates/core-blocks/button', null, [
            'class' => 'mt-1 rounded-2 section-culinaries__button',
            'button_text' => $data['button_text'],
            'button_url' => $data['button_url'],
          ]); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>