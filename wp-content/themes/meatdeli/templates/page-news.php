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

$post_args = [
	'post_type' => 'post',
	'posts_per_page' => 6,
	'update_post_meta_cache' => false,
	'update_post_term_cache' => false,
	'fields' => 'ids'
];

$post_query = new WP_Query($post_args);

get_template_part('templates/blocks/post-grid', null, [
	'class' => 'mb-2',
	'title' => __('Other news', 'meatdeli'),
	'post_ids' => $post_query->posts,
]);

if ($post_query->have_posts() && $post_query->max_num_pages > 1):
	get_template_part('templates/blocks/pagination', null, [
		'class' => 'mb-4 pb-2',
		'post_query' => $post_query
	]);
endif;

$document_args = [
	'post_type' => 'document',
	'posts_per_page' => 3,
	'update_post_meta_cache' => false,
	'update_post_term_cache' => false,
	'fields' => 'ids'
];

$document_query = new WP_Query($document_args);

if ( $document_query->have_posts() ) :
	get_template_part('templates/blocks/document-list', null, [
		'class' => 'bg-gray py-2 py-lg-4',
		'title' => __('Legal Information', 'meatdeli'),
		'post_ids' => $document_query->posts,
	]);
endif;

get_footer();
