<?php
/**
 * Shop by Concern Section
 *
 * @package NatureVeda
 */
?>

<section class="concerns-section section-padding bg-dark">
    <div class="container">
        <div class="section-header section-header-light">
            <span class="section-subtitle"><?php esc_html_e( 'Targeted Solutions', 'natureveda' ); ?></span>
            <h2 class="section-title"><?php esc_html_e( 'Shop by Concern', 'natureveda' ); ?></h2>
            <p class="section-description"><?php esc_html_e( 'Find the right natural remedy for your specific health and wellness needs.', 'natureveda' ); ?></p>
        </div>

        <div class="concerns-slider">
            <?php
            $concerns = array(
                array( 'name' => 'Joint Pain', 'icon' => 'fa-bone' ),
                array( 'name' => 'Skin Care', 'icon' => 'fa-hand-sparkles' ),
                array( 'name' => 'Hair Loss', 'icon' => 'fa-head-side' ),
                array( 'name' => 'Stress & Anxiety', 'icon' => 'fa-brain' ),
                array( 'name' => 'Weight Management', 'icon' => 'fa-weight' ),
                array( 'name' => 'Immunity', 'icon' => 'fa-shield-virus' ),
                array( 'name' => 'Digestive Health', 'icon' => 'fa-stomach' ),
                array( 'name' => 'Sleep Issues', 'icon' => 'fa-moon' ),
                array( 'name' => 'Diabetes', 'icon' => 'fa-heartbeat' ),
                array( 'name' => 'Blood Pressure', 'icon' => 'fa-heart' ),
                array( 'name' => 'Cholesterol', 'icon' => 'fa-tint' ),
                array( 'name' => 'Migraine', 'icon' => 'fa-head-side-virus' ),
            );
            ?>
            <div class="concerns-track">
                <?php foreach ( $concerns as $concern ) : ?>
                    <a href="#" class="concern-card">
                        <div class="concern-icon">
                            <i class="fas <?php echo esc_attr( $concern['icon'] ); ?>"></i>
                        </div>
                        <span class="concern-name"><?php echo esc_html( $concern['name'] ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

            <div class="concerns-nav">
                <button class="concerns-prev" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
                <button class="concerns-next" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>
