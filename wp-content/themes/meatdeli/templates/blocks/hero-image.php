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
	'static_mobile_filename' => '',
	'static_pc_filename' => ''
]);

$_class = 'position-relative overflow-hidden hero-image';
$_class .= !empty( $data['class'] ) ? esc_attr(' ' . $data['class']) : '';

if ( !empty( $data['title'] ) ) :

?>
	<div class="<?php echo esc_html($class); ?>">
		<?php
		if ( !empty( $data['static_mobile_filename'] ) ) :
			get_template_part('templates/core-blocks/responsive-static-image', null, [
				'class' => 'pe-none w-100 h-auto',
				'static_mobile_filename' => $data['static_mobile_filename']
			]);
		endif;
		?>
		<span class="position-absolute top-0 start-0 bottom-0 end-0 bg-black opacity-50 hero-image__overlay"></span>
		<?php get_template_part('templates/core-blocks/responsive-static-image', null, [
			'class' => 'position-absolute start-0 bottom-0 end-0 pe-none w-100 h-auto hero-image__bottom-image',
			'static_mobile_filename' => 'topbg.png'
		]); ?>
		<div class="d-flex justify-content-center align-items-center text-white position-absolute top-0 start-0 bottom-0 end-0 hero-banner__content">
			<h1 class="fs-35 fw-bold text-uppercase"><?php echo esc_html( $data['title'] ); ?></h1>
		</div>
	</div>
<?php endif;
