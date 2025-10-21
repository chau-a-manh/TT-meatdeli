<?php
/**
 * Block: Filter Section
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

$data = wp_parse_args($args, [
	'taxonomies' => [],
	'post_type' => ''
]);

$_class = 'filter-section';
$_class .= !empty( $data['class'] ) ? esc_attr( ' ' . $data['class']) : '';

$filters = [];
foreach( $data['taxonomies'] as $taxonomy ) {
	$taxonomy_object = get_taxonomy($taxonomy);
	$taxonomy_name = $taxonomy_object->label;
	$taxonomy_slug = $taxonomy_object->name;

	$placeholder = '';

	switch ($taxonomy) {
		case 'meat':
			$placeholder = __('Select meat', 'meatdeli');
			break;

		case 'dish':
			$placeholder = __('Select dish', 'meatdeli');
			break;
	}

	$terms = get_terms([
		'taxonomy' => $taxonomy,
		'hide_empty' => true
	]);

	if ( !empty( $terms ) ) {
		$options = [];
		foreach($terms as $term) {
			$options[] = [
				'name' => $term->name,
				'slug' => $term->slug
			];
		}

		$filters[] = [
			'name' => $taxonomy_name,
			'slug'  => $taxonomy_slug,
			'placeholder' => $placeholder,
			'options' => $options
		];
	}
}

?>

<div class="<?php echo esc_html($class); ?>">
	<div class="container">
		<div class="text-center filter-section__wrapper">
			<?php foreach($filters as $filter ) : ?>
				<div class="position-relative filter-section__item">
					<?php get_template_part('templates/core-blocks/button', null, [
						'button_text' => $placeholder,
						'svg_icon_after' => '' //
					]); ?>
					<ul class="position-absolute filter-section__list">
						<?php foreach( $filter['options'] as $option ) : ?>
							<li class="filter-section__list-item" data-taxonomy="<?php echo $filter['name']; ?>" data-value="<?php echo esc_attr($option['slug']); ?>"><?php echo esc_html( $option['name'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</div>
