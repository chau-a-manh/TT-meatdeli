<?php

/**
 * Theme Init Class
 *
 * @package meatdeli
 * @author codetot
 * @since 0.0.1
 */

namespace Meatdeli;

include_once get_theme_file_path('inc/helpers/env.php');
include_once get_theme_file_path('inc/helpers/cdn.php');
include_once get_theme_file_path('inc/helpers/queries.php');
include_once get_theme_file_path('inc/helpers/formatting.php');
include_once get_theme_file_path('inc/helpers/template-tags.php');
include_once get_theme_file_path('inc/helpers/debug.php');
include_once get_theme_file_path('inc/helpers/navigation.php');
include_once get_theme_file_path('inc/helpers/stores.php');
include_once get_theme_file_path('inc/helpers/document.php');
include_once get_theme_file_path('inc/helpers/posts.php');
include_once get_theme_file_path('inc/helpers/rewrite-rule.php');
include_once get_theme_file_path('inc/helpers/culinary.php');

class Theme_Init
{
  var $theme_version;
  var $theme_env;

  public function __construct()
  {
    $this->theme_version = WP_DEBUG ? time() : wp_get_theme()->Get('Version');
    $this->theme_env = !meatdeli_is_localhost() ? '.min' : '';

    add_action('wp_head', [$this, 'preconnect_google_fonts'], 1);

    add_action('wp_enqueue_scripts', [$this, 'critical_frontend_assets'], 1);
    add_action('wp_enqueue_scripts', [$this, 'register_frontend_assets'], 60);

    $this->register_layout_hooks();

    add_action('after_setup_theme', [$this, 'theme_supports']);

    // Remove ?ver from all assets
    add_filter('style_loader_src', [$this, 'remove_ver_from_assets'], 9999);
    add_filter('script_loader_src', [$this, 'remove_ver_from_assets'], 9999);

    // Disable gravity forms css
    add_filter('gform_disable_css', '__return_true');

    // Disable xmlrpc
    add_filter('xmlrpc_enabled', '__return_false');

    // Disable generate wp version
    add_filter('the_generator', '__return_empty_string');

    // Disable emoji
    add_action('init', [$this, 'disable_emojis']);

    //add_filter('wp_nav_menu_args', [$this, 'filter_nav_menu_args']);
    //add_filter('wp_nav_menu_objects', [$this, 'log_nav_menu_objects'], 10, 2);
    //add_filter('wp_nav_menu_items', [$this, 'insert_logo_into_menu'], 10, 2);

    // add_filter('manage_posts_columns', [$this, 'register_admin_column_acf_field'], 10, 1);
    // add_action('manage_posts_custom_column', [$this, 'display_admin_column_acf_field'], 10, 2);
  }

  function preconnect_google_fonts()
  {
    ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap"
      rel="stylesheet">
    <?php
  }

  /**
   * Register critical frontend assets
   */
  function critical_frontend_assets()
  {
    $variables_css_context = file_get_contents(get_theme_file_path('variables.css'));

    if (!empty($variables_css_context)) {
      wp_register_style('meatdeli-variables', false);
      wp_enqueue_style('meatdeli-variables', false);
      wp_add_inline_style('meatdeli-variables', meatdeli_format_css_variables($variables_css_context));
    }
  }

  function register_frontend_assets()
  {
    if (!meatdeli_is_localhost()) {
      wp_enqueue_style('meatdeli-bootstrap', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css', [], $this->theme_version);
      wp_enqueue_style('meatdeli-frontend', get_stylesheet_directory_uri() . '/assets/css/frontend.min.css', [], $this->theme_version);
    }

    wp_enqueue_script('meatdeli-bootstrap', get_stylesheet_directory_uri() . '/assets/js/bootstrap' . $this->theme_env . '.js', [], $this->theme_version);
    wp_enqueue_script('meatdeli-frontend', get_stylesheet_directory_uri() . '/assets/js/frontend' . $this->theme_env . '.js', [], $this->theme_version);
    wp_localize_script('meatdeli-frontend', 'theme_params', [
      'ajax_url' => admin_url('admin-ajax.php'),
      'ajax_nonce' => wp_create_nonce('meatdeli-theme-nonce'),
    ]);
  }

  function register_layout_hooks()
  {
    require_once get_theme_file_path('inc/layouts/singular.php');
  }

  function theme_supports()
  {
    load_theme_textdomain('meatdeli', get_theme_file_path('languages'));

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    //add_theme_support('custom-logo');

    add_theme_support('html5', [
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
    ]);

    add_theme_support('automatic-feed-links');

    register_nav_menus([
      'primary-menu' => __('Primary Menu', 'meatdeli'),
      'secondary-menu' => __('Secondary Menu', 'meatdeli'),
      'mobile-menu' => __('Mobile Menu', 'meatdeli'),
      'primary-menu-footer' => __('Primary Menu Footer', 'meatdeli'),
      'secondary-menu-footer' => __('Secondary Menu Footer', 'meatdeli'),
    ]);

    add_filter('use_block_editor_for_post', '__return_false');
  }

  function remove_ver_from_assets($src)
  {
    if (WP_DEBUG)
      return $src;

    if (strpos($src, 'ver=') !== false) {
      $src = remove_query_arg('ver', $src);
    }

    return $src;
  }

  function disable_emojis()
  {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    add_filter('emoji_svg_url', '__return_false');
  }
}

new Theme_Init();
