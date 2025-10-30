<?php
/**
 * Block: Culinary Intro
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

$data = wp_parse_args($args, [
	'class' => '',
	'title' => '',
	'image_left_filename' => '',
	'image_right_filename' => ''
]);

$_class = 'position-relative py-2 culinary-intro';
$_class .= !empty( $data['class'] ) ? esc_attr(' ' . $data['class']) : '';

if ( !empty( $data['title'] ) || !empty( $data['image_left_filename'] ) || !empty( $data['image_right_filename'] ) ) : ?>

	<div class="<?php echo esc_attr($_class); ?>">
		<div class="container culinary-content__container">
			<div class="position-relative d-flex align-items-center justify-content-center culinary-intro__content">
				<?php
				if ( !empty( $data['image_line_filename'] ) ) :
                    get_template_part('templates/core-blocks/responsive-static-image', null, [
                        'class' => 'd-lg-flex culinary-intro__border-divider',
                        'static_mobile_filename' => $data['image_line_filename'],
                        'alt' => 'Decorative divider line'
                    ]);
                endif;
				?>

				<?php

				if ( !empty( $data['image_left_filename'] ) ) :

					get_template_part('templates/core-blocks/responsive-static-image', null, [
						'class' => 'd-none d-lg-flex image image--contain culinary-intro__image-left',
						'static_mobile_filename' => $data['image_left_filename'],
						'alt' => !empty( $data['title'] ) ? esc_attr($data['title']) . ' decorative image left' : 'decorative image left'
					]);
				endif;
				?>

				<?php
				if ( !empty( $data['title'] ) ) : ?>
					<div class="position-relative z-1 d-flex align-items-center flex-column culinary-intro__header">
						<h2 class="h2 px-2 fw-bold text-primary position-relative z-1 culinary-intro__title">
							<?php echo esc_html( $data['title'] ); ?>
						</h2>
						<hr class="culinary-intro__divider">
					</div>
				<?php endif; ?>

				<?php
				if ( !empty( $data['image_right_filename'] ) ) :
					get_template_part('templates/core-blocks/responsive-static-image', null, [
						'class' => 'd-none d-lg-flex image image--contain culinary-intro__image-right',
						'static_mobile_filename' => $data['image_right_filename'],
						'alt' => !empty( $data['title'] ) ? esc_attr($data['title']) . ' decorative image right' : 'decorative image right'
					]);
				endif;
				?>

			</div>
		</div>
	</div>

<?php endif;
