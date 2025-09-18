<?php

if (! defined('PRIMEWEALTH_VERSION')) {
    define('PRIMEWEALTH_VERSION', wp_get_theme()->get('Version'));
}

if (! function_exists('primewealth_setup')) :
    function primewealth_setup()
    {
        load_theme_textdomain('primewealth', get_template_directory() . '/languages');

        add_theme_support('title-tag');

        add_theme_support('post-thumbnails');

        register_nav_menus(
            array(
                'header-navigation' => esc_html__('Header Navigation', 'primewealth'),
                'footer-navigation' => esc_html__('Footer Navigation', 'primewealth'),
                'policy-navigation' => esc_html__('Policy Navigation', 'primewealth'),
            )
        );

        add_theme_support(
            'html5',
            array(
                'search-form',
                'comment-form',
                'comment-list',
                'gallery',
                'caption',
                'script',
                'style',
            )
        );

        add_theme_support('customize-selective-refresh-widgets');

        add_theme_support('wp-block-styles');

        add_theme_support('responsive-embeds');

        add_theme_support('align-wide');

        add_theme_support('core-block-patterns');

        add_theme_support('wp-block-styles');

        add_theme_support('custom-units');

        add_theme_support('custom-line-height');

        add_theme_support('custom-spacing');
    }
endif;
add_action('after_setup_theme', 'primewealth_setup');

function primewealth_scripts()
{
    wp_enqueue_style('primewealth-style', get_stylesheet_uri(), array(), PRIMEWEALTH_VERSION);

    $main_css_path = get_template_directory() . '/assets/css/main.css';
    $main_css_version = file_exists($main_css_path) ? filemtime($main_css_path) : PRIMEWEALTH_VERSION;

    wp_enqueue_style('primewealth-main-style', get_template_directory_uri() . '/assets/css/main.css', array(), $main_css_version);

    $main_js_path = get_template_directory() . '/assets/js/main.js';
    $main_js_version = file_exists($main_js_path) ? filemtime($main_js_path) : PRIMEWEALTH_VERSION;

    wp_enqueue_script('primewealth-script', get_template_directory_uri() . '/assets/js/main.js', array(), $main_js_version, true);
}
add_action('wp_enqueue_scripts', 'primewealth_scripts');
