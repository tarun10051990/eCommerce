<?php
/**
 * Plugin Name: NatureVeda Sample Data Setup
 * Description: Creates sample products, categories, and pages for the NatureVeda WooCommerce store.
 * Version: 1.0.0
 * Author: NatureVeda Team
 * Text Domain: natureveda-setup
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add admin menu page
 */
function natureveda_setup_admin_menu() {
    add_management_page(
        'NatureVeda Setup',
        'NatureVeda Setup',
        'manage_options',
        'natureveda-setup',
        'natureveda_setup_page'
    );
}
add_action( 'admin_menu', 'natureveda_setup_admin_menu' );

/**
 * Admin page callback
 */
function natureveda_setup_page() {
    if ( isset( $_POST['natureveda_import'] ) && check_admin_referer( 'natureveda_import_nonce' ) ) {
        natureveda_import_sample_data();
        echo '<div class="notice notice-success"><p>Sample data imported successfully!</p></div>';
    }

    if ( isset( $_POST['natureveda_setup_pages'] ) && check_admin_referer( 'natureveda_import_nonce' ) ) {
        natureveda_create_pages();
        echo '<div class="notice notice-success"><p>Pages created successfully!</p></div>';
    }

    if ( isset( $_POST['natureveda_setup_menus'] ) && check_admin_referer( 'natureveda_import_nonce' ) ) {
        natureveda_create_menus();
        echo '<div class="notice notice-success"><p>Menus created successfully!</p></div>';
    }
    ?>
    <div class="wrap">
        <h1>NatureVeda Store Setup</h1>
        <p>Use the buttons below to set up your NatureVeda store with sample data.</p>

        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
            <div style="background: #fff; padding: 25px; border: 1px solid #ddd; border-radius: 8px;">
                <h3>1. Import Products</h3>
                <p>Creates sample product categories and products for your store.</p>
                <form method="post">
                    <?php wp_nonce_field( 'natureveda_import_nonce' ); ?>
                    <input type="submit" name="natureveda_import" class="button button-primary" value="Import Sample Products">
                </form>
            </div>

            <div style="background: #fff; padding: 25px; border: 1px solid #ddd; border-radius: 8px;">
                <h3>2. Create Pages</h3>
                <p>Creates About, Contact, and other essential pages.</p>
                <form method="post">
                    <?php wp_nonce_field( 'natureveda_import_nonce' ); ?>
                    <input type="submit" name="natureveda_setup_pages" class="button button-primary" value="Create Pages">
                </form>
            </div>

            <div style="background: #fff; padding: 25px; border: 1px solid #ddd; border-radius: 8px;">
                <h3>3. Setup Menus</h3>
                <p>Creates navigation menus with all important links.</p>
                <form method="post">
                    <?php wp_nonce_field( 'natureveda_import_nonce' ); ?>
                    <input type="submit" name="natureveda_setup_menus" class="button button-primary" value="Setup Menus">
                </form>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Import sample product data
 */
function natureveda_import_sample_data() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return;
    }

    // Create categories
    $categories = array(
        'Natural Skincare'       => 'Premium natural skincare products for radiant, healthy skin.',
        'Herbal Hair Care'       => 'Herbal solutions for stronger, healthier hair.',
        'Pain Relief Oils'       => 'Natural oils for joint, muscle, and body pain relief.',
        'Herbal Teas'            => 'Organic herbal teas for detox and wellness.',
        'Wellness Supplements'   => 'Herbal capsules and supplements for overall health.',
        'Treatment Kits'         => 'Complete wellness kits for targeted healing.',
    );

    $cat_ids = array();
    foreach ( $categories as $name => $desc ) {
        $term = wp_insert_term( $name, 'product_cat', array( 'description' => $desc ) );
        if ( ! is_wp_error( $term ) ) {
            $cat_ids[ $name ] = $term['term_id'];
        } else {
            $existing = get_term_by( 'name', $name, 'product_cat' );
            if ( $existing ) {
                $cat_ids[ $name ] = $existing->term_id;
            }
        }
    }

    // Create products
    $products = array(
        array(
            'name'     => 'Herbal Joint Relief Oil',
            'desc'     => 'A powerful Ayurvedic oil blend for joint and knee pain relief. Made with traditional herbs including Ashwagandha, Shallaki, and Nirgundi, this oil provides deep penetrating relief for arthritis, frozen shoulder, and muscle cramps. Apply and massage gently for best results.',
            'short'    => 'Natural oil for joint & muscle comfort. Provides long-lasting relief from knee pain, arthritis, and muscle cramps.',
            'price'    => '29.99',
            'sale'     => '24.99',
            'sku'      => 'NV-JRO-001',
            'category' => 'Pain Relief Oils',
            'featured' => true,
        ),
        array(
            'name'     => 'Radiance Facial Serum',
            'desc'     => 'A luxurious saffron-infused facial serum that nourishes skin deeply, reduces dark spots, and promotes a natural radiant glow. Formulated with Kumkumadi oil, pure saffron, and natural vitamin E, this serum is perfect for all skin types.',
            'short'    => 'Saffron-infused facial serum for radiant, youthful, glowing skin. Reduces dark spots and nourishes deeply.',
            'price'    => '42.00',
            'sale'     => '34.50',
            'sku'      => 'NV-RFS-002',
            'category' => 'Natural Skincare',
            'featured' => true,
        ),
        array(
            'name'     => 'Herbal Hair Growth Oil',
            'desc'     => 'An intensive herbal hair treatment oil that controls hair fall, eliminates dandruff, and promotes healthy hair growth. Enriched with Bhringraj, Amla, and Brahmi extracts for visibly thicker, stronger hair.',
            'short'    => 'Controls hair fall & eliminates dandruff naturally. Promotes healthy, thick hair growth.',
            'price'    => '24.99',
            'sale'     => '19.99',
            'sku'      => 'NV-HGO-003',
            'category' => 'Herbal Hair Care',
            'featured' => true,
        ),
        array(
            'name'     => 'Ashwagandha Capsules',
            'desc'     => 'Premium quality Ashwagandha capsules (500mg) for enhancing physical and mental strength. This adaptogenic herb helps reduce stress, improve sleep quality, boost immunity, and increase energy levels naturally.',
            'short'    => 'Herbal health supplement for physical & mental strength. 500mg pure Ashwagandha extract.',
            'price'    => '22.00',
            'sale'     => '18.99',
            'sku'      => 'NV-ASH-004',
            'category' => 'Wellness Supplements',
            'featured' => true,
        ),
        array(
            'name'     => 'Detox Green Tea',
            'desc'     => 'A refreshing herbal green tea blend designed for daily detoxification and wellness. Contains green tea leaves, tulsi, ginger, and lemongrass for a perfect balance of taste and health benefits.',
            'short'    => 'Herbal blend for daily detoxification. Refreshing taste with powerful health benefits.',
            'price'    => '15.99',
            'sale'     => '12.99',
            'sku'      => 'NV-DGT-005',
            'category' => 'Herbal Teas',
            'featured' => true,
        ),
        array(
            'name'     => 'Body Pain Relief Balm',
            'desc'     => 'A concentrated herbal balm that soothes knee, joint, back, and muscular pain naturally. Formulated with camphor, eucalyptus oil, and wintergreen for fast-acting, long-lasting relief.',
            'short'    => 'Soothes knee, back & muscle pain naturally. Fast-acting herbal formula.',
            'price'    => '32.00',
            'sale'     => '28.50',
            'sku'      => 'NV-BPB-006',
            'category' => 'Pain Relief Oils',
            'featured' => true,
        ),
        array(
            'name'     => 'Weight Management Capsules',
            'desc'     => 'Natural and safe herbal capsules that support healthy weight management. Contains Garcinia Cambogia, Triphala, and Guggul extracts that help boost metabolism and reduce fat naturally.',
            'short'    => 'Natural support for healthy weight management. Boosts metabolism naturally.',
            'price'    => '27.99',
            'sale'     => '22.99',
            'sku'      => 'NV-WMC-007',
            'category' => 'Wellness Supplements',
            'featured' => true,
        ),
        array(
            'name'     => 'Immunity Booster Kit',
            'desc'     => 'A complete herbal immunity support kit containing Tulsi capsules, Giloy extract, Chyawanprash, and Amla tablets. Everything you need to build strong natural immunity.',
            'short'    => 'Complete herbal immunity support kit with 4 powerful products.',
            'price'    => '49.99',
            'sale'     => '39.99',
            'sku'      => 'NV-IBK-008',
            'category' => 'Treatment Kits',
            'featured' => true,
        ),
        array(
            'name'     => 'Aloe Vera Moisturizer',
            'desc'     => 'A lightweight, deeply hydrating moisturizer made with pure Aloe Vera gel and vitamin E. Suitable for all skin types, it soothes, repairs, and protects skin from environmental damage.',
            'short'    => 'Lightweight hydrating moisturizer with pure Aloe Vera. For all skin types.',
            'price'    => '18.99',
            'sale'     => '',
            'sku'      => 'NV-AVM-009',
            'category' => 'Natural Skincare',
            'featured' => false,
        ),
        array(
            'name'     => 'Turmeric Face Wash',
            'desc'     => 'A gentle turmeric-based face wash that cleanses, brightens, and fights acne naturally. Enriched with neem and tea tree oil for deep pore cleansing without dryness.',
            'short'    => 'Gentle turmeric face wash. Cleanses, brightens, and fights acne naturally.',
            'price'    => '14.99',
            'sale'     => '',
            'sku'      => 'NV-TFW-010',
            'category' => 'Natural Skincare',
            'featured' => false,
        ),
        array(
            'name'     => 'Calming Chamomile Tea',
            'desc'     => 'Premium chamomile tea for relaxation and better sleep. Hand-picked chamomile flowers combined with lavender and passionflower for the ultimate calming experience.',
            'short'    => 'Premium chamomile blend for relaxation and better sleep.',
            'price'    => '13.99',
            'sale'     => '',
            'sku'      => 'NV-CCT-011',
            'category' => 'Herbal Teas',
            'featured' => false,
        ),
        array(
            'name'     => 'Complete Skin Care Kit',
            'desc'     => 'A comprehensive skincare regimen in a box. Includes face wash, toner, serum, and moisturizer — all made with natural, chemical-free ingredients for a complete daily routine.',
            'short'    => 'Complete daily skincare routine with 4 natural products.',
            'price'    => '89.99',
            'sale'     => '74.99',
            'sku'      => 'NV-SCK-012',
            'category' => 'Treatment Kits',
            'featured' => false,
        ),
    );

    foreach ( $products as $product_data ) {
        $existing = get_page_by_title( $product_data['name'], OBJECT, 'product' );
        if ( $existing ) {
            continue;
        }

        $product = new WC_Product_Simple();
        $product->set_name( $product_data['name'] );
        $product->set_description( $product_data['desc'] );
        $product->set_short_description( $product_data['short'] );
        $product->set_regular_price( $product_data['price'] );

        if ( ! empty( $product_data['sale'] ) ) {
            $product->set_sale_price( $product_data['sale'] );
        }

        $product->set_sku( $product_data['sku'] );
        $product->set_status( 'publish' );
        $product->set_catalog_visibility( 'visible' );
        $product->set_featured( $product_data['featured'] );
        $product->set_manage_stock( true );
        $product->set_stock_quantity( rand( 20, 100 ) );
        $product->set_stock_status( 'instock' );

        if ( isset( $cat_ids[ $product_data['category'] ] ) ) {
            $product->set_category_ids( array( $cat_ids[ $product_data['category'] ] ) );
        }

        $product->save();
    }
}

/**
 * Create essential pages
 */
function natureveda_create_pages() {
    $pages = array(
        'About'   => array(
            'content' => '<!-- wp:heading {"level":2} --><h2>Our Story</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>NatureVeda was born from a deep reverence for nature\'s healing wisdom. For generations, our family has been dedicated to preserving and sharing the art of natural wellness, creating products that harness the power of herbs and botanicals.</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2>Our Mission</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We believe that true wellness comes from nature. Our mission is to make authentic, chemical-free, and clinically proven natural products accessible to everyone. Every product we create is a testament to our commitment to purity, quality, and your well-being.</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2>Our Values</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p><strong>Authenticity:</strong> We source the finest natural ingredients from trusted growers.<br><strong>Purity:</strong> No chemicals, no artificial additives — ever.<br><strong>Sustainability:</strong> Eco-friendly practices from sourcing to packaging.<br><strong>Transparency:</strong> Every ingredient is listed, every claim is backed by science.</p><!-- /wp:paragraph -->',
        ),
        'Contact' => array(
            'content' => '<!-- wp:heading {"level":2} --><h2>Get in Touch</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>We\'d love to hear from you! Whether you have a question about our products, need help with an order, or want to share your wellness journey, we\'re here for you.</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3} --><h3>Contact Information</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p><strong>Email:</strong> hello@natureveda.com<br><strong>Phone:</strong> +1 (800) 555-VEDA<br><strong>Address:</strong> 123 Wellness Lane, Nature City, NC 28001</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3} --><h3>Business Hours</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Monday - Friday: 9:00 AM - 6:00 PM EST<br>Saturday: 10:00 AM - 4:00 PM EST<br>Sunday: Closed</p><!-- /wp:paragraph -->',
        ),
        'FAQ'     => array(
            'content' => '<!-- wp:heading {"level":2} --><h2>Frequently Asked Questions</h2><!-- /wp:heading -->
<!-- wp:heading {"level":3} --><h3>Are your products 100% natural?</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Yes! All NatureVeda products are made with 100% natural ingredients. We never use synthetic chemicals, artificial fragrances, or harmful additives.</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3} --><h3>Do you ship internationally?</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Yes, we ship to over 40 countries worldwide. International shipping rates and delivery times vary by location.</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3} --><h3>What is your return policy?</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>We offer a 7-day hassle-free return policy. If you\'re not satisfied with your purchase, contact us within 7 days of delivery for a full refund.</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3} --><h3>Are your products tested on animals?</h3><!-- /wp:heading -->
<!-- wp:paragraph --><p>Absolutely not. NatureVeda is proudly cruelty-free. We never test our products on animals.</p><!-- /wp:paragraph -->',
        ),
    );

    foreach ( $pages as $title => $data ) {
        $existing = get_page_by_title( $title );
        if ( ! $existing ) {
            wp_insert_post( array(
                'post_title'   => $title,
                'post_content' => $data['content'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ) );
        }
    }
}

/**
 * Create navigation menus
 */
function natureveda_create_menus() {
    $menu_name   = 'NatureVeda Primary';
    $menu_exists = wp_get_nav_menu_object( $menu_name );

    if ( ! $menu_exists ) {
        $menu_id = wp_create_nav_menu( $menu_name );

        // Home
        wp_update_nav_menu_item( $menu_id, 0, array(
            'menu-item-title'  => 'Home',
            'menu-item-url'    => home_url( '/' ),
            'menu-item-status' => 'publish',
            'menu-item-type'   => 'custom',
        ) );

        // Shop
        $shop_id = 0;
        if ( class_exists( 'WooCommerce' ) ) {
            $shop_id = wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'  => 'Shop',
                'menu-item-url'    => wc_get_page_permalink( 'shop' ),
                'menu-item-status' => 'publish',
                'menu-item-type'   => 'custom',
            ) );

            // Shop sub-items (categories)
            $categories = get_terms( array(
                'taxonomy'   => 'product_cat',
                'hide_empty' => false,
                'parent'     => 0,
            ) );

            if ( ! is_wp_error( $categories ) ) {
                foreach ( $categories as $cat ) {
                    wp_update_nav_menu_item( $menu_id, 0, array(
                        'menu-item-title'     => $cat->name,
                        'menu-item-url'       => get_term_link( $cat ),
                        'menu-item-status'    => 'publish',
                        'menu-item-type'      => 'custom',
                        'menu-item-parent-id' => $shop_id,
                    ) );
                }
            }
        }

        // About
        $about_page = get_page_by_title( 'About' );
        if ( $about_page ) {
            wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'     => 'About',
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $about_page->ID,
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ) );
        }

        // Contact
        $contact_page = get_page_by_title( 'Contact' );
        if ( $contact_page ) {
            wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'     => 'Contact',
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $contact_page->ID,
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ) );
        }

        // FAQ
        $faq_page = get_page_by_title( 'FAQ' );
        if ( $faq_page ) {
            wp_update_nav_menu_item( $menu_id, 0, array(
                'menu-item-title'     => 'FAQ',
                'menu-item-object'    => 'page',
                'menu-item-object-id' => $faq_page->ID,
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ) );
        }

        // Set as primary menu
        $locations = get_theme_mod( 'nav_menu_locations' );
        $locations['primary'] = $menu_id;
        $locations['mobile']  = $menu_id;
        set_theme_mod( 'nav_menu_locations', $locations );
    }
}

/**
 * Auto-activate theme and configure WooCommerce on plugin activation
 */
function natureveda_setup_activate() {
    // Set the homepage to use the front page
    update_option( 'show_on_front', 'page' );

    // Create a front page if it doesn't exist
    $front = get_page_by_title( 'Home' );
    if ( ! $front ) {
        $front_id = wp_insert_post( array(
            'post_title'   => 'Home',
            'post_content' => '',
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ) );
        update_option( 'page_on_front', $front_id );
    } else {
        update_option( 'page_on_front', $front->ID );
    }

    // Create blog page
    $blog = get_page_by_title( 'Blog' );
    if ( ! $blog ) {
        $blog_id = wp_insert_post( array(
            'post_title'   => 'Blog',
            'post_content' => '',
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ) );
        update_option( 'page_for_posts', $blog_id );
    } else {
        update_option( 'page_for_posts', $blog->ID );
    }
}
register_activation_hook( __FILE__, 'natureveda_setup_activate' );
