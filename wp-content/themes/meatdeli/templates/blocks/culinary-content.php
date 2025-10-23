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

$_class = 'position-relative z-1 px-2 px-sm-3 px-lg-4 culinary-content';

$rows = [
	'ingredients' => __('Ingredients', 'meatdeli'),
	'preparation_steps' => __('Preparation Steps', 'meatdeli'),
	'cooking_steps' => __('Cooking Steps', 'meatdeli'),
	'serving_suggestions' => __('Serving Suggestions', 'meatdeli')
];

?>

<div class="<?php echo esc_attr( $_class ); ?>">
	<div class="p-2 p-sm-3 p-lg-4 bg-white border-bottom border-danger border-5 mx-auto culinary-content__wrapper">
		<div class="text-center culinary-content__header">
			<div class="culinary-content__term"></div>
			<h1 class="m-0 h2 fw-bold culinary-content__title"><?php echo esc_html( get_the_title( $data['post_id'] ) ); ?></h1>
			<div class="culinary-content__post-meta"></div>
		</div>
		<?php if ( !empty( $rows ) ) : ?>
			<div class="culinary-content__main">
				<?php
				$index = 0;
				foreach( $rows as $acf_key => $title ) :
					$value = get_field( $acf_key, $data['post_id'] );

					$_row_class = 'py-2 culinary-content__row';
					$_row_class .= $index > 0 ? ' border-top ' : '';
					?>
					<div class="<?php echo esc_attr( $_row_class ); ?>">
						<div class="row">
							<div class="col-12 mb-2 col-sm-6 col-lg-4 mb-sm-0">
								<h3 class="h5 fw-bold culinary-content__row-title"><?php echo esc_html( $title ); ?></h3>
							</div>
							<div class="col-12 col-sm-6 col-lg-8">
								<div class="culinary-content__row-description"><?php echo wp_kses_post( $value ); ?></div>
							</div>
						</div>
					</div>
				<?php
				$index++;
				endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

