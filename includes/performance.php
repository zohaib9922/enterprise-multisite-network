<?php

if (!defined('ABSPATH')) {
    exit;
}

function ent_remove_wp_version() {
    return '';
}

add_filter('the_generator', 'ent_remove_wp_version');