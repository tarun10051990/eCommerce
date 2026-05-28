<?php
/**
 * Template Tags
 *
 * @package NatureVeda
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Display posted on date
 */
function natureveda_posted_on() {
    $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
    printf(
        '<span class="posted-on"><i class="far fa-calendar"></i> %s</span>',
        sprintf(
            $time_string,
            esc_attr( get_the_date( DATE_W3C ) ),
            esc_html( get_the_date() )
        )
    );
}

/**
 * Display posted by author
 */
function natureveda_posted_by() {
    printf(
        '<span class="byline"><i class="far fa-user"></i> %s</span>',
        '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
    );
}

/**
 * Display star rating
 */
function natureveda_star_rating( $rating = 5 ) {
    $full_stars = floor( $rating );
    $half_star  = ( $rating - $full_stars ) >= 0.5;
    $empty_stars = 5 - $full_stars - ( $half_star ? 1 : 0 );

    $output = '<div class="stars">';
    for ( $i = 0; $i < $full_stars; $i++ ) {
        $output .= '<i class="fas fa-star"></i>';
    }
    if ( $half_star ) {
        $output .= '<i class="fas fa-star-half-alt"></i>';
    }
    for ( $i = 0; $i < $empty_stars; $i++ ) {
        $output .= '<i class="far fa-star"></i>';
    }
    $output .= '</div>';

    echo $output;
}

/**
 * Display breadcrumb
 */
function natureveda_breadcrumb() {
    if ( class_exists( 'WooCommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() ) ) {
        woocommerce_breadcrumb();
        return;
    }

    echo '<nav class="breadcrumb">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'natureveda' ) . '</a>';

    if ( is_single() ) {
        echo '<span class="separator">/</span>';
        the_category( ', ' );
        echo '<span class="separator">/</span>';
        echo '<span class="current">' . get_the_title() . '</span>';
    } elseif ( is_page() ) {
        echo '<span class="separator">/</span>';
        echo '<span class="current">' . get_the_title() . '</span>';
    } elseif ( is_archive() ) {
        echo '<span class="separator">/</span>';
        echo '<span class="current">' . get_the_archive_title() . '</span>';
    }

    echo '</nav>';
}
