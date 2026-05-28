<?php
/**
 * Newsletter Section
 *
 * @package NatureVeda
 */
?>

<section class="newsletter-section section-padding">
    <div class="container">
        <div class="newsletter-inner">
            <div class="newsletter-content">
                <span class="section-subtitle"><?php esc_html_e( 'Stay Connected', 'natureveda' ); ?></span>
                <h2><?php esc_html_e( 'Subscribe to Our Newsletter', 'natureveda' ); ?></h2>
                <p><?php esc_html_e( 'Get exclusive offers, wellness tips, and be the first to know about new product launches.', 'natureveda' ); ?></p>
            </div>
            <form class="newsletter-form-lg" action="#" method="post">
                <div class="newsletter-input-group">
                    <input type="email" placeholder="<?php esc_attr_e( 'Enter your email address', 'natureveda' ); ?>" required>
                    <button type="submit" class="btn btn-primary"><?php esc_html_e( 'Subscribe', 'natureveda' ); ?></button>
                </div>
                <p class="newsletter-privacy"><?php esc_html_e( 'We respect your privacy. Unsubscribe at any time.', 'natureveda' ); ?></p>
            </form>
        </div>
    </div>
</section>
