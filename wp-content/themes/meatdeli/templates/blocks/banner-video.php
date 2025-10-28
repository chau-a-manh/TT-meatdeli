<?php
/**
 * Block: Banner Video
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
  'class' => '',
  'image' => '',
  'video_url' => '',
]);

$class = 'position-relative overflow-hidden banner-video';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
?>
<?php if (!empty($data['video_url'])): ?>
  <div class="<?php echo esc_html($class); ?>">
    <div class="position-relative pt-4 block-inner">
        <?php if (!empty($data['image'])):
          echo wp_get_attachment_image($data['image'], 'full', null, [
            'class' => 'position-absolute w-100 h-100 pe-none top-0 left-0 banner-video__background'
          ]);
        endif; ?>
        <video autoplay="" loop="" muted="" playsinline="" class="position-relative banner-video__video w-100 h-auto">
          <source src="<?php echo esc_html($data['video_url']); ?>" type="video/mp4">
        </video>
    </div>
  </div>
<?php endif; ?>