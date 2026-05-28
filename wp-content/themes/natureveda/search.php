<?php
/**
 * Search Results Template
 *
 * @package NatureVeda
 */

get_header();
?>

<main class="site-main">
    <div class="page-banner">
        <div class="container">
            <h1 class="page-title">
                <?php printf( esc_html__( 'Search Results for: %s', 'natureveda' ), '<span>' . get_search_query() . '</span>' ); ?>
            </h1>
        </div>
    </div>

    <div class="container">
        <?php if ( have_posts() ) : ?>
            <div class="posts-grid section-padding">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium_large' ); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        <div class="post-content">
                            <h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p class="post-excerpt"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="read-more"><?php esc_html_e( 'Read More', 'natureveda' ); ?> <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php the_posts_pagination(); ?>
            </div>
        <?php else : ?>
            <div class="no-results section-padding">
                <h2><?php esc_html_e( 'Nothing Found', 'natureveda' ); ?></h2>
                <p><?php esc_html_e( 'Sorry, nothing matched your search terms. Please try different keywords.', 'natureveda' ); ?></p>
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
