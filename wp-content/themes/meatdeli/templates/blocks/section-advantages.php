<?php
/**
 * Block: section advantages
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
  'class' => '',
  'header_image' => '',
  'image' => '',
  'content' => [],
]);

$class = 'position-relative overflow-hidden section-advantages';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
?>
<?php if (!empty($data['content'])): ?>
  <div class="<?php echo esc_html($class); ?>">
    <?php if (!empty($data['header_image'])):
      get_template_part('templates/core-blocks/image', null, [
        'class' => 'mb-lg-3 text-center section-advantages__header is-animation fade-in-bottom',
        'image_id' => $data['header_image'],
        'image_class' => 'w-100 h-auto mx-auto section-advantages__header-image',
        'image_size' => 'full',
        'lazyload' => true,
      ]);
    endif; ?>
    <div class="mt-3 container">
      <div class="row">
        <?php if (!empty($data['image'])): ?>
          <div class="col-12 col-md-5">
            <?php get_template_part('templates/core-blocks/image', null, [
              'class' => 'mb-lg-3 text-center is-animation fade-in-left',
              'image_id' => $data['image'],
              'image_class' => 'w-100 h-auto mx-auto section-advantages__image',
              'image_size' => 'full',
              'lazyload' => true,
            ]); ?>
          </div>
        <?php endif; ?>
        <div class="col-12  col-md-7">
          <div class="ps-md-2">
            <?php foreach ($data['content'] as $item): ?>
              <?php if (!empty($item['title']) || !empty($item['image']) || !empty($item['description'])): ?>
                <div class="d-flex mb-2 section-advantages__item">
                  <?php if (!empty($item['image'])):
                    get_template_part('templates/core-blocks/image', null, [
                      'class' => 'text-center is-animation fade-in-bottom w-25',
                      'image_id' => $item['image'],
                      'image_class' => 'w-auto h-auto mx-auto',
                      'image_size' => 'full',
                      'lazyload' => true,
                    ]);
                  endif; ?>
                  <?php if (!empty($item['title']) || !empty($item['description'])): ?>
                    <div class="ps-1 w-75 section-advantages__item-content">
                      <?php if (!empty($item['title'])): ?>
                        <h3 class="fs-32 mb-0"><?php echo $item['title']; ?></h3>
                      <?php endif; ?>
                      <?php if (!empty($item['description'])): ?>
                        <div class="fs-48 text-red fw-bold section-advantages__step-description">
                          <?php echo $item['description']; ?>
                        </div>
                      <?php endif; ?>
                      <div class="is-animation fade-in-bottom fs-36"><?php echo meatdeli_get_svg_icon('chevrons-down'); ?></div>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>