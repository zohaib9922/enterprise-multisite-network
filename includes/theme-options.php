<?php

if (!defined('ABSPATH')) {
    exit;
}

function ent_customize_register($wp_customize) {

    $wp_customize->add_section('ent_theme_section', [
        'title' => 'Enterprise Theme Options'
    ]);

    $wp_customize->add_setting('ent_primary_color', [
        'default' => '#111827'
    ]);
}

add_action('customize_register', 'ent_customize_register');