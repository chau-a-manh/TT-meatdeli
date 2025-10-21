<?php
/**
 * Block: Culinary Big Card
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'post_id' => ''
]);

$post_title = get_the_title( $data['post_id'] );
$post_url   = get_permalink( $data['post_id']);
$post_thumbnail_id = get_post_thumbnail_id( $data['post_id'] );
$meat_terms = get_the_terms($data['post_id'], 'meat');
$meat_term_name = !empty( $meat_terms ) && !is_wp_error( $meat_terms ) ? $meat_terms[0]->name : null;
$preparation_time = get_field('preparation_time', $data['post_id']);
$cooking_time = get_field('cooking_time', $data['post_id']);

$post_metas = [
	[
		'label' => __('Preparation time', 'meatdeli'),
		'value' => $preparation_time
	],
	[
		'label' => __('Cooking time', 'meatdeli'),
		'value' => $cooking_time
	]
];

$_class = 'position-relative culinary-big-card';

if ( !empty( $data['post_title']) ) :
	?>
	<div class="<?php echo esc_html($_class); ?>">
		<?php get_template_part('templates/core-blocks/image', null, [
			'image_id' => $post_thumbnail_id,
			'class' => 'position-absolute top-0 left-0 w-100 h-100 pe-none culinary-big-card__image'
		]); ?>
		<div class="culinary-big-card__content">
			<div class="bg-white rounded-4 p-2 text-center culinary-big-card__inner">
				<p class="m-0 text-warning culinary-big-card__term"><?php echo esc_html( $meat_term_name ); ?></p>
				<h3 class="culinary-big-card__title"><?php echo esc_html( $data['title'] ); ?></h3>
				<p class="culinary-big-card__meta">
					<?php foreach( $post_metas as $index => $post_meta ) : ?>
						<?php if ($index > 0) :?><span class="separator">|</span><?php endif; ?>
						<span><?php echo esc_html( $post_meta['label'] ) ?>:</span>
						<span><?php echo esc_html( $post_meta['value'] ); ?></span>
					<?php endforeach; ?>
				</p>
				<div class="text-center mt-2 culinary-big-card__footer">
					<?php get_template_part('templates/core-blocks/button', null, [
						'button_text' => __('See cooking instructions', 'meatdeli'),
						'button_url'  => $post_url,
						'type' => 'primary',
						'class' => 'culinary-big-card__button'
					]); ?>
				</div>
			</div>
		</div>
	</div>
<?php endif;
