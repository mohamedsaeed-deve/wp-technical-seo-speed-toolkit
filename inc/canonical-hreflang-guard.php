<?php
/**
 * Canonical & Hreflang Guards for Rank Math SEO + Polylang Pro.
 *
 * Prevents paginated archive canonical loops and stops Polylang from outputting
 * hreflang attributes on noindex pages or untranslated single-language posts.
 *
 * @package WP_Technical_SEO_Speed_Toolkit
 * @author  Mohamed ElSaeed <info@mohamedelsaeed.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Fix paginated blog canonicals in multilingual /blog/ archives.
 */
add_filter( 'rank_math/frontend/canonical', function ( $canonical ) {
    if ( strpos( $canonical, '/en/blog/en/home' ) !== false ) {
        $canonical = str_replace( '/en/blog/en/home', '/en/blog', $canonical );
    }

    if ( is_home() && function_exists( 'pll_current_language' ) && 'en' === pll_current_language() ) {
        $paged = max( 1, (int) get_query_var( 'paged' ) );
        return $paged > 1
            ? home_url( '/en/blog/page/' . $paged . '/' )
            : home_url( '/en/blog/' );
    }

    return $canonical;
}, 99 );

/**
 * Strip rel="next" / rel="prev" from unpaginated custom post type archives.
 */
add_filter( 'rank_math/frontend/next_rel_link', function ( $link ) {
    return is_post_type_archive( 'portfolio' ) ? '' : $link;
}, 99 );

add_filter( 'rank_math/frontend/prev_rel_link', function ( $link ) {
    return is_post_type_archive( 'portfolio' ) ? '' : $link;
}, 99 );

/**
 * Enforce strict hreflang hygiene:
 * - Never output hreflang on 404 or noindex URLs.
 * - Never output self-reference-only hreflang when no translation exists.
 * - Automatically assign x-default to the English variant when available.
 */
add_filter( 'pll_rel_hreflang_attributes', function ( $hreflangs ) {
    if ( is_404() || ( is_post_type_archive( 'portfolio' ) && is_paged() ) ) {
        return array();
    }

    if ( class_exists( '\RankMath\Paper\Paper' ) ) {
        $robots = \RankMath\Paper\Paper::get()->get_robots();
        if ( is_array( $robots ) && in_array( 'noindex', $robots, true ) ) {
            return array();
        }
    }

    if ( count( $hreflangs ) < 2 ) {
        return array();
    }

    if ( ! empty( $hreflangs['en'] ) ) {
        $hreflangs['x-default'] = $hreflangs['en'];
    } elseif ( ! empty( $hreflangs['ar'] ) ) {
        $hreflangs['x-default'] = $hreflangs['ar'];
    }

    return $hreflangs;
}, 99 );
