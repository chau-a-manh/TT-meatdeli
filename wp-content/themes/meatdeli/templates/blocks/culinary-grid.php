<?php
/**
 * Block: Culinary Grid
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
  'title' => __('Other delicious dishes', 'meatdeli'),
  'meat' =>  '',
  'dish' => '',
  'posts_per_page' => 9,
  'post_not_in' => '',
  'total_pages' => 1,
  'paged' => 1,
  'post_ids' => []
]);

$_class = 'culinary-grid';
$_class .= !empty( $data['class'] ) ? esc_attr(' ' . $data['class']) : '';

$_column_class = 'col-12 col-md-2 col-lg-4 mt-2 culinary-grid__col';
$_column_class .= !empty($data['column_class']) ? esc_attr(' ' . $data['column_class']) : '';

?>
	<div class="<?php echo esc_html($_class); ?>" data-block="culinary-grid">
		<div class="container">
			<?php if ( !empty( $data['title'] )): ?>
        <h2 class="h4 m-0 fw-bold text-center culinary-grid__title"><?php echo esc_html($data['title']); ?></h2>
			<?php endif; ?>
      <?php if ( !empty( $data['post_ids'] ) ) : ?>
			<div class="culinary-grid__main js-culinary-grid-main">
				<div class="row">
					<?php foreach ( $data['post_ids'] as $post_id ): ?>
						<div class="<?php echo esc_attr( $_column_class ); ?>">
							<?php get_template_part('templates/blocks/culinary-card', null, [
								'class' => 'flex-grow-1 d-flex flex-column',
								'post_id' => $post_id
							]); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
        <?php if ($data['total_pages'] > 1): ?>
          <div class="mt-2 culinary-grid__pagination js-culinary-grid-pagination" data-current-page="<?php echo $data['paged']; ?>"
            data-total-pages="<?php echo $data['total_pages']; ?>" data-posts-per-page="<?php echo $data['posts_per_page']; ?>"
            data-meat="<?php echo $data['meat']; ?>" data-dish="<?php echo $data['dish']; ?>" data-post-not-in="<?php echo $data['post_not_in']; ?>">
            <?php get_template_part('templates/blocks/pagination', '', [
                'paged' => $data['paged'],
                'total_pages' => $data['total_pages'],
            ]); ?>
          </div>
        <?php endif; ?>
      <?php else : ?>
        <p class="text-center"><?php echo __('No dishes available at the moment', 'meatdeli'); ?></p>
      <?php endif; ?>
		</div>
	</div>

