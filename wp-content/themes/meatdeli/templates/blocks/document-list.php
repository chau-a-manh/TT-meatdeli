<?php
/**
 * Block: Document List
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
	'class' => '',
	'title' => '',
	'post_ids' => [],
]);

$_class = 'document-list';
$_class .= !empty( $data['class'] ) ? esc_attr( ' ' . $data['class']) : '';

if ( !empty( $data['post_ids'] ) ) : ?>
	<div class="<?php echo esc_attr( $_class ); ?>">
		<div class="container document-list__container">
			<?php if ( !empty( $data['title'] )): ?>
				<div class="mb-2 mb-lg-4 text-center document-list__header">
					<h2 class="h4 d-inline-flex text-uppercase fw-bold m-0 border-bottom border-dark document-list__title"><?php echo esc_html($data['title']); ?></h2>
				</div>
			<?php endif; ?>
			<div class="document-list__main">
				<?php foreach ( $data['post_ids'] as $post_id ): ?>
					<div class="col-12 mb-2 document-list__col">
						<?php get_template_part('templates/blocks/document-item', null, [
							'post_id' => $post_id
						]); ?>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="mt-2 mt-lg-3 mb-2 text-center document-list__footer">
				<?php get_template_part('templates/core-blocks/button', null, [
					'button_text' => __('Read more', 'meatdeli'),
					'type' => 'gray',
					'class' => 'fs-14 btn-sm document-list__footer-button js-load-more-button'
				]); ?>
			</div>
		</div>
	</div>
<?php endif;
