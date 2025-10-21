<?php

/**
 * Template Name: News
 * Template Post Type: page
 *
 * @package meatdeli
 * @author codetot
 * @since 1.9.0
 */

get_header();

$blog_page_id = get_option('page_for_posts');

get_template_part('templates/blocks/hero-banner', null, [
	'class' => 'position-relative',
	'title' => get_the_title($blog_page_id),
	'title_tag' => 'h1',
]);

get_template_part('templates/blocks/popular-posts', null, [
	'class' => 'mb-3'
]);

get_footer();
