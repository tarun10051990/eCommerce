<?php
/**
 * Main Index Template
 *
 * @package NatureVeda
 */

get_header();
?>

<main class="site-main">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">
                <?php
                if ( is_home() && ! is_front_page() ) {
                    single_post_title();
                } elseif ( is_archive() ) {
                    the_archive_title();
                } elseif ( is_search() ) {
                    printf( esc_html__( 'Search Results for: %s', 'natureveda' ), '<span>' . get_search_query() . '</span>' );
                } else {
                    esc_html_e( 'Latest Posts', 'natureveda' );
                }
                ?>
            </h1>
        </div>

        <?php if ( have_posts() ) : ?>
            <div class="posts-grid">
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
                            <div class="post-meta">
                                <span class="post-date"><i class="far fa-calendar"></i> <?php echo get_the_date(); ?></span>
                                <span class="post-author"><i class="far fa-user"></i> <?php the_author(); ?></span>
                            </div>
                            <h2 class="post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p class="post-excerpt"><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>" class="read-more"><?php esc_html_e( 'Read More', 'natureveda' ); ?> <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>

            <div class="pagination">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '<i class="fas fa-chevron-left"></i>',
                    'next_text' => '<i class="fas fa-chevron-right"></i>',
                ) );
                ?>
            </div>
        <?php else : ?>
            <div class="no-results">
                <h2><?php esc_html_e( 'Nothing Found', 'natureveda' ); ?></h2>
                <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for.', 'natureveda' ); ?></p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
