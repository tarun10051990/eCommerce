<?php
/**
 * Sidebar Template
 *
 * @package NatureVeda
 */

if ( ! is_active_sidebar( 'shop-sidebar' ) ) {
    return;
}
?>

<aside class="sidebar shop-sidebar">
    <?php dynamic_sidebar( 'shop-sidebar' ); ?>
</aside>
