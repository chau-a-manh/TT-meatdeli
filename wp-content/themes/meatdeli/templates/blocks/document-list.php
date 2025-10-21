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

if ( !empty( $data['post_ids'] ) ) : ?>
	<div class="<?php echo esc_html($class); ?>">
		<div class="container">
			<?php if ( !empty( $data['title'] )): ?>
				<div class="mb-2 text-center document-list__header">
					<h2 class="h2 fw-bold m-0 document-list__title"><?php echo esc_html($data['title']); ?></h2>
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
		</div>
	</div>
<?php endif;
