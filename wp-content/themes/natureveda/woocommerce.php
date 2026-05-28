<?php
/**
 * WooCommerce Template
 *
 * @package NatureVeda
 */

get_header();
?>

<main class="site-main woocommerce-main">
    <div class="page-banner">
        <div class="container">
            <h1 class="page-title">
                <?php
                if ( is_shop() ) {
                    woocommerce_page_title();
                } elseif ( is_product_category() ) {
                    single_term_title();
                } elseif ( is_product_tag() ) {
                    single_term_title();
                } else {
                    the_title();
                }
                ?>
            </h1>
            <nav class="breadcrumb">
                <?php woocommerce_breadcrumb(); ?>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="woo-content section-padding">
            <?php woocommerce_content(); ?>
        </div>
    </div>
</main>

<?php
get_footer();
