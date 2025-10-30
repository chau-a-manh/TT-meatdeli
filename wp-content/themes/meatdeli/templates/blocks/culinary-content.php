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

<div class="<?php echo esc_attr($_class); ?>">
	<div class="p-2 p-sm-3 p-lg-4 bg-white border-bottom border-danger border-5 mx-auto culinary-content__wrapper">
		<div class="text-center culinary-content__header">
			<div class="culinary-content__term">
				<?php
				$meat_terms = get_the_terms($data['post_id'], 'meat');
				$meat_term_name = !empty($meat_terms) && !is_wp_error($meat_terms) ? $meat_terms[0]->name : null;
				if (!empty($meat_term_name)) :
				?>
					<span class="h text-danger culinary-content__term-name"><?php echo esc_html($meat_term_name); ?></span>
				<?php endif; ?>
			</div>
		</div>
		<h1 class="m-0 h2 fw-bold text-center culinary-content__title"><?php echo esc_html(get_the_title($data['post_id'])); ?></h1>

		<?php
		$info = get_field('info', $data['post_id']);

		$info_items = [
			[
				'label' => __('Storage Temperature', 'meatdeli'),
				'value' => $info['storage_temperature'] ?? '',
				'unit' => __('°C', 'meatdeli'),
			],
			[
				'label' => __('Preparation Time', 'meatdeli'),
				'value' => $info['preparation_time'] ?? '',
				'unit' => __('minutes', 'meatdeli'),
			],
			[
				'label' => __('Cooking Time', 'meatdeli'),
				'value' => $info['cooking_time'] ?? '',
				'unit' => __('minutes', 'meatdeli'),
			],
			[
				'label' => __('Servings', 'meatdeli'),
				'value' => $info['servings'] ?? '',
				'unit' => __('people', 'meatdeli'),
			]
		];

		$has_info = (bool) array_filter(array_column($info_items, 'value'));

		if ($has_info):
		?>
			<div class="container my-4">
				<div class="row text-center border-top border-bottom py-1">
					<?php foreach ($info_items as $index => $item): ?>
						<?php if (!empty($item['value'])): ?>
							<div class="col-6 col-sm-3 d-flex flex-column align-items-center py-2 <?php echo $index > 0 ? 'border-start border-light' : ''; ?>">
								<small class="text-uppercase text-muted"><?php echo esc_html($item['label']); ?></small>
								<div class=""><span class="fs-5 fw-bold text-danger"><?php echo esc_html($item['value']); ?></span> <span><?php echo esc_html($item['unit']); ?></span> </div>

							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="culinary-content__video">
			<?php
			$video_url = get_field('video_url', $data['post_id']);
			if (!empty($video_url)) {
				$pattern = '/(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/';

				if (preg_match($pattern, $video_url, $matches)) {
					$video_id = $matches[1];
			?>
					<div class="ratio ratio-16x9 mb-4">
						<iframe
							src="https://www.youtube.com/embed/<?php echo esc_attr($video_id); ?>"
							title="YouTube video player"
							frameborder="0"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen>
						</iframe>
					</div>
			<?php
				}
			}
			?>
			<div class="culinary-content__post-meta"></div>
		</div>
		<?php if (!empty($rows)) : ?>
			<div class="culinary-content__main">
				<?php
				$index = 0;
				foreach ($rows as $acf_key => $title) :
					$value = get_field($acf_key, $data['post_id']);

					$_row_class = 'py-2 culinary-content__row';
					$_row_class .= $index > 0 ? ' border-top ' : '';
				?>
					<div class="<?php echo esc_attr($_row_class); ?>">
						<div class="row">
							<div class="col-12 mb-2 col-sm-6 col-lg-4 mb-sm-0">
								<h3 class="h5 fw-bold culinary-content__row-title"><?php echo esc_html($title); ?></h3>
							</div>
							<div class="col-12 col-sm-6 col-lg-8">
								<div class="culinary-content__row-description"><?php echo wp_kses_post($value); ?></div>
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