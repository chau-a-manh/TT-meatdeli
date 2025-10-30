<?php
/**
 * Block: Document Item
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'post_id' => ''
]);

$post_title = get_the_title( $data['post_id'] );
$post_date = get_the_date('d/m/Y', $data['post_id']);
$document_url = get_field('file', $data['post_id']);
?>


<div class="d-flex mb-1 bg-white rounded-2 overflow-hidden document-item__block">

	<div class="d-flex align-items-center flex-grow-1 p-1 document-item__content">
		<span class="d-flex align-items-center justify-content-center text-danger document-item__icon document-item__icon--default pe-none me-1"><?php echo meatdeli_get_svg_icon('document'); ?></span>
		<h3 class="fs-14 flex-grow-1 m-0 fw-medium document-item__title"><?php echo esc_html( $post_title ); ?></h3>
		<span class="text-dark d-flex align-self-center opacity-50 fs-12 document-item__meta"><?php echo esc_html( $post_date ); ?></span>
	</div>
	<?php if ( !empty( $document_url) ) : ?>
		<div class="d-flex align-items-center p-1 border-start border-gray document-item__download-box">
			<span class="d-flex align-items-center justify-content-center document-item__icon document-item__icon--download pe-none"><?php echo meatdeli_get_svg_icon('download'); ?></span>
			<a class="text-decoration-none fs-12 text-dark document-item__download-link" href="<?php echo esc_url_raw( $document_url ); ?>" target="_blank" download rel="nofollow"><?php esc_html_e('Download', 'meatdeli'); ?></a>
		</div>
	<?php endif; ?>
</div>
