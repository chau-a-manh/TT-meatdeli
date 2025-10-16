<?php 
/**
 * Block: Section Posts
 *
 * 
 * */

$data = wp_parse_args($args, [
  'class' => '',
]);


$class = 'section-posts';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

?>
<div class="<?php echo esc_html($class); ?>">

</div>