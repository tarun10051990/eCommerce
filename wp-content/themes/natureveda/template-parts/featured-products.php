<?php
/**
 * Featured Products Section
 *
 * @package NatureVeda
 */

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}
?>

<section class="featured-products-section section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><?php esc_html_e( 'Handpicked for You', 'natureveda' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Featured Products', 'natureveda' ); ?></h2>
            <p class="section-description"><?php esc_html_e( 'Our best-selling natural wellness products, trusted by thousands worldwide.', 'natureveda' ); ?></p>
        </div>

        <div class="product-tabs">
            <button class="product-tab active" data-tab="featured"><?php esc_html_e( 'Featured', 'natureveda' ); ?></button>
            <button class="product-tab" data-tab="bestsellers"><?php esc_html_e( 'Best Sellers', 'natureveda' ); ?></button>
            <button class="product-tab" data-tab="new"><?php esc_html_e( 'New Arrivals', 'natureveda' ); ?></button>
            <button class="product-tab" data-tab="sale"><?php esc_html_e( 'On Sale', 'natureveda' ); ?></button>
        </div>

        <?php
        $featured_products = wc_get_products( array(
            'limit'    => 8,
            'featured' => true,
            'status'   => 'publish',
        ) );

        if ( empty( $featured_products ) ) {
            $featured_products = wc_get_products( array(
                'limit'   => 8,
                'status'  => 'publish',
                'orderby' => 'date',
                'order'   => 'DESC',
            ) );
        }
        ?>

        <?php if ( ! empty( $featured_products ) ) : ?>
            <div class="products-grid">
                <?php foreach ( $featured_products as $product ) : ?>
                    <?php
                    $post_object = get_post( $product->get_id() );
                    setup_postdata( $GLOBALS['post'] =& $post_object );
                    wc_get_template_part( 'content', 'product' );
                    ?>
                <?php endforeach; ?>
                <?php wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <div class="products-grid products-placeholder">
                <?php for ( $i = 0; $i < 8; $i++ ) : ?>
                    <div class="product-card placeholder-card">
                        <div class="product-image-wrap">
                            <div class="placeholder-image">
                                <i class="fas fa-leaf"></i>
                            </div>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo esc_html( natureveda_get_placeholder_product( $i )['name'] ); ?></h3>
                            <p class="product-excerpt"><?php echo esc_html( natureveda_get_placeholder_product( $i )['desc'] ); ?></p>
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="rating-count">(<?php echo esc_html( rand( 5, 25 ) ); ?> reviews)</span>
                            </div>
                            <div class="product-price">
                                <span class="current-price">$<?php echo esc_html( natureveda_get_placeholder_product( $i )['price'] ); ?></span>
                                <span class="original-price">$<?php echo esc_html( natureveda_get_placeholder_product( $i )['original'] ); ?></span>
                            </div>
                            <a href="#" class="btn btn-add-to-cart"><?php esc_html_e( 'Add to Cart', 'natureveda' ); ?></a>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

        <div class="section-cta">
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary btn-lg"><?php esc_html_e( 'View All Products', 'natureveda' ); ?></a>
        </div>
    </div>
</section>

<?php
/**
 * Get placeholder product data
 */
function natureveda_get_placeholder_product( $index ) {
    $products = array(
        array( 'name' => 'Herbal Joint Relief Oil', 'desc' => 'Natural oil for joint & muscle comfort', 'price' => '24.99', 'original' => '29.99' ),
        array( 'name' => 'Radiance Facial Serum', 'desc' => 'Saffron-infused oil for glowing skin', 'price' => '34.50', 'original' => '42.00' ),
        array( 'name' => 'Herbal Hair Growth Oil', 'desc' => 'Controls hair fall & eliminates dandruff', 'price' => '19.99', 'original' => '24.99' ),
        array( 'name' => 'Ashwagandha Capsules', 'desc' => 'For physical & mental strength', 'price' => '18.99', 'original' => '22.00' ),
        array( 'name' => 'Detox Green Tea', 'desc' => 'Herbal blend for daily detoxification', 'price' => '12.99', 'original' => '15.99' ),
        array( 'name' => 'Body Pain Relief Balm', 'desc' => 'Soothes knee, back & muscle pain', 'price' => '28.50', 'original' => '32.00' ),
        array( 'name' => 'Weight Management Caps', 'desc' => 'Natural support for fat reduction', 'price' => '22.99', 'original' => '27.99' ),
        array( 'name' => 'Immunity Booster Pack', 'desc' => 'Complete herbal immunity support kit', 'price' => '39.99', 'original' => '49.99' ),
    );
    return $products[ $index % count( $products ) ];
}
