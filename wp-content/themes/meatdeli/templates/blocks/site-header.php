<?php

$data = wp_parse_args($args, [
  'class' => '',
  'logo' => get_field('site_logo', 'option'),
  'button' => get_field('header_button', 'option'),
  'hotline' => get_field('hotline', 'option'),
  'hotline_label' => get_field('hotline_label', 'option'),
  'header_button_image' => get_field('header_button_image', 'option'),
]);

$class = 'fixed-top site-header';
$class .= !empty($data['class']) ? esc_attr(' ' . $data['class']) : '';

$custom_logo_id = $data['logo'];
$primary_navigation = get_theme_menu('primary-menu');
$secondary_navigation = get_theme_menu('secondary-menu');
$mobile_navigation = get_theme_menu('mobile-menu');
$hotline = '';
$hotline_url = '';
if (!empty($data['hotline'])) {
  $hotline = preg_replace('/[^0-9+\s()]/', '', $data['hotline']);
  $hotline_url = 'tel:' . preg_replace('/[^0-9+]/', '', $hotline);
}
ob_start();
if (!empty($hotline)): ?>
  <div class="ms-auto site-header__top-hotline">
    <p class="mb-0">
      <?php if (!empty($data['hotline_label'])): ?>
        <span><?php echo esc_html($data['hotline_label']) . ': '; ?></span>
      <?php endif; ?>
      <a href="<?php echo esc_url($hotline_url); ?>"
        class="text-decoration-none text-white fw-bold fs-20"><?php echo esc_html($hotline); ?>
      </a>
    </p>
  </div>
<?php endif;
$header_hotline = ob_get_clean();

$button = $data['button'];
ob_start();
if (!empty($button) && !empty($button['button_text']) && !empty($button['button_url'])): ?>
  <div class="position-relative site-header__top-button">
    <?php
    get_template_part('templates/core-blocks/button', null, [
      'class' => 'rounded-pill border-white fw-bold ',
      'button_text' => $button['button_text'],
      'button_url' => $button['button_url'],
      'type' => 'light',
    ]);
    ?>
  </div>
<?php endif;
$header_button = ob_get_clean();

ob_start();

$switcher_languages = ob_get_clean();

?>

<header id="site-header" class="<?php echo esc_attr($class); ?>" data-block="site-header">
  <div class="position-relative site-header__inner">
    <?php if (!empty($switcher_languages) || !empty($header_hotline) || !empty($header_button)): ?>
      <div class="d-none d-lg-block bg-red text-white site-header__top js-site-header-top">
        <div class="site-header__top-inner">
          <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-2">
              <?php
              if (!empty($switcher_languages)) {
                echo $switcher_languages;
              }
              if (!empty($header_hotline)) {
                echo $header_hotline;
              }
              if (!empty($header_button)) {
                echo $header_button;
              } ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
    <div class="site-header__main">
      <div class="container">
        <div class="d-flex align-items-center  justify-content-between justify-content-lg-center gap-2">
          <?php if (!empty($primary_navigation)): ?>
            <div class="d-none d-lg-flex align-items-center">
              <ul
                class="d-flex flex-collumn align-items-center m-0 flex-wrap flex-lg-row gap-2 list-unstyled site-header__navigation site-header__navigation--primary">
                <?php echo $primary_navigation; ?>
              </ul>
            </div>
          <?php endif; ?>

          <?php
          if (!empty($custom_logo_id)): ?>
            <div class="site-header__logo">
              <?php
              $image = wp_get_attachment_image(
                $custom_logo_id,
                '',
                null,
                array(
                  'class' => 'site-header__logo-img',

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
          elseif (!empty($site_title)):
            printf(
              '<div class="site-header__logo"><a href="%1$s" class="site-name" title="%2$s">%3$s</a></div>',
              get_bloginfo('url'),
              get_bloginfo('description'),
              $site_title
            );
          endif;
          ?>
          <?php if (!empty($secondary_navigation)): ?>
            <div class="d-none d-lg-flex align-items-center">
              <ul
                class="d-flex flex-collumn align-items-center m-0 flex-wrap flex-lg-row gap-2 list-unstyled site-header__navigation site-header__navigation--secondary">
                <?php echo $secondary_navigation; ?>
              </ul>
            </div>
          <?php endif; ?>
          <?php if (!empty($primary_navigation) || !empty($secondary_navigation)): ?>
            <div class="d-lg-none site-header__toggle-nav-mobile">
              <div class="site-header__btn-nav js-toggle-nav-mobile">
                <span></span>
                <span></span>
                <span></span>
                <span></span>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php if (!empty($mobile_navigation) || !empty($primary_navigation) || !empty($secondary_navigation)): ?>
      <div class="position-absolute bg-white top-100 w-100 left-0 site-header__nav-mobile js-site-header-nav-mobile">
        <ul class="d-flex p-1 flex-column mb-0 gap-1 text-center list-unstyled site-header__mobile-navigation">
          <?php if (!empty($mobile_navigation)) {
            echo $mobile_navigation;
          } else {
            if (!empty($primary_navigation)) {
              echo $primary_navigation;
            }
            if (!empty($secondary_navigation)) {
              echo $secondary_navigation;
            }
          }
          ?>
        </ul>
        <?php if (!empty($hotline)): ?>
          <div class="ms-auto px-1 border-top site-header__mobile-hotline">
            <p class="mb-0 text-center">
              <span><?php echo esc_html(__('Hotline:', 'meatdeli')); ?></span>
              <a href="<?php echo esc_url($hotline_url); ?>"
                class="text-decoration-none text-red fw-bold fs-20"><?php echo esc_html($hotline); ?>
              </a>
            </p>
          </div>
        <?php endif;
        if (!empty($button) && !empty($button['button_text']) && !empty($button['button_url'])): ?>
          <div
            class="position-relative justify-content-center align-items-center d-flex px-1 bg-gray site-header__mobile-footer">
            <?php if (!empty($data['header_button_image'])) {
              echo wp_get_attachment_image(
                $data['header_button_image'],
                '',
                null,
                array(
                  'class' => 'site-header__mobile-footer-img',
                )
              );
            } ?>
            <a href="<?php echo esc_url($button['button_url']); ?>"
              class="text-decoration-none align-items-center d-flex justify-content-center text-black fw-bold site-header__mobile-btn">
              <span
                class="site-header__mobile-footer-icon rounded-circle bg-red align-items-center d-flex justify-content-center align-items-center text-white"><?php echo meatdeli_get_svg_icon('arrow-right'); ?></span>
              <span><?php echo esc_html($button['button_text']); ?></span>
            </a>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</header>