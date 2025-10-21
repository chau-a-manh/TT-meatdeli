<?php
/**
 * Block: Culinary Content
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

?>
<style>
.culinary-content__header.ct-top {
  padding-bottom: 50px;
  border-bottom: 1px solid #bfbfbf;
  margin-bottom: 50px;
  font-family: var(--bs-font-sans-serif, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif);
}

.culinary-content__header .cat {
  color: #D0021B;
  font-size: 16px;
  font-weight: 700;
  text-transform: uppercase;
  margin-bottom: 10px;
}

.culinary-content__header .title-main {
  margin-bottom: 25px;
  font-weight: 700;
  font-size: 42px;
}

.culinary-content__header .list-info {
  display: flex;
  justify-content: center;
  gap: 15px;
  flex-wrap: wrap;
}

.culinary-content__header .item {
  position: relative;
  padding: 0 20px;
  min-width: 120px;
}

.culinary-content__header .item + .item::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 1px;
  height: 40px;
  background-color: #bfbfbf;
}

.culinary-content__header .item p {
  margin-bottom: 5px;
  font-size: 13px;
  text-transform: uppercase;
  color: #333;
  font-weight: 600;
}

.culinary-content__header .item h5 {
  margin: 0;
  font-size: 26px;
  font-weight: 400;
  color: #111111;
  text-transform: uppercase;
}

.culinary-content__header .item h5 span {
  color: #D0021B;
  font-weight: 700;
}

.culinary-content__header .item h5 sup {
  font-weight: 400;
  color: #111111;
  text-transform: uppercase;
  font-size: 0.75em;
}
</style>
<?php


$data = wp_parse_args($args, [
    'post_id' => ''
]);


$meat_terms = get_the_terms($data['post_id'], 'meat');
$meat_term_name = !empty( $meat_terms ) && !is_wp_error( $meat_terms ) ? $meat_terms[0]->name : null;
$info_group = get_field('info', $data['post_id']);

$post_metas = [];

if ( !empty( $info_group ) ) {
    if ( !empty( $info_group['storage_temperature'] ) ) {
        $post_metas[] = [
            'label' => __('Storage Temperature', 'meatdeli'),
            'value' => $info_group['storage_temperature'],
            'unit'  => $info_group['storage_temperature_unit'],
            'type'  => 'temp'
        ];
    }

    if ( !empty( $info_group['preparation_time'] ) ) {
        $post_metas[] = [
            'label' => __('Preparation Time', 'meatdeli'),
            'value' => $info_group['preparation_time'],
            'unit'  => $info_group['preparation_time_unit'],
            'type'  => 'normal'
        ];
    }

    if ( !empty( $info_group['cooking_time'] ) ) {
        $post_metas[] = [
            'label' => __('Cooking Time', 'meatdeli'),
            'value' => $info_group['cooking_time'],
            'unit'  => $info_group['cooking_time_unit'],
            'type'  => 'normal'
        ];
    }

    if ( !empty( $info_group['servings'] ) ) {
        $post_metas[] = [
            'label' => __('Servings', 'meatdeli'),
            'value' => $info_group['servings'],
            'unit'  => $info_group['servings_unit'],
            'type'  => 'normal'
        ];
    }
}

$_class = 'position-relative culinary-content';

$rows = [
    'ingredients' => __('Ingredients', 'meatdeli'),
    'preparation_steps' => __('Preparation Steps', 'meatdeli'),
    'cooking_steps' => __('Cooking Steps', 'meatdeli'),
    'serving_suggestions' => __('Serving Suggestions', 'meatdeli')
];

?>

<div class="<?php echo esc_attr( $_class ); ?>">
    <div class="bg-white culinary-content__wrapper">

        <div class="text-center culinary-content__header ct-top">
            <div class="culinary-content__term">
                <?php if ( !empty( $meat_term_name ) ) : ?>
                    <h3 class="cat"><?php echo esc_html( $meat_term_name ); ?></h3>
                <?php endif; ?>
            </div>
            <h1 class="title-main culinary-content__title"><?php echo esc_html( get_the_title( $data['post_id'] ) ); ?></h1>
            <div class="culinary-content__post-meta list-info">

                <?php if ( !empty( $post_metas ) ) : ?>
                    <?php foreach ( $post_metas as $item ) : ?>
                        <div class="item">
                            <p><?php echo esc_html( $item['label'] ); ?></p>
                            <h5>
                                <span><?php echo esc_html( $item['value'] ); ?></span>

                                <?php if ( !empty( $item['unit'] ) ) : ?>
                                    <?php if ( $item['type'] === 'temp' ) : ?>
                                        <sup><?php echo esc_html( $item['unit'] ); ?></sup>
                                    <?php else : ?>
                                        <?php echo ' ' . esc_html( $item['unit'] ); ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </h5>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
        <?php if ( !empty( $rows ) ) : ?>
            <div class="culinary-content__main">
                <?php foreach( $rows as $acf_key => $title ) :
                    $value = get_field( $acf_key, $data['post_id'] );

                    if ( !empty( $value ) ) :
                    ?>
                    <div class="culinary-content__row">
                        <div class="row">
                            <div class="col-12 mb-2 col-lg-6 mb-lg-0">
                                <h3 class="culinary-content__row-title"><?php echo esc_html( $title ); ?></h3>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="culinary-content__row-description"><?php echo wp_kses_post( $value ); ?></div>
                            </div>
                        </div>
                    </div>
                    <?php
                    endif;
                endforeach;
                ?>
            </div>
        <?php endif; ?>
    </div>
</div>
