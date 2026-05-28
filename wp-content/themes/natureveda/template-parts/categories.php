<?php
/**
 * Shop by Category Section
 *
 * @package NatureVeda
 */
?>

<section class="categories-section section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><?php esc_html_e( 'Browse Our Range', 'natureveda' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Shop by Category', 'natureveda' ); ?></h2>
            <p class="section-description"><?php esc_html_e( 'Find what you need — explore our carefully curated wellness categories.', 'natureveda' ); ?></p>
        </div>

        <?php
        $categories = array();
        if ( class_exists( 'WooCommerce' ) ) {
            $categories = get_terms( array(
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
                'parent'     => 0,
                'number'     => 6,
            ) );
        }
        ?>

        <?php if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
            <div class="categories-grid">
                <?php foreach ( $categories as $cat ) : ?>
                    <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="category-card">
                        <div class="category-image">
                            <?php
                            $thumbnail_id = get_term_meta( $cat->term_id, 'thumbnail_id', true );
                            if ( $thumbnail_id ) {
                                echo wp_get_attachment_image( $thumbnail_id, 'natureveda-category' );
                            } else {
                                echo '<div class="category-placeholder"><i class="fas fa-spa"></i></div>';
                            }
                            ?>
                        </div>
                        <div class="category-info">
                            <h3><?php echo esc_html( $cat->name ); ?></h3>
                            <span class="category-count"><?php echo esc_html( $cat->count ); ?> <?php esc_html_e( 'Products', 'natureveda' ); ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="categories-grid">
                <?php
                $placeholder_cats = array(
                    array( 'name' => 'Natural Skincare', 'icon' => 'fa-spa', 'count' => 24 ),
                    array( 'name' => 'Herbal Hair Care', 'icon' => 'fa-wind', 'count' => 18 ),
                    array( 'name' => 'Pain Relief Oils', 'icon' => 'fa-hand-holding-medical', 'count' => 15 ),
                    array( 'name' => 'Herbal Teas', 'icon' => 'fa-mug-hot', 'count' => 12 ),
                    array( 'name' => 'Wellness Supplements', 'icon' => 'fa-capsules', 'count' => 30 ),
                    array( 'name' => 'Treatment Kits', 'icon' => 'fa-box-open', 'count' => 8 ),
                );
                foreach ( $placeholder_cats as $cat ) :
                ?>
                    <a href="#" class="category-card">
                        <div class="category-image">
                            <div class="category-placeholder">
                                <i class="fas <?php echo esc_attr( $cat['icon'] ); ?>"></i>
                            </div>
                        </div>
                        <div class="category-info">
                            <h3><?php echo esc_html( $cat['name'] ); ?></h3>
                            <span class="category-count"><?php echo esc_html( $cat['count'] ); ?> <?php esc_html_e( 'Products', 'natureveda' ); ?></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
