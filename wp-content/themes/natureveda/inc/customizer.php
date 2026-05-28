<?php
/**
 * Theme Customizer Settings
 *
 * @package NatureVeda
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register customizer settings
 */
function natureveda_customize_register( $wp_customize ) {
    // Hero Section
    $wp_customize->add_section( 'natureveda_hero', array(
        'title'    => __( 'Hero Section', 'natureveda' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'hero_title', array(
        'default'           => "Nature's Finest Wellness Products",
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'hero_title', array(
        'label'   => __( 'Hero Title', 'natureveda' ),
        'section' => 'natureveda_hero',
        'type'    => 'text',
    ) );

    $wp_customize->add_setting( 'hero_subtitle', array(
        'default'           => 'Discover our curated collection of authentic herbal and natural products.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'hero_subtitle', array(
        'label'   => __( 'Hero Subtitle', 'natureveda' ),
        'section' => 'natureveda_hero',
        'type'    => 'textarea',
    ) );

    $wp_customize->add_setting( 'hero_bg_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_bg_image', array(
        'label'   => __( 'Hero Background Image', 'natureveda' ),
        'section' => 'natureveda_hero',
    ) ) );

    // Theme Colors
    $wp_customize->add_section( 'natureveda_colors', array(
        'title'    => __( 'NatureVeda Colors', 'natureveda' ),
        'priority' => 35,
    ) );

    $wp_customize->add_setting( 'primary_color', array(
        'default'           => '#1a5e4b',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'primary_color', array(
        'label'   => __( 'Primary Color', 'natureveda' ),
        'section' => 'natureveda_colors',
    ) ) );

    $wp_customize->add_setting( 'accent_color', array(
        'default'           => '#c9a84c',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'accent_color', array(
        'label'   => __( 'Accent Color', 'natureveda' ),
        'section' => 'natureveda_colors',
    ) ) );

    // Footer Settings
    $wp_customize->add_section( 'natureveda_footer', array(
        'title'    => __( 'Footer Settings', 'natureveda' ),
        'priority' => 90,
    ) );

    $wp_customize->add_setting( 'footer_about', array(
        'default'           => 'Rooted in ancient wisdom, NatureVeda brings you authentic natural wellness products.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    $wp_customize->add_control( 'footer_about', array(
        'label'   => __( 'Footer About Text', 'natureveda' ),
        'section' => 'natureveda_footer',
        'type'    => 'textarea',
    ) );

    // Social Media
    $social_links = array( 'facebook', 'instagram', 'twitter', 'youtube', 'pinterest' );
    foreach ( $social_links as $social ) {
        $wp_customize->add_setting( "social_{$social}", array(
            'default'           => '#',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( "social_{$social}", array(
            'label'   => sprintf( __( '%s URL', 'natureveda' ), ucfirst( $social ) ),
            'section' => 'natureveda_footer',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'natureveda_customize_register' );

/**
 * Output custom CSS from customizer settings
 */
function natureveda_customizer_css() {
    $primary = get_theme_mod( 'primary_color', '#1a5e4b' );
    $accent  = get_theme_mod( 'accent_color', '#c9a84c' );
    ?>
    <style>
        :root {
            --nv-primary: <?php echo esc_attr( $primary ); ?>;
            --nv-accent: <?php echo esc_attr( $accent ); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'natureveda_customizer_css' );
