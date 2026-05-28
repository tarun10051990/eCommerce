<?php
/**
 * Hero Section Template
 *
 * @package NatureVeda
 */
?>

<section class="hero-section">
    <div class="hero-slider">
        <!-- Slide 1 -->
        <div class="hero-slide active" data-slide="0">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="hero-content">
                    <span class="hero-badge"><?php esc_html_e( 'Trusted Since Ages', 'natureveda' ); ?></span>
                    <h1 class="hero-title"><?php esc_html_e( 'Nature\'s Finest Wellness Products', 'natureveda' ); ?></h1>
                    <p class="hero-text"><?php esc_html_e( 'Discover our curated collection of authentic herbal and natural products, crafted with centuries-old wisdom and modern science for your holistic well-being.', 'natureveda' ); ?></p>
                    <div class="hero-buttons">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Shop Now', 'natureveda' ); ?></a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Learn More', 'natureveda' ); ?></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="hero-slide" data-slide="1">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="hero-content">
                    <span class="hero-badge"><?php esc_html_e( '100% Natural', 'natureveda' ); ?></span>
                    <h1 class="hero-title"><?php esc_html_e( 'Pure Herbal Skincare Collection', 'natureveda' ); ?></h1>
                    <p class="hero-text"><?php esc_html_e( 'Nourish your skin with the goodness of nature. Our chemical-free formulations bring out your natural radiance and glow.', 'natureveda' ); ?></p>
                    <div class="hero-buttons">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Explore Skincare', 'natureveda' ); ?></a>
                        <?php endif; ?>
                        <a href="#" class="btn btn-outline"><?php esc_html_e( 'View Offers', 'natureveda' ); ?></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="hero-slide" data-slide="2">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="hero-content">
                    <span class="hero-badge"><?php esc_html_e( 'Certified & Trusted', 'natureveda' ); ?></span>
                    <h1 class="hero-title"><?php esc_html_e( 'Wellness Supplements for Every Need', 'natureveda' ); ?></h1>
                    <p class="hero-text"><?php esc_html_e( 'From immunity boosters to stress relief, discover our range of clinically tested herbal supplements for a healthier you.', 'natureveda' ); ?></p>
                    <div class="hero-buttons">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Shop Supplements', 'natureveda' ); ?></a>
                        <?php endif; ?>
                        <a href="#" class="btn btn-outline"><?php esc_html_e( 'Our Story', 'natureveda' ); ?></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slider Controls -->
        <div class="hero-controls">
            <button class="hero-prev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
            <div class="hero-dots">
                <button class="hero-dot active" data-slide="0"></button>
                <button class="hero-dot" data-slide="1"></button>
                <button class="hero-dot" data-slide="2"></button>
            </div>
            <button class="hero-next" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</section>
