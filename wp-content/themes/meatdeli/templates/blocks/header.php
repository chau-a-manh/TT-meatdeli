	<?php 
 if ( class_exists( 'WooCommerce' ) && ( 
        is_shop() || 
        is_product() || 
        is_product_category() || 
        is_product_tag() 
    ) ) {
    get_template_part( 'templates/blocks/shop-header' );
} else {
      get_template_part( 'templates/blocks/site-header' );
}
 ?>