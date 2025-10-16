<?php 

/**
 * Block: Section story
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',

]);

$class = 'section section-story';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

?>
<div class="<?php echo esc_html($class); ?>">

</div>