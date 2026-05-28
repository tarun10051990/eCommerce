<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Bar -->
<div class="top-bar">
    <div class="container">
        <div class="top-bar-inner">
            <div class="top-bar-left">
                <span><i class="fas fa-shipping-fast"></i> Free Shipping on Orders Over $50</span>
                <span class="separator">|</span>
                <span><i class="fas fa-undo"></i> 7-Day Easy Returns</span>
            </div>
            <div class="top-bar-right">
                <span><i class="fas fa-phone"></i> +1 (800) 555-VEDA</span>
                <span class="separator">|</span>
                <span><i class="fas fa-envelope"></i> hello@natureveda.com</span>
            </div>
        </div>
    </div>
</div>

<!-- Header -->
<header class="site-header" id="site-header">
    <div class="container">
        <div class="header-inner">
            <!-- Logo -->
            <div class="site-branding">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo-text">
                        <span class="logo-icon"><i class="fas fa-leaf"></i></span>
                        <span class="logo-text">
                            <span class="logo-name"><?php bloginfo( 'name' ); ?></span>
                            <span class="logo-tagline"><?php bloginfo( 'description' ); ?></span>
                        </span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Navigation -->
            <nav class="main-navigation" id="main-navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => 'natureveda_fallback_menu',
                ) );
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <button class="header-search-toggle" aria-label="<?php esc_attr_e( 'Search', 'natureveda' ); ?>">
                    <i class="fas fa-search"></i>
                </button>

                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="header-account" aria-label="<?php esc_attr_e( 'My Account', 'natureveda' ); ?>">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="header-cart" aria-label="<?php esc_attr_e( 'Cart', 'natureveda' ); ?>">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
                    </a>
                <?php endif; ?>

                <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Menu', 'natureveda' ); ?>">
                    <span class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Search Overlay -->
    <div class="search-overlay" id="search-overlay">
        <div class="container">
            <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search products...', 'natureveda' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <input type="hidden" name="post_type" value="product" />
                <?php endif; ?>
                <button type="submit" class="search-submit"><i class="fas fa-search"></i></button>
            </form>
            <button class="search-close" id="search-close"><i class="fas fa-times"></i></button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu">
    <div class="mobile-menu-header">
        <span class="mobile-menu-title"><?php esc_html_e( 'Menu', 'natureveda' ); ?></span>
        <button class="mobile-menu-close" id="mobile-menu-close"><i class="fas fa-times"></i></button>
    </div>
    <div class="mobile-menu-content">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'mobile',
            'menu_class'     => 'mobile-nav-menu',
            'container'      => false,
            'fallback_cb'    => 'natureveda_fallback_menu',
        ) );
        ?>
    </div>
</div>
<div class="mobile-menu-overlay" id="mobile-menu-overlay"></div>

<?php
/**
 * Fallback menu when no menu is assigned
 */
function natureveda_fallback_menu() {
    echo '<ul class="primary-menu">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li>';
    if ( class_exists( 'WooCommerce' ) ) {
        echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Shop</a></li>';
    }
    echo '<li><a href="' . esc_url( home_url( '/about' ) ) . '">About</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '">Contact</a></li>';
    echo '</ul>';
}
?>
