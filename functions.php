<?php

if (!defined('ABSPATH')) {
    exit;
}

require_once get_template_directory() . '/includes/theme-options.php';
require_once get_template_directory() . '/includes/performance.php';
require_once get_template_directory() . '/includes/roles.php';

function ent_theme_setup() {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('menus');

    register_nav_menus([
        'primary' => 'Primary Menu'
    ]);
}

add_action('after_setup_theme', 'ent_theme_setup');

function ent_enqueue_assets() {

    wp_enqueue_style(
        'ent-main-style',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        '1.0'
    );

    wp_enqueue_script(
        'ent-main-js',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
}

add_action('wp_enqueue_scripts', 'ent_enqueue_assets');

function ent_register_sidebar() {

    register_sidebar([
        'name' => 'Main Sidebar',
        'id'   => 'main-sidebar'
    ]);
}

add_action('widgets_init', 'ent_register_sidebar');

require_once get_template_directory() . '/includes/theme-options.php';
require_once get_template_directory() . '/includes/roles.php';
require_once get_template_directory() . '/includes/performance.php';