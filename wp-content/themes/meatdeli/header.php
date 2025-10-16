<?php
/**
 * Header Template
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php get_template_part( 'templates/blocks/block-loading','' ); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'meatdeli' ); ?></a>
	<?php get_template_part( 'templates/blocks/site-header','' ); ?>
	<div id="content" class="site-content">
			<main id="main" class="site-main" role="main">
