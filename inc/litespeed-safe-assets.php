<?php
/**
 * Non-Destructive Core Web Vitals & Asset Optimization Helpers.
 *
 * Safely dequeues unused third-party icon packs while preserving essential
 * theme/Elementor libraries (Swiper, Isotope, Animate) so carousels and
 * off-canvas navigation never break.
 *
 * @package WP_Technical_SEO_Speed_Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Exclude above-the-fold LCP hero images from LiteSpeed Cache lazy loading.
 */
add_filter( 'litespeed_media_lazy_img_excludes', function ( $excludes ) {
    $lcp_assets = array(
        'hero-banner',
        'brand-logo',
    );
    return array_merge( $excludes, $lcp_assets );
} );

/**
 * Dequeue unused icon stylesheets safely on the front end.
 */
add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() ) {
        return;
    }

    $unused_icon_handles = array(
        'linea_arrows',
        'linea_basic',
        'linea_basic_2',
        'linea_ecommerce',
        'linea_music',
        'linea_software',
        'linea_weather',
        'ionicons',
        'font-awesome-4-shim',
    );

    foreach ( $unused_icon_handles as $handle ) {
        wp_dequeue_style( $handle );
        wp_deregister_style( $handle );
    }

    if ( ! is_single() ) {
        wp_dequeue_style( 'rank-math-related-posts-style' );
    }

    wp_dequeue_script( 'font-awesome-4-shim' );
}, 999 );
