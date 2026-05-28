<?php
/**
 * Single Post Template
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
                <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'natureveda' ); ?></a>
                <span class="separator">/</span>
                <span class="current"><?php the_title(); ?></span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="single-content section-padding">
            <?php
            while ( have_posts() ) :
                the_post();
            ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <div class="post-meta">
                        <span class="post-date"><i class="far fa-calendar"></i> <?php echo get_the_date(); ?></span>
                        <span class="post-author"><i class="far fa-user"></i> <?php the_author(); ?></span>
                        <span class="post-categories"><i class="far fa-folder"></i> <?php the_category( ', ' ); ?></span>
                    </div>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-featured-image">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>

                    <div class="post-tags">
                        <?php the_tags( '<span class="tags-label">Tags: </span>', ', ' ); ?>
                    </div>

                    <nav class="post-navigation">
                        <div class="nav-previous"><?php previous_post_link( '%link', '<i class="fas fa-arrow-left"></i> %title' ); ?></div>
                        <div class="nav-next"><?php next_post_link( '%link', '%title <i class="fas fa-arrow-right"></i>' ); ?></div>
                    </nav>
                </article>

                <?php
                if ( comments_open() || get_comments_number() ) {
                    comments_template();
                }
            endwhile;
            ?>
        </div>
    </div>
</main>

<?php
get_footer();
