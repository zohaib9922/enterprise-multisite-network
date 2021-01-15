<?php

if (!defined('ABSPATH')) {
    exit;
}

function ent_add_custom_role() {

    add_role(
        'network_content_manager',
        'Network Content Manager',
        [
            'read' => true,
            'edit_posts' => true,
            'publish_posts' => true
        ]
    );
}

add_action('init', 'ent_add_custom_role');