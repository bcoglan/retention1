<?php
declare(strict_types=1);

add_action('after_setup_theme', function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
    add_theme_support('responsive-embeds');

    register_nav_menus([
        'primary' => __('Primary Menu', 'retention'),
    ]);
});

add_action('wp_enqueue_scripts', function (): void {
    wp_enqueue_style('retention-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
});
