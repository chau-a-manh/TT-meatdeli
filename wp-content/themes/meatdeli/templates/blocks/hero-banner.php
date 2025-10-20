<?php

/**
 * Block: Hero Banner
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
  'image_html' => '',
  'title' => '',
  'title_tag' => 'div'
]);

$class = 'position-relative overflow-hidden hero-banner';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';
$title = $data['title'];
?>
<div class="<?php echo esc_html($class); ?>">
  <?php if (!empty($data['image_html'])) {
    echo $data['image_html'];
  } else { ?>
    <img class="pe-none w-100 h-auto hero-banner__image"
      src="<?php echo get_theme_file_uri('static-assets/images/banner.png'); ?>" alt="<?php echo esc_html($data['title']); ?>" width="3200" height="1314"
      loading="lazy">
  <?php } ?>
  <span class="position-absolute top-0 start-0 bottom-0 end-0 bg-black opacity-50"></span>
  <img class="position-absolute start-0 bottom-0 end-0 pe-none w-100 h-auto hero-banner__image-position-absolute"
      src="<?php echo get_theme_file_uri('static-assets/images/topbg.png'); ?>" alt="<?php echo esc_html($data['title']); ?>" width="1923" height="225"
      loading="lazy">
      <?php if(!empty($title)) : ?>
  <div
    class="d-flex justify-content-center align-items-center text-white position-absolute top-0 start-0 bottom-0 end-0 hero-banner__inner">
    <?php echo '<'.$data['title_tag'].' class="fs-35 fw-bold text-uppercase">'. $title.'</'.$data['title_tag'].'>';?>
    
  </div>
  <?php endif; ?>
</div>
<?php
