<?php

$data = wp_parse_args($args, [
    'class' => '',
]);

$class = 'site-header';
$class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';

$custom_logo_id = get_theme_mod('custom_logo');
$primary_navigation = get_theme_menu('primary-menu');
$secondary_navigation = get_theme_menu('secondary-menu');
?>

<header id="site-header" class="<?php echo esc_attr($class); ?>" role="banner" data-block="site-header">
    <div class="site-header__inner">
        <div class="bg-red text-white site-header__top">
            <div class="container">

            </div>
        </div>
        <div class="site-header__main">
            <div class="container d-flex align-items-center justify-content-center gap-2">
                <div class="site-header__left">
                    <?php if (!empty($primary_navigation)) : ?>
                        <div class="site-header__navigation">
                            <?php echo $primary_navigation; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="site-header__center">
                    <?php
                    if (!empty($custom_logo_id)) : ?>
                        <div class="site-header__logo">
                            <?php
                            $image =  wp_get_attachment_image(
                                $custom_logo_id,
                                'full',
                                null,
                                array(
                                    'class'   => 'site-header__logo-img',
                                    'loading' => false,
                                )
                            );

                            printf(
                                '<a href="%1$s" title="%2$s">%3$s</a>',
                                get_bloginfo('url'),
                                get_bloginfo('description'),
                                $image
                            );

                            ?>
                        </div>
                    <?php
                    elseif (!empty($site_title)) :
                        printf(
                            '<div class="site-header__logo"><a href="%1$s" class="site-name" title="%2$s">%3$s</a></div>',
                            get_bloginfo('url'),
                            get_bloginfo('description'),
                            $site_title
                        );
                    endif;
                    ?>
                </div>
                <div class="site-header__right">
                    <?php if (!empty($secondary_navigation)) : ?>
                        <div class="site-header__navigation">
                            <?php echo $secondary_navigation; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</header>