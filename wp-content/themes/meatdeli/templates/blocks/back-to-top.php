<?php

/**
 * Block: Baack to Top
 *
 * @package gp-vinhhao
 * @author codetot
 * @since 0.0.1
 */
$_class = 'back-to-top';
$_class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';
?>
<button class="<?php echo esc_attr($_class); ?> btn btn-primary d-flex border-white align-items-center bottom-0 end-0 me-2 mb-2 justify-content-center position-fixed z-3 back-to-top" data-block="back-to-top">
	<div class="back-to-top__icon"><?php echo meatdeli_get_svg_icon('arrow-up');?></div>
</button>