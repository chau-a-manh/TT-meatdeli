<?php

/**
 * Block: Footer
 *
 */
$copyright_text = get_field('footer_copyright', 'option');
$hotline = get_field('hotline', 'option');
$footer_logo = get_field('footer_logo', 'option');
$primary_navigation = get_theme_menu('primary-menu-footer');
$secondary_navigation = get_theme_menu('secondary-menu-footer');
$socials = meatdeli_get_socials();
?>


<footer id="site-footer" class="text-white bg-red position-relative overflow-hidden site-footer">
  <img class="image__img pe-none position-absolute w-100 height-100 site-footer_background" src="<?php echo get_theme_file_uri('static-assets/images/bg-ft.jpg'); ?>" alt="" width="1920"
      height="600" loading="lazy">
  <div class="pb-0 pb-md-3 py-3 position-relative site-footer__main">
    <div class="container">
      <div class="row">
        <?php if (!empty($footer_logo)): ?>
          <div class="col-12 col-md-2 mb-2 mb-md-0">
            <div class="site-footer__logo-wrapper">
              <?php
              $image = wp_get_attachment_image(
                $footer_logo,
                '',
                null,
                array(
                  'class' => 'w-100 h-auto site-footer__logo-img',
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
          </div>

        <?php endif; ?>
        <?php if (!empty($primary_navigation) || !empty($secondary_navigation)): ?>
          <div class="col-12 col-md-5 col-lg-6 mb-2 mb-md-0">
            <div class="d-flex gap-1 justify-content-between  justify-content-md-around">
            <?php if (!empty($primary_navigation)): ?>
              <div class="site-footer__nav">
                <ul class="m-0 list-unstyled site-footer__navigation site-footer__navigation--primary">
                  <?php echo $primary_navigation; ?>
                </ul>
              </div>
            <?php endif; ?>
            <?php if (!empty($secondary_navigation)): ?>
              <div class="site-footer__nav">
                <ul class="m-0 list-unstyled site-footer__navigation site-footer__navigation--primary">
                  <?php echo $secondary_navigation; ?>
                </ul>
              </div>
            <?php endif; ?>
            </div>
          </div>
        <?php endif; ?>
        <?php if (!empty($hotline) || !empty($socials)): ?>
          <div class="col-12 col-md-5 col-lg-4">
            <div class="d-md-flex gap-1 justify-content-between">
              <?php if (!empty($hotline)):
                $hotline = preg_replace('/[^0-9+\s()]/', '', $hotline);
                $hotline_url = 'tel:' . preg_replace('/[^0-9+]/', '', $hotline);
                ?>
                <div class="d-flex align-items-center d-md-block py-1 py-md-0 justify-content-between site-footer__hotline">
                  <p class="fs-14 mb-0 mb-md-1 fw-bold text-uppercase site-footer__label site-footer__hotline-label">
                    <?php echo __('Customer care', 'meatdeli'); ?>
                  </p>
                  <p class="lh-1 mb-0 fw-bold fs-28"> <a href="<?php echo esc_url($hotline_url); ?>"
                      class="text-decoration-none text-white"><?php echo esc_html($hotline); ?>
                    </a></p>
                </div>
              <?php endif; ?>
              <?php if (!empty($socials)): ?>
                <div class="d-flex align-items-center d-md-block py-1 py-md-0 justify-content-between site-footer__socials">
                  <p class="fs-14 mb-0 mb-md-1 fw-bold text-uppercase site-footer__label site-footer__socials-label">
                    <?php echo __('Follow us', 'meatdeli'); ?>
                  </p>
                  <?php get_template_part('templates/blocks/socials', '', [
                    'class' => 'site-footer__social-items',
                    'socials' => $socials,
                  ]); ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        <?php endif;
        ?>
      </div>
    </div>
  </div>
  <?php if (!empty($copyright_text)): ?>
    <div class="bg-black py-1 position-relative site-footer__bottom">
      <div class="container">
        <div class="d-flex gap-2">
          <div class="fs-13 site-footer_copyright">
            <?php echo esc_html($copyright_text); ?>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
</footer>