<?php

/**
 * Template Name: Culinary
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

get_template_part('templates/blocks/hero-image', null, [
	'class' => 'mb-2 mb-lg-4',
	'title' => get_the_title(),
	'static_mobile_filename' => 'banner-culinary.png'
]);

get_template_part('templates/blocks/intro-image', null, [
	'class' => 'mb-2 mb-lg-4',
	'title' => get_the_title(),
	'static_mobile_filename' => 'bg-culinary.png'
]);

get_footer();
