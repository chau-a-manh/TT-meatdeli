<?php

/**
 * Single Culinary Template
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */
get_header();
$current_post_id = get_the_ID();

?>
<div class="layout layout--single-culinary">
	<?php
	$parent_page = get_page_by_path('goc-am-thuc');
	$parent_title = !empty($parent_page) ? $parent_page->post_title : get_the_title();

	get_template_part('templates/blocks/hero-image', null, [
		'class' => 'mb-2 mb-lg-4',
		'title' => $parent_title,
		'static_mobile_filename' => 'bg-culinary.png',
		'static_pc_filename' => 'bg-culinary.png',
		'overlay_opacity' => 0.3,
	]);
	?>
	<div class="layout__main">
		<div class="container">
			<?php
			get_template_part('templates/core-blocks/image', null, [
				'class' => 'w-100 ratio ratio-16x9 image--cover layout__image',
				'image_size' => 'full',
				'image_id' => get_post_thumbnail_id()
			]);

			get_template_part('templates/blocks/culinary-content', null, [
				'post_id' => $current_post_id
			]);
			?>
		</div>
	</div>
	<?php

	$related_post_args = [
		'post_type' => 'culinary',
		'post_status' => 'publish',
		'posts_per_page' => 3,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'fields' => 'ids',
		'post__not_in' => [$current_post_id]
	];

	$related_post_query = new WP_Query($related_post_args);

	if ($related_post_query->have_posts()) :
		get_template_part('templates/blocks/culinary-grid', null, [
			'class' => 'mt-2 mt-lg-4 pt-lg-4',
			'column_class' => 'col-12 col-md-4 mb-2 mb-md-0',
			'title' => __('Related delicious foods', 'meatdeli'),
			'post_ids' => $related_post_query->posts
		]);

		$landing_pages_args = array(
			'post_type' => 'page',
			'post_status' => 'publish',
			'fields' => 'ids',
			'meta_key'  => '_wp_page_template',
			'meta_value' => 'templates/page-culinary.php'
		);

		$landing_pages_query = new WP_Query($landing_pages_args);
		$landing_page_id = $landing_pages_query->have_posts() ? $landing_pages_query->posts[0] : null;
		$landing_page_url = !empty($landing_page_id) ? get_permalink($landing_page) : null;

		if (!empty($landing_page_url)) : ?>
			<div class="my-2 mb-lg-4 text-center">
				<div class="container">
					<?php get_template_part('templates/core-blocks/button', null, [
						'class' => 'rounded-2 px',
						'button_text' => __('View all', 'meatdeli'),
						'button_url' => $landing_page_url,
						'type' => 'primary'
					]); ?>
				</div>
			</div>
	<?php
		endif;
	endif;

	?>
</div>
<?php

get_footer();
