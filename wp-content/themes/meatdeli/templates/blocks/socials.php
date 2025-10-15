<?php 
$data = wp_parse_args($args, [
  'class' => '',
	'socials' => [],
]);

$class = 'socials';

$class .= !empty($data['class']) ? ' ' .$data['class'] : '';
?>
<?php if(!empty($data['socials'])) : ?>
<div class="<?php echo esc_html($class); ?>">
  <div
    class="d-flex align-items-center m-0 flex-wrap socials__items">
      <?php foreach($data['socials'] as $key => $value) :?>
        <a href="<?php echo esc_url($value); ?>" class="rounded-circle bg-white text-red d-flex align-items-center justify-content-center border border-1 socials__item" title="<?php echo esc_html($key); ?>"><?php echo meatdeli_get_svg_icon($key); ?></a>
      <?php endforeach; ?>
  </div>
</div>

<?php endif; ?>