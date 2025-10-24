<?php
/**
 * Block: Pagination
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
  'class' => '',
  'paged' => 1,
  'total_pages' => '',
]);

$_class = 'd-flex align-items-center justify-content-center post-grid-pagination';
$_class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';
$paged = (int) $data['paged'];
$total_pages = (int) $data['total_pages'];

if ($total_pages > 1): ?>
  <div class="<?php echo esc_attr($_class); ?>">
      <?php if ($paged > 1): ?>
        <button class="btn btn-sm btn-outline-dark  js-page-number post-grid-pagination__btn fw-bold" data-page="<?php echo $paged - 1; ?>">
          <?php echo __('Prev page', 'meatdeli'); ?>
        </button>
      <?php endif; ?>
      <?php
      $range = 2;
      $start = $paged - $range;
      $end = $paged + $range;
      if ($start < 1) {
        $end += (1 - $start);
        $start = 1;
      }
      if ($end > $total_pages) {
        $start -= ($end - $total_pages);
        $end = $total_pages;
      }
      if ($start < 1) {
        $start = 1;
      }
      for ($i = $start; $i <= $end; $i++):
        $is_current = ($i === $paged);
      ?>
        <button
          class="btn fw-bold btn-sm post-grid-pagination__btn js-page-number<?php echo $is_current ? ' btn-danger pe-none' : ' btn-outline-dark'; ?>"
          data-page="<?php echo $i; ?>">
          <?php echo $i; ?>
        </button>
      <?php endfor; ?>
      <?php if ($paged < $total_pages): ?>
        <button class="btn btn-sm btn-outline-dark js-page-number post-grid-pagination__btn fw-bold" data-page="<?php echo $paged + 1; ?>">
          <?php echo __('Next page', 'meatdeli'); ?>
        </button>
      <?php endif; ?>
  </div>
<?php endif; ?>
