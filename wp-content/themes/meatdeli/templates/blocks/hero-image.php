<?php

/**
 * Block: Hero Image
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'class' => '',
	'title' => '',
	'subtitle' => '',
	'static_pc_filename' => '',
	'static_mobile_filename' => '',
	'bottom_pc_filename' => 'topbg.png',
	'bottom_mobile_filename' => 'topbg.png',
	'overlay_opacity' => 0.4,
]);

$_class = 'position-relative overflow-hidden hero-image';
$_class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';

if (!empty($data['static_pc_filename']) || !empty($data['static_mobile_filename'])) :
?>
	<div class="<?php echo esc_attr($_class); ?>">

		<?php
		get_template_part('templates/core-blocks/responsive-static-image', null, [
			'class' => 'w-100 h-auto hero-image__background',
			'static_pc_filename' => $data['static_pc_filename'],
			'static_mobile_filename' => $data['static_mobile_filename'],
		]);
		?>

		<span class="position-absolute top-0 start-0 bottom-0 end-0 bg-black"
			style="opacity: <?php echo esc_attr($data['overlay_opacity']); ?>;"></span>

		<div class="d-flex justify-content-center align-items-center text-white position-absolute top-0 start-0 bottom-0 end-0 hero-banner__content text-center px-3">
			<div>
				<?php if (!empty($data['title'])) : ?>
					<h1 class="fs-35 fw-bold text-uppercase mb-0">
						<?php echo esc_html($data['title']); ?>
					</h1>
				<?php endif; ?>

				<?php if (!empty($data['subtitle'])) : ?>
					<p class="mt-2 fs-20 mb-0">
						<?php echo esc_html($data['subtitle']); ?>
					</p>
				<?php endif; ?>
			</div>
		</div>

		<div class="position-absolute bottom-0 start-0 w-100">
			<?php
			get_template_part('templates/core-blocks/responsive-static-image', null, [
				'class' => 'w-100 h-auto',
				'static_pc_filename' => $data['bottom_pc_filename'],
				'static_mobile_filename' => $data['bottom_mobile_filename'],
			]);
			?>
		</div>

	</div>
<?php endif; ?>
