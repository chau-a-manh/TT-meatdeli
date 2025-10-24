<?php
/**
 * Block: Culinary Grid
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'class' => '',
	'title' => '',
	'column_class' => '',
	'post_ids' => []
]);

$_class = 'culinary-grid';
$_class .= !empty( $data['class'] ) ? esc_attr(' ' . $data['class']) : '';

$_column_class = 'col-12 col-md-2 col-lg-4 mt-2 culinary-grid__col';
$_column_class .= !empty($data['column_class']) ? esc_attr(' ' . $data['column_class']) : '';

if ( !empty( $data['post_ids'] ) ) : ?>
	<div class="<?php echo esc_html($_class); ?>">
		<div class="container">
			<?php if ( !empty( $data['title'] )): ?>
				<div class="mb-2 mb-lg-3 text-center culinary-grid__header">
					<h2 class="h4 m-0 fw-bold culinary-grid__title"><?php echo esc_html($data['title']); ?></h2>
				</div>
			<?php endif; ?>
			<div class="culinary-grid__main">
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
		</div>
	</div>
<?php endif;
