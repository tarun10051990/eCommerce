<?php
/**
 * Page Template
 *
 * @package NatureVeda
 */

get_header();
?>

<main class="site-main">
    <div class="page-banner">
        <div class="container">
            <h1 class="page-title"><?php the_title(); ?></h1>
            <nav class="breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'natureveda' ); ?></a>
                <span class="separator">/</span>
                <span class="current"><?php the_title(); ?></span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="page-content section-padding">
            <?php
            while ( have_posts() ) :
                the_post();
                the_content();
            endwhile;
            ?>
        </div>
    </div>
</main>

<?php
get_footer();
