<?php
/**
 * Semantic H1 Hierarchy & Accessibility / Agentic AI Landmark Helpers.
 *
 * @package WP_Technical_SEO_Speed_Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Convert legacy <h3> entry titles to semantic <h1> when no <h1> exists.
 */
add_action( 'template_redirect', function () {
    if ( ( is_single() || is_page() || is_category() ) && ! is_front_page() ) {
        $cat_title = is_category() ? single_cat_title( '', false ) : '';

        ob_start( function ( $html ) use ( $cat_title ) {
            if ( is_single() ) {
                $html = preg_replace(
                    '/(<div[^>]*class="[^"]*entery-header-data[^"]*"[^>]*>[\s\S]*?)<h3(\s+class="entry-title"[^>]*)>([\s\S]*?)<\/h3>/i',
                    '$1<h1$2>$3</h1>',
                    $html,
                    1
                );
            } elseif ( is_page() && stripos( $html, '<h1' ) === false ) {
                $html = preg_replace(
                    '/(<article[^>]*class="[^"]*type-page[^"]*"[^>]*>[\s\S]*?)<h3(\s+class="entry-title"[^>]*)>([\s\S]*?)<\/h3>/i',
                    '$1<h1$2>$3</h1>',
                    $html,
                    1
                );
            } elseif ( is_category() && stripos( $html, '<h1' ) === false && ! empty( $cat_title ) ) {
                $header_box = '<div class="archive-cat-header"><h1 class="entry-title">' . esc_html( $cat_title ) . '</h1></div>';
                $html = preg_replace( '/(<div[^>]*class="[^"]*blog-content[^"]*"[^>]*>)/i', '$1' . $header_box, $html, 1 );
            }

            // Ensure empty anchor href="" attributes do not trigger crawler errors.
            $html = preg_replace( '/(<a\b[^>]*?)\bhref=["']\s*["']/i', '$1href="#"', $html );

            return $html;
        } );
    }
} );
