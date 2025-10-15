<?php 

/**
 * Block: Section awards
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',

]);

$data = wp_parse_args($args, [
  'class' => '',
  'items' => []
]);

$class = 'section-awards';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

?>
<div class="<?php echo esc_html($class); ?>">

</div>