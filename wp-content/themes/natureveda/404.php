<?php
/**
 * 404 Template
 *
 * @package NatureVeda
 */

get_header();
?>

<main class="site-main">
    <div class="container">
        <div class="error-404 section-padding">
            <div class="error-content">
                <div class="error-icon"><i class="fas fa-leaf"></i></div>
                <h1>404</h1>
                <h2><?php esc_html_e( 'Page Not Found', 'natureveda' ); ?></h2>
                <p><?php esc_html_e( 'The page you are looking for might have been removed or is temporarily unavailable.', 'natureveda' ); ?></p>
                <div class="error-actions">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary"><?php esc_html_e( 'Back to Home', 'natureveda' ); ?></a>
                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn-outline"><?php esc_html_e( 'Visit Shop', 'natureveda' ); ?></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
get_footer();
