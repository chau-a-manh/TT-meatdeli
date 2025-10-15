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
<button class="<?php echo esc_attr($_class); ?> d-flex align-items-center border-1 border bg-white text-red bottom-0 end-0 me-2 mb-2 justify-content-center bg-white position-fixed z-3" data-block="back-to-top">
	<div class="back-to-top__icon"><?php echo meatdeli_get_svg_icon('arrow-up');?></div>
</button>