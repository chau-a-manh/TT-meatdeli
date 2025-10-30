<?php
/**
 * Section: Title
 */

$data = wp_parse_args($args, [
  'title' => ''
]);

if (!empty($data['title'])): ?>
  <div class="section-title">
    <h2><?php echo esc_html($data['title']); ?></h2>
  </div>
<?php endif; ?>
