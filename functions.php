
<?php
/**
 * Chaat & Co. theme: setup and assets.
 */

require_once get_template_directory() . '/inc/data.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/enquiry.php';
require_once get_template_directory() . '/inc/content.php';


/* =========================================
   THEME SETUP
========================================= */

function chaatco_setup() {

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'html5', array(
        'search-form',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

}
add_action( 'after_setup_theme', 'chaatco_setup' );


/* =========================================
   FRONT-END ASSETS
========================================= */

function chaatco_assets() {

    $ver = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'chaatco-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;1,400;1,600&family=Mukta:wght@400;500;600;700&family=Yatra+One&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'chaatco-style',
        get_stylesheet_uri(),
        array( 'chaatco-fonts' ),
        $ver
    );

    wp_enqueue_script(
        'chaatco-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        $ver,
        true
    );

}
add_action( 'wp_enqueue_scripts', 'chaatco_assets' );


/* =========================================
   CHAAT AND CO ADMIN ASSETS
========================================= */

function chaatco_admin_assets( $hook ) {

    $admin_css_path = get_template_directory() . '/admin.css';
    $admin_css_url  = get_template_directory_uri() . '/admin.css';

    // Use the file modification time to refresh the stylesheet after edits.
    $admin_version = file_exists( $admin_css_path )
        ? (string) filemtime( $admin_css_path )
        : wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'chaatco-admin-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;1,400&family=Mukta:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style(
        'chaatco-admin',
        $admin_css_url,
        array( 'chaatco-admin-fonts' ),
        $admin_version
    );

}
add_action( 'admin_enqueue_scripts', 'chaatco_admin_assets' );
