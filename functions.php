<?php

/////
/// Theme support & menus
////////
add_action('after_setup_theme', function () {

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');

    register_nav_menus([
        'header-menu' => __('Header Menu'),
    ]);

});

/////
/// Enqueue assets
////////
add_action('wp_enqueue_scripts', function () {

    $theme_uri = get_template_directory_uri();

    wp_enqueue_style(
        'spickoveweby-normalize',
        $theme_uri . '/css/normalize.css',
        [],
        '1.0'
    );

    wp_enqueue_style(
        'spickoveweby-style',
        $theme_uri . '/css/style.min.css',
        ['spickoveweby-normalize'],
        '1.0'
    );

    wp_enqueue_script(
        'spickoveweby-script',
        $theme_uri . '/js/script.js',
        [],
        '1.0',
        true
    );
});


/////
/// ACF Options
////////
add_action('init', function () {

    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title' => 'Nastavení šablony',
            'menu_title' => 'Nastavení šablony',
            'menu_slug'  => 'theme-settings',
            'capability' => 'edit_posts',
            'redirect'   => false,
        ]);
    }
    
});


