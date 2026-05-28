<?php
/**
 * WooCommerce Integration
 *
 * @package NatureVeda
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add sale badge percentage
 */
function natureveda_sale_badge( $html, $post, $product ) {
    if ( $product->is_on_sale() ) {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_sale_price();
        if ( $regular > 0 ) {
            $percentage = round( ( ( $regular - $sale ) / $regular ) * 100 );
            return '<span class="onsale">-' . $percentage . '%</span>';
        }
    }
    return $html;
}
add_filter( 'woocommerce_sale_flash', 'natureveda_sale_badge', 10, 3 );

/**
 * Change add to cart button text
 */
add_filter( 'woocommerce_product_single_add_to_cart_text', function () {
    return __( 'Add to Cart', 'natureveda' );
} );

/**
 * Customize product loop
 */
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );

/**
 * Add quick view button to product loop
 */
function natureveda_product_quick_view_button() {
    global $product;
    echo '<a href="' . esc_url( $product->get_permalink() ) . '" class="quick-view-btn" title="' . esc_attr__( 'Quick View', 'natureveda' ) . '"><i class="fas fa-eye"></i></a>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'natureveda_product_quick_view_button', 15 );

/**
 * Add wishlist button to product loop
 */
function natureveda_product_wishlist_button() {
    echo '<button class="wishlist-btn" title="' . esc_attr__( 'Add to Wishlist', 'natureveda' ) . '"><i class="far fa-heart"></i></button>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'natureveda_product_wishlist_button', 16 );

/**
 * Wrap product image in a container
 */
function natureveda_product_image_wrapper_open() {
    echo '<div class="product-image-wrapper">';
    echo '<a href="' . esc_url( get_the_permalink() ) . '" class="product-image-link">';
}
function natureveda_product_image_wrapper_close() {
    echo '</a>';
    echo '<div class="product-actions">';
}
function natureveda_product_actions_close() {
    echo '</div></div>';
}

remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'natureveda_product_image_wrapper_open', 5 );
add_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
add_action( 'woocommerce_before_shop_loop_item_title', 'natureveda_product_image_wrapper_close', 12 );
add_action( 'woocommerce_before_shop_loop_item_title', 'natureveda_product_actions_close', 20 );

/**
 * Add cart AJAX fragments for header cart count
 */
function natureveda_cart_count_fragment( $fragments ) {
    $fragments['.cart-count'] = '<span class="cart-count">' . WC()->cart->get_cart_contents_count() . '</span>';
    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'natureveda_cart_count_fragment' );

/**
 * Customize related products
 */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
} );

/**
 * Remove default WC styles we override
 */
add_filter( 'woocommerce_enqueue_styles', function ( $styles ) {
    unset( $styles['woocommerce-general'] );
    return $styles;
} );
