<?php
if (!defined('ABSPATH')) {
    exit;
}

function phytomedimad_enqueue_assets() {
    $theme_version = wp_get_theme()->get('Version');

    wp_enqueue_style(
        'phytomedimad-style',
        get_stylesheet_uri(),
        [],
        $theme_version
    );

    wp_enqueue_script(
        'phytomedimad-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        file_exists(get_template_directory() . '/assets/js/main.js') ? filemtime(get_template_directory() . '/assets/js/main.js') : $theme_version,
        true
    );
}
add_action('wp_enqueue_scripts', 'phytomedimad_enqueue_assets');
