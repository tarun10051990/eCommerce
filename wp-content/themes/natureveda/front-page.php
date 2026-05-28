<?php
/**
 * Front Page Template
 *
 * @package NatureVeda
 */

get_header();
?>

<!-- Hero Section -->
<?php get_template_part( 'template-parts/hero' ); ?>

<!-- Featured Products -->
<?php get_template_part( 'template-parts/featured-products' ); ?>

<!-- Categories -->
<?php get_template_part( 'template-parts/categories' ); ?>

<!-- Why Choose Us / Values -->
<?php get_template_part( 'template-parts/values' ); ?>

<!-- Shop by Concern -->
<?php get_template_part( 'template-parts/concerns' ); ?>

<!-- Certifications -->
<?php get_template_part( 'template-parts/certifications' ); ?>

<!-- Testimonials -->
<?php get_template_part( 'template-parts/testimonials' ); ?>

<!-- About Banner -->
<?php get_template_part( 'template-parts/about-banner' ); ?>

<!-- Newsletter Section -->
<?php get_template_part( 'template-parts/newsletter' ); ?>

<?php
get_footer();
