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

<div class="d-flex document-item">
	<span class="document-item__icon pe-none"></span>
	<h3 class="document-item__title"><?php echo esc_html( $post_title ); ?></h3>
	<span class="document-item__meta"><?php echo esc_html( $post_date ); ?></span>
	<div class="document-item__download-box">
		<span class="document-item__icon pe-none"></span>
		<a class="document-item__download-link" href="<?php echo esc_url_raw( $document_url ); ?>" target="_blank" rel="nofollow"><?php esc_html_e('Download', 'meatdeli'); ?></a>
	</div>
</div>
