<?php
/**
 * Block: Intro Image
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'class' => '',
	'title' => '',
	'static_mobile_filename' => ''
]);

if ( !empty( $data['title'] ) ) : ?>
	<div class="<?php echo esc_html($class); ?>">
		<?php
		if ( !empty( $data['static_mobile_filename'] ) ) :
			get_template_part('templates/core-blocks/responsive-static-image', null, [
				'class' => 'pe-none w-100 h-auto',
				'static_mobile_filename' => $data['static_mobile_filename']
			]);
		endif;
		?>
		<div class="text-center intro-image__content">
			<h2 class="intro-image__title">
				<?php echo esc_html( $data['title'] ); ?>
			</h2>
		</div>
	</div>
<?php endif;
