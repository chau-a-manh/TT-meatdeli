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
	'static_mobile_filename' => 'bg-culinary.png',
	'static_pc_filename' => 'bg-culinary.png',
	'overlay_opacity' => 0.3,
]);

get_template_part('templates/blocks/culinary-intro', null, [
	'class' => 'mb-2 mb-lg-4',
	'title' => 'MEATDeli',
	// 'static_mobile_filename' => 'bg-culinary.png'
	'image_left_filename' => 'imgleft.png',
    'image_right_filename' => 'imgright.png',
	'image_line_filename' => 'line.png'
]);

$post_args = [
	'post_type' => 'culinary',
	'post_status' => 'publish',
	'posts_per_page' => 10,
	'fields' => 'ids'
];

$post_query = new WP_Query($post_args);

if ($post_query->have_posts() ) :

	?>
	<div class="mb-2 mb-lg-2 text-center section-title">
		<h2 class="m-0 h2 fw-bold section-title__title"><?php esc_html_e('Latest delicious dishes', 'meatdeli'); ?></h2>
	</div>
	<?php

	get_template_part('templates/blocks/culinary-big-card', null, [
		'post_id' => $post_query->posts[0]
	]);

	get_template_part('templates/blocks/filter-section', null, [
		'taxonomies' => ['dish', 'meat'],
		'post_type' => 'culinary'
	]);

	if (count( $post_query->posts ) > 1) {
		get_template_part('templates/blocks/culinary-grid', null, [
			'post_ids' => array_slice($post_query->posts, 1)
		]);
	}

endif;

get_footer();
