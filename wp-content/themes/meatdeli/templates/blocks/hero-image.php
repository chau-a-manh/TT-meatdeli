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

		<span class="position-absolute top-0 start-0 bottom-0 end-0 bg-black opacity-50 hero-image__overlay"></span>

		<div class="d-flex justify-content-center align-items-center text-white position-absolute top-0 start-0 bottom-0 end-0 hero-image__content text-center px-3">
			<?php if (!empty($data['title'])) : ?>
				<h1 class="fs-35 fw-bold text-uppercase mb-0 hero-image__title">
					<?php echo esc_html($data['title']); ?>
				</h1>
			<?php endif; ?>
		</div>

		<div class="position-absolute bottom-0 start-0 w-100 hero-image__bottom-image-wrapper">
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
