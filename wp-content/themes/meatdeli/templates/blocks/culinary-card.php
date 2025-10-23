<?php
/**
 * Block: Culinary Card
 *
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

$_class = 'position-relative culinary-card';
$_class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';

if ( !empty( $post_title ) ) :
	?>
	<div class="<?php echo esc_html($_class); ?>">
		<a class="w-100 d-flex" href="<?php echo esc_url_raw( $post_url ); ?>">
			<?php get_template_part('templates/core-blocks/image', null, [
				'image_id' => $post_thumbnail_id,
				'image_size' => 'large',
				'image_lazyload' => true,
				'class' => 'w-100 ratio ratio-4x3 image--cover pe-none culinary-card__image'
			]); ?>
		</a>
		<div class="w-100 d-flex justify-content-center flex-grow-1 mt-1 culinary-card__content">
			<div class="px-2 d-flex flex-column text-center culinary-card__inner">
				<p class="m-0 fs-14 text-primary text-uppercase culinary-card__term"><?php echo esc_html( $meat_term_name ); ?></p>
				<h3 class="h5 m-0 fw-bold culinary-card__title">
					<a class="text-decoration-none text-dark culinary-card__title-link" href="<?php echo esc_url_raw( $post_url ); ?>"><?php echo esc_html( $post_title ); ?></a>
				</h3>
				<div class="w-100 d-block mb-1 culinary-card__spacer pe-none"></div>
				<p class="mt-auto mb-0 fs-12 text-dark border-top border-bottom py-1 culinary-card__meta">
					<?php foreach( $post_metas as $index => $post_meta ) : ?>
						<?php if ($index > 0) :?><span class="separator">|</span><?php endif; ?>
						<span><?php echo esc_html( $post_meta['label'] ) ?>:</span>
						<span><?php echo esc_html( $post_meta['value'] ); ?></span>
					<?php endforeach; ?>
				</p>
			</div>
		</div>
	</div>
<?php endif;
