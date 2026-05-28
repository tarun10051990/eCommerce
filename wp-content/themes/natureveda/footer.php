<!-- Features Bar -->
<section class="features-bar">
    <div class="container">
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-truck"></i>
                <div class="feature-content">
                    <h4><?php esc_html_e( 'Free Shipping', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'On orders above $50', 'natureveda' ); ?></p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-undo-alt"></i>
                <div class="feature-content">
                    <h4><?php esc_html_e( '7-Day Returns', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'Hassle-free return policy', 'natureveda' ); ?></p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-shield-alt"></i>
                <div class="feature-content">
                    <h4><?php esc_html_e( 'Secure Payments', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'Encrypted transactions', 'natureveda' ); ?></p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-globe-americas"></i>
                <div class="feature-content">
                    <h4><?php esc_html_e( 'Worldwide Delivery', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'Ship to 40+ countries', 'natureveda' ); ?></p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-headset"></i>
                <div class="feature-content">
                    <h4><?php esc_html_e( '24/7 Support', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'Always here to help', 'natureveda' ); ?></p>
                </div>
            </div>
            <div class="feature-item">
                <i class="fas fa-money-bill-wave"></i>
                <div class="feature-content">
                    <h4><?php esc_html_e( 'Cash on Delivery', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'Pay when you receive', 'natureveda' ); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- About Column -->
                <div class="footer-col footer-about">
                    <div class="footer-logo">
                        <span class="logo-icon"><i class="fas fa-leaf"></i></span>
                        <span class="logo-name"><?php bloginfo( 'name' ); ?></span>
                    </div>
                    <p class="footer-description">
                        <?php esc_html_e( 'Rooted in ancient wisdom, NatureVeda brings you authentic natural wellness products crafted from the finest herbs and botanicals. Experience the healing power of nature.', 'natureveda' ); ?>
                    </p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                        <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col">
                    <h4 class="footer-title"><?php esc_html_e( 'Quick Links', 'natureveda' ); ?></h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'natureveda' ); ?></a></li>
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop', 'natureveda' ); ?></a></li>
                        <?php endif; ?>
                        <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Us', 'natureveda' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'natureveda' ); ?></a></li>
                        <li><a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'natureveda' ); ?></a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div class="footer-col">
                    <h4 class="footer-title"><?php esc_html_e( 'Categories', 'natureveda' ); ?></h4>
                    <ul class="footer-links">
                        <li><a href="#"><?php esc_html_e( 'Natural Skincare', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Herbal Hair Care', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Wellness Supplements', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Essential Oils', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Herbal Teas', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Pain Relief', 'natureveda' ); ?></a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div class="footer-col">
                    <h4 class="footer-title"><?php esc_html_e( 'Customer Service', 'natureveda' ); ?></h4>
                    <ul class="footer-links">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <li><a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My Account', 'natureveda' ); ?></a></li>
                        <?php endif; ?>
                        <li><a href="#"><?php esc_html_e( 'Track Order', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Shipping Policy', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Return Policy', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'Privacy Policy', 'natureveda' ); ?></a></li>
                        <li><a href="#"><?php esc_html_e( 'FAQ', 'natureveda' ); ?></a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="footer-col footer-newsletter">
                    <h4 class="footer-title"><?php esc_html_e( 'Newsletter', 'natureveda' ); ?></h4>
                    <p><?php esc_html_e( 'Subscribe for exclusive offers and wellness tips.', 'natureveda' ); ?></p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="<?php esc_attr_e( 'Your email address', 'natureveda' ); ?>" required>
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                    <div class="footer-contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> <?php esc_html_e( '123 Wellness Lane, Nature City', 'natureveda' ); ?></p>
                        <p><i class="fas fa-phone"></i> <?php esc_html_e( '+1 (800) 555-VEDA', 'natureveda' ); ?></p>
                        <p><i class="fas fa-envelope"></i> <?php esc_html_e( 'hello@natureveda.com', 'natureveda' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-inner">
                <p class="copyright">
                    &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'natureveda' ); ?>
                </p>
                <div class="payment-methods">
                    <span><?php esc_html_e( 'We Accept:', 'natureveda' ); ?></span>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-amex"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fab fa-cc-stripe"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top -->
<button class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'natureveda' ); ?>">
    <i class="fas fa-chevron-up"></i>
</button>

<?php wp_footer(); ?>
</body>
</html>
