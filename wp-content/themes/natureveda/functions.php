<?php
/**
 * NatureVeda Theme Functions
 *
 * @package NatureVeda
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NATUREVEDA_VERSION', '1.0.0' );
define( 'NATUREVEDA_DIR', get_template_directory() );
define( 'NATUREVEDA_URI', get_template_directory_uri() );

/**
 * Theme setup
 */
function natureveda_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'custom-logo', array(
        'height'      => 80,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // WooCommerce support
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 1,
            'default_columns' => 4,
            'min_columns'     => 1,
            'max_columns'     => 6,
        ),
    ) );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Register nav menus
    register_nav_menus( array(
        'primary'   => esc_html__( 'Primary Menu', 'natureveda' ),
        'footer'    => esc_html__( 'Footer Menu', 'natureveda' ),
        'mobile'    => esc_html__( 'Mobile Menu', 'natureveda' ),
    ) );

    // Image sizes
    add_image_size( 'natureveda-hero', 1920, 800, true );
    add_image_size( 'natureveda-featured', 600, 600, true );
    add_image_size( 'natureveda-category', 400, 400, true );
    add_image_size( 'natureveda-testimonial', 100, 100, true );
}
add_action( 'after_setup_theme', 'natureveda_setup' );

/**
 * Enqueue scripts and styles
 */
function natureveda_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'natureveda-google-fonts',
        'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;1,400&display=swap',
        array(),
        null
    );

    // Font Awesome
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );

    // Theme styles
    wp_enqueue_style( 'natureveda-style', get_stylesheet_uri(), array(), NATUREVEDA_VERSION );
    wp_enqueue_style( 'natureveda-main', NATUREVEDA_URI . '/assets/css/main.css', array(), NATUREVEDA_VERSION );

    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style( 'natureveda-woocommerce', NATUREVEDA_URI . '/assets/css/woocommerce.css', array(), NATUREVEDA_VERSION );
    }

    // Theme scripts
    wp_enqueue_script( 'natureveda-main', NATUREVEDA_URI . '/assets/js/main.js', array( 'jquery' ), NATUREVEDA_VERSION, true );

    wp_localize_script( 'natureveda-main', 'naturevedaData', array(
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'natureveda-nonce' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'natureveda_scripts' );

/**
 * Register widget areas
 */
function natureveda_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Shop Sidebar', 'natureveda' ),
        'id'            => 'shop-sidebar',
        'description'   => esc_html__( 'Sidebar for shop pages.', 'natureveda' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'natureveda' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'First footer column.', 'natureveda' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'natureveda' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Second footer column.', 'natureveda' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'natureveda' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Third footer column.', 'natureveda' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ) );
}
add_action( 'widgets_init', 'natureveda_widgets_init' );

/**
 * WooCommerce adjustments
 */
if ( class_exists( 'WooCommerce' ) ) {
    // Change products per row
    add_filter( 'loop_shop_columns', function () {
        return 4;
    } );

    // Change products per page
    add_filter( 'loop_shop_per_page', function () {
        return 12;
    } );

    // Remove default WooCommerce wrappers
    remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
    remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

    add_action( 'woocommerce_before_main_content', function () {
        echo '<main class="site-main woocommerce-main"><div class="container">';
    }, 10 );

    add_action( 'woocommerce_after_main_content', function () {
        echo '</div></main>';
    }, 10 );

    // Remove default WooCommerce sidebar
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}

/**
 * Custom excerpt length
 */
add_filter( 'excerpt_length', function () {
    return 20;
} );

/**
 * Include additional files
 */
require_once NATUREVEDA_DIR . '/inc/customizer.php';
require_once NATUREVEDA_DIR . '/inc/template-tags.php';

if ( class_exists( 'WooCommerce' ) ) {
    require_once NATUREVEDA_DIR . '/inc/woocommerce.php';
}
