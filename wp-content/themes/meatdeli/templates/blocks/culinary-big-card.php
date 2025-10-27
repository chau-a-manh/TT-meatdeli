<?php
/**
 * Block: Culinary Big Card
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
  'post_id' => ''
]);

if (!empty($data['post_id'])):

  $post_title = get_the_title($data['post_id']);
  $post_url = get_permalink($data['post_id']);
  $post_thumbnail_id = get_post_thumbnail_id($data['post_id']);
  $info = get_field('info', $data['post_id']);
  $info_items = [
    [
      'label' => __('Preparation Time', 'meatdeli'),
      'value' => $info['preparation_time'] ?? '',
      'unit' => __('minutes', 'meatdeli'),
    ],
    [
      'label' => __('Cooking Time', 'meatdeli'),
      'value' => $info['cooking_time'] ?? '',
      'unit' => __('minutes', 'meatdeli'),
    ],
  ];

  $meat_terms = get_the_terms($data['post_id'], 'meat');
  $meat_term_name = !empty($meat_terms) && !is_wp_error($meat_terms) ? $meat_terms[0]->name : null;

  $_class = 'position-relative culinary-big-card';


  ?>
  <div class="<?php echo esc_html($_class); ?>">
    <div class="container">
      <h2 class="text-center section-title section-title__title">
        <?php esc_html_e('Latest delicious dishes', 'meatdeli'); ?>
      </h2>
      <div class="mt-2 py-6 position-relative bg-dark overflow-hidden culinary-big-card__main rounded-4">
        <?php if (!empty($post_thumbnail_id)) {
          echo wp_get_attachment_image($post_thumbnail_id, 'full', null, [
            'class' => 'pe-none position-absolute w-100 h-100 object-fit-cover top-0 left-0 culinary-big-card__image',
          ]);
        }
        ?>
        <div class="position-relative py-6 d-flex culinary-big-card__content">
          <div class="ms-auto me-2 bg-white rounded-4 p-2 text-center culinary-big-card__inner">
            <p class="m-0 text-red culinary-big-card__term"><?php echo esc_html($meat_term_name); ?></p>
            <h3 class="fw-bold fs-16 culinary-big-card__title"><?php echo esc_html($post_title); ?></h3>
            <p class="border-top fs-13 py-1 border-bottom border-1 culinary-big-card__meta">
              <?php foreach ($info_items as $index => $item): ?>
                <?php if (!empty($item['value'])): ?>
                  <?php if ($index > 0): ?><span class="separator">|</span><?php endif; ?>
                  <span><?php echo esc_html($item['label']) ?>:</span>
                  <span><?php echo esc_html($item['value']) . ' ' . esc_html($item['unit']); ?></span>
                <?php endif; ?>
              <?php endforeach; ?>
            </p>
            <div class="text-center mt-2 culinary-big-card__footer">
              <?php get_template_part('templates/core-blocks/button', null, [
                'button_text' => __('See cooking instructions', 'meatdeli'),
                'button_url' => $post_url,
                'type' => 'primary',
                'class' => 'culinary-big-card__button'
              ]); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif;
