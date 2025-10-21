<?php
/**
 * Block: Culinary Content
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'post_id' => ''
]);

$_class = 'position-relative culinary-content';

$rows = [
	'ingredients' => __('Ingredients', 'meatdeli'),
	'preparation_steps' => __('Preparation Steps', 'meatdeli'),
	'cooking_steps' => __('Cooking Steps', 'meatdeli'),
	'serving_suggestions' => __('Serving Suggestions', 'meatdeli')
];

?>

<div class="<?php echo esc_attr( $_class ); ?>">
	<div class="bg-white culinary-content__wrapper">
		<div class="text-center culinary-content__header">
			<div class="culinary-content__term"></div>
			<h1 class="m-0 h1 fw-bold culinary-content__title"><?php echo esc_html( get_the_title( $data['post_id'] ) ); ?></h1>
			<div class="culinary-content__post-meta"></div>
		</div>
		<?php if ( !empty( $rows ) ) : ?>
			<div class="culinary-content__main">
				<?php foreach( $rows as $acf_key => $title ) :
					$value = get_field( $acf_key, $data['post_id'] );
					?>
					<div class="culinary-content__row">
						<div class="row">
							<div class="col-12 mb-2 col-lg-6 mb-lg-0">
								<h3 class="culinary-content__row-title"><?php echo esc_html( $title ); ?></h3>
							</div>
							<div class="col-12 col-lg-6">
								<div class="culinary-content__row-description"><?php echo wp_kses_post( $value ); ?></div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

