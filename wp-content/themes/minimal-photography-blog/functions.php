<?php

/**
 * Minimal Photography Blog - Minimalio Child Theme
 *
 * @package minimalphotographyblog
 */

//Add Minimalio default styles
add_action('wp_enqueue_scripts', 'minimal_photography_blog_theme_enqueue_styles', 97);
function minimal_photography_blog_theme_enqueue_styles()
{
    $parenthandle = 'minimal-photography-blog-parent-style';
    $theme = wp_get_theme();
    wp_enqueue_style(
        $parenthandle,
        get_template_directory_uri() . '/style.css',
        array(),  // if the parent theme code has a dependency, copy it to here
        $theme->parent()->get('Version')
    );
}

//Add Minimal Photography Blog styles
add_action('wp_enqueue_scripts', 'minimal_photography_blog_child_add_stylesheet', 99);
function minimal_photography_blog_child_add_stylesheet()
{
    wp_enqueue_style('minimal-photography-blog-child-style', get_stylesheet_directory_uri() . '/style.css', false, '1.0', 'all');
}


//Add Minimal Photography Blog custom styles
add_action('wp_enqueue_scripts', 'minimal_photography_blog_child_add_custom_stylesheet', 98);
function minimal_photography_blog_child_add_custom_stylesheet()
{
    wp_enqueue_style('minimal-photography-blog-child-custom-style', get_stylesheet_directory_uri() . '/assets/minimal-photography-blog-styles.min.css', false, '1.0', 'all');
}

//Make Minimal Photography Blog available for translation.
load_theme_textdomain('minimal-photography-blog', get_stylesheet_directory_uri() . '/languages');

// Set up the WordPress Theme logo feature.
add_theme_support( 'custom-logo' );


// Include files for the Minimal Photography Blog Customizer options
$minimal_photography_blog_includes = [
    '/minimal-photography-blog-customizer/minimal-photography-blog-customizer.php',
    '/minimal-photography-blog-customizer/minimal-photography-blog-theme-customizer.php',
    '/minimal-photography-blog-customizer/minimal-photography-blog-parent-customizer-overrides.php',
    '/preview-content/preview-content.php',
    '/preview-content/admin-redirect.php',
    '/preview-content/welcome-notice.php'
];

foreach ($minimal_photography_blog_includes as $file) {
    $filepath = locate_template($file);
    if (! $filepath) {
        trigger_error(sprintf('Error locating /inc%s for inclusion', $file), E_USER_ERROR);
    }
    require_once $filepath;
}