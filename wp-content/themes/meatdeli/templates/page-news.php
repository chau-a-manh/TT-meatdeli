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

$popular_posts = get_field('popular_posts');
$other_news = get_field('other_news');
$legal_information = get_field('legal_information');

get_template_part('templates/blocks/hero-image', null, [
  'class' => 'mb-2 mb-lg-4',
  'title' => get_the_title(),
  'static_mobile_filename' => 'bg-culinary.png',
  'static_pc_filename' => 'bg-culinary.png',

]);
get_template_part('templates/blocks/popular-posts', null, [
  'class' => 'mb-3',
  'title' => !empty($popular_posts['title']) ? $popular_posts['title'] : __('Legal Information', 'meatdeli'),
  'category' => !empty($popular_posts['category']) ? $popular_posts['category'] : '',
]);

get_template_part('templates/blocks/post-grid', null, [
  'class' => 'mb-2',
  'title' => !empty($other_news['title']) ? $other_news['title'] : __('Other news', 'meatdeli'),
  'category' => !empty($other_news['category']) ? $other_news['category'] : '',
  'pagination' => true
]);

get_template_part('templates/blocks/document-list', null, [
  'class' => 'bg-gray py-2 py-lg-4',
  'title' => !empty($legal_information['title']) ? $legal_information['title'] : __('Legal Information', 'meatdeli'),
]);

get_footer();
