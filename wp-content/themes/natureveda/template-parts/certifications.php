<?php
/**
 * Certifications Section
 *
 * @package NatureVeda
 */
?>

<section class="certifications-section section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-subtitle"><?php esc_html_e( 'Quality Assurance', 'natureveda' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Our Certifications', 'natureveda' ); ?></h2>
            <p class="section-description"><?php esc_html_e( 'Every product meets the highest standards of quality, safety, and authenticity.', 'natureveda' ); ?></p>
        </div>

        <div class="certifications-marquee">
            <div class="certifications-track">
                <?php
                $certs = array(
                    array( 'name' => 'ISO Certified', 'icon' => 'fa-certificate' ),
                    array( 'name' => 'GMP Certified', 'icon' => 'fa-check-circle' ),
                    array( 'name' => 'FDA Approved', 'icon' => 'fa-shield-alt' ),
                    array( 'name' => 'Cruelty-Free', 'icon' => 'fa-paw' ),
                    array( 'name' => 'Vegan Friendly', 'icon' => 'fa-leaf' ),
                    array( 'name' => 'Organic Certified', 'icon' => 'fa-seedling' ),
                    array( 'name' => 'FSSAI Certified', 'icon' => 'fa-utensils' ),
                    array( 'name' => 'CE Certified', 'icon' => 'fa-stamp' ),
                    array( 'name' => 'Allergy Tested', 'icon' => 'fa-microscope' ),
                    array( 'name' => 'Made Safe', 'icon' => 'fa-hand-holding-heart' ),
                    array( 'name' => 'Toxic-Free', 'icon' => 'fa-ban' ),
                    array( 'name' => 'Lab Tested', 'icon' => 'fa-flask' ),
                );
                // Duplicate for continuous scroll
                $all_certs = array_merge( $certs, $certs );
                foreach ( $all_certs as $cert ) :
                ?>
                    <div class="cert-badge">
                        <i class="fas <?php echo esc_attr( $cert['icon'] ); ?>"></i>
                        <span><?php echo esc_html( $cert['name'] ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
