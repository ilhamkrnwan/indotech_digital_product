<?php
/**
 * Digital Produk Block Theme Bootstrap
 *
 * @package DigitalProduk
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'DIGITALPRODUK_VERSION', '2.0.0' );

add_action( 'after_setup_theme', function() {
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'editor-styles' );
    add_theme_support( 'responsive-embeds' );
    add_editor_style( 'style.css' );
} );

add_action( 'enqueue_block_assets', function() {
    wp_enqueue_style(
        'digitalproduk-fonts',
        'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'digitalproduk-style',
        get_stylesheet_uri(),
        [ 'digitalproduk-fonts' ],
        filemtime( get_stylesheet_directory() . '/style.css' )
    );

    if ( is_admin() || is_page_template( [ 'page-hrd-editorial', 'page-checkout', 'page-thank-you' ] ) || is_page( [ 'checkout', 'thank-you' ] ) ) {
        wp_enqueue_style( 'digitalproduk-editorial-font', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400..800&display=swap', [], null );
        wp_enqueue_style(
            'digitalproduk-hrd-editorial',
            get_theme_file_uri( '/assets/css/hrd-editorial.css' ),
            [ 'digitalproduk-style', 'digitalproduk-editorial-font' ],
            filemtime( get_theme_file_path( '/assets/css/hrd-editorial.css' ) )
        );
    }
} );

add_action( 'wp_enqueue_scripts', function() {
    if ( is_page_template( 'page-hrd-editorial' ) ) {
        wp_enqueue_script(
            'digitalproduk-hrd-editorial',
            get_theme_file_uri( '/assets/js/hrd-editorial.js' ),
            [],
            filemtime( get_theme_file_path( '/assets/js/hrd-editorial.js' ) ),
            true
        );
    }
} );

add_action( 'template_redirect', function() {
    if ( is_page( [ 'checkout', 'thank-you' ] ) || is_page_template( [ 'page-checkout', 'page-thank-you' ] ) ) {
        nocache_headers();
        header( 'Referrer-Policy: no-referrer' );
    }
} );

add_action( 'wp_head', function() {
    if ( is_page( [ 'checkout', 'thank-you' ] ) || is_page_template( [ 'page-checkout', 'page-thank-you' ] ) ) {
        echo '<meta name="referrer" content="no-referrer">' . "\n";
    }
}, 0 );

add_filter( 'digitalproduk_checkout_product_cover', function( $cover, $product ) {
    return ( $product['slug'] ?? '' ) === 'hrd-starterpack'
        ? get_theme_file_uri( '/assets/images/hrd/hero-hrd-lineart.webp' )
        : $cover;
}, 10, 2 );

add_action( 'init', function() {
    if ( function_exists( 'register_block_pattern_category' ) ) {
        register_block_pattern_category( 'digitalproduk-storefront', [
            'label' => __( 'Indotechnology Storefront', 'digitalproduk' ),
        ] );
        register_block_pattern_category( 'digitalproduk-landing', [
            'label' => __( 'Landing Page Iklan', 'digitalproduk' ),
        ] );
    }

    if ( function_exists( 'register_block_style' ) ) {
        register_block_style( 'core/group', [
            'name'  => 'dp-card',
            'label' => __( 'Kartu Storefront', 'digitalproduk' ),
        ] );
        register_block_style( 'core/paragraph', [
            'name'  => 'dp-badge',
            'label' => __( 'Pill Badge', 'digitalproduk' ),
        ] );
    }
} );
