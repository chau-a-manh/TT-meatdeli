<?php
/**
 * Block: section Video
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
  'class' => '',
  'title_image' => '',
  'image' => '',
  'video_url' => '',
]);

$class = 'position-relative overflow-hidden section-video';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
?>
<?php if (!empty($data['video_url'])): ?>
  <div class="<?php echo esc_html($class); ?>">
    <div class="position-relative block-inner">
        <?php if (!empty($data['image'])):
          echo wp_get_attachment_image($data['image'], 'full', null, [
            'class' => 'position-relative w-100 h-auto  section-video__background'
          ]);
        endif; ?>
        <div class="section-video__wrapper">
          <?php if (!empty($data['title_image'])):
          echo wp_get_attachment_image($data['title_image'], 'full', null, [
            'class' => 'position-relative h-auto section-video__title-image'
          ]);
        endif; ?>
          <video autoplay="" loop="" muted="" playsinline="" class="section-video__video w-100 h-auto">
            <source src="<?php echo esc_html($data['video_url']); ?>" type="video/mp4">
          </video>
        </div>
    </div>
  </div>
<?php endif; ?>