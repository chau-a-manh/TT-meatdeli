<?php
/**
 * Block: Post Grid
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

$class = 'post-grid';
$class .= !empty($data['class']) ? ' ' . $data['class'] : '';

if ( !empty( $data['post_ids'] ) ) : ?>
	<div class="<?php echo esc_html($class); ?>">
		<div class="container">
			<?php if ( !empty( $data['title'] )): ?>
				<div class="mb-2 text-center post-grid__header">
					<h2 class="h2 fw-bold m-0 post-grid__title"><?php echo esc_html($data['title']); ?></h2>
				</div>
			<?php endif; ?>
			<div class="post-grid__main">
				<div class="row">
					<?php foreach ( $data['post_ids'] as $post_id ): ?>
						<div class="col-12 col-md-4 mb-2 post-grid__col">
							<?php get_template_part('templates/blocks/post-card', null, [
								'title' => get_the_title($post_id),
								'image' => get_post_thumbnail_id($post_id),
								'meta' => get_the_date('d/m/Y', $post_id),
								'url' => get_the_permalink($post_id),
							]); ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
<?php endif;
