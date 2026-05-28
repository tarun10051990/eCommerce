<?php
/**
 * Comments Template
 *
 * @package NatureVeda
 */

if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area">
    <?php if ( have_comments() ) : ?>
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            printf(
                esc_html( _n( '%d Comment', '%d Comments', $comment_count, 'natureveda' ) ),
                absint( $comment_count )
            );
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'      => 'ol',
                'short_ping' => true,
                'avatar_size' => 50,
            ) );
            ?>
        </ol>

        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php
    comment_form( array(
        'class_form'    => 'comment-form',
        'title_reply'   => esc_html__( 'Leave a Comment', 'natureveda' ),
        'submit_button' => '<button type="submit" class="btn btn-primary">%4$s</button>',
    ) );
    ?>
</div>
