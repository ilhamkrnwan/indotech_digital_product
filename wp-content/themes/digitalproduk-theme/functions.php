<?php
/**
 * Digital Produk Block Theme Bootstrap
 *
 * @package DigitalProduk
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'DIGITALPRODUK_VERSION', '2.0.1' );

require_once get_theme_file_path( '/inc/seo-and-icons.php' );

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

    wp_enqueue_style( 'digitalproduk-editorial-font', 'https://fonts.googleapis.com/css2?family=Manrope:wght@400..800&display=swap', [], null );
    $editorial_css = '/assets/css/hrd-editorial.css';
    // The public asset filter removes WordPress's ver parameter.
    $editorial_css_url = add_query_arg( 'rev', filemtime( get_theme_file_path( $editorial_css ) ), get_theme_file_uri( $editorial_css ) );
    wp_enqueue_style(
        'digitalproduk-hrd-editorial',
        $editorial_css_url,
        [ 'digitalproduk-style', 'digitalproduk-editorial-font' ],
        null
    );

    if ( ! digitalproduk_theme_is_hrd_landing() ) {
        wp_enqueue_style(
            'digitalproduk-storefront-home',
            get_theme_file_uri( '/assets/css/storefront-home.css' ),
            [ 'digitalproduk-hrd-editorial' ],
            filemtime( get_theme_file_path( '/assets/css/storefront-home.css' ) )
        );
    }
} );

add_action( 'wp_enqueue_scripts', function() {
    if ( '' === digitalproduk_theme_hrd_marketing_option() ) {
        return;
    }

    $stylesheet = '/assets/css/hrd-marketing.css';
    wp_enqueue_style(
        'digitalproduk-hrd-marketing',
        add_query_arg( 'rev', filemtime( get_theme_file_path( $stylesheet ) ), get_theme_file_uri( $stylesheet ) ),
        [ 'digitalproduk-hrd-editorial' ],
        null
    );

    if ( digitalproduk_theme_is_hrd_opsi_1() ) {
        $option_stylesheet = '/assets/css/hrd-opsi-1.css';
        wp_enqueue_style(
            'digitalproduk-hrd-opsi-1',
            add_query_arg( 'rev', filemtime( get_theme_file_path( $option_stylesheet ) ), get_theme_file_uri( $option_stylesheet ) ),
            [ 'digitalproduk-hrd-marketing' ],
            null
        );
    }
}, 20 );

add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'digitalproduk-header-modals',
        get_theme_file_uri( '/assets/js/header-modals.js' ),
        [],
        filemtime( get_theme_file_path( '/assets/js/header-modals.js' ) ),
        [ 'in_footer' => true, 'strategy' => 'defer' ]
    );

    wp_register_script(
        'digitalproduk-editorial-typing',
        get_theme_file_uri( '/assets/js/editorial-typing.js' ),
        [],
        filemtime( get_theme_file_path( '/assets/js/editorial-typing.js' ) ),
        [ 'in_footer' => true, 'strategy' => 'defer' ]
    );

    if ( is_front_page() ) {
        wp_enqueue_script(
            'digitalproduk-storefront-home',
            get_theme_file_uri( '/assets/js/storefront-home.js' ),
            [ 'digitalproduk-editorial-typing' ],
            filemtime( get_theme_file_path( '/assets/js/storefront-home.js' ) ),
            [ 'in_footer' => true, 'strategy' => 'defer' ]
        );
    }

    if ( digitalproduk_theme_is_hrd_landing() ) {
        $editorial_deps = [ 'digitalproduk-editorial-typing' ];
        if ( '' !== digitalproduk_theme_hrd_marketing_option() ) {
            // Versioned local assets keep scroll effects independent of third-party hosts.
            $gsap_dir = '/assets/js/vendor/gsap-3.15.1/';
            wp_register_script( 'digitalproduk-gsap', get_theme_file_uri( $gsap_dir . 'gsap.min.js' ), [], null, true );
            wp_register_script( 'digitalproduk-scroll-trigger', get_theme_file_uri( $gsap_dir . 'ScrollTrigger.min.js' ), [ 'digitalproduk-gsap' ], null, true );
            $editorial_deps[] = 'digitalproduk-scroll-trigger';
        }

        $editorial_js = '/assets/js/hrd-editorial.js';
        $editorial_js_url = add_query_arg( 'rev', filemtime( get_theme_file_path( $editorial_js ) ), get_theme_file_uri( $editorial_js ) );
        wp_enqueue_script(
            'digitalproduk-hrd-editorial',
            $editorial_js_url,
            $editorial_deps,
            null,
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

function digitalproduk_theme_hrd_landing_url() {
    $page = get_page_by_path( 'hrd', OBJECT, 'page' );
    return $page && 'publish' === $page->post_status ? get_permalink( $page ) : '';
}

function digitalproduk_theme_is_hrd_landing(): bool {
    return is_page_template( [ 'page-hrd-editorial', 'page-hrd-opsi-1' ] );
}

function digitalproduk_theme_is_hrd_opsi_1(): bool {
    return is_page_template( 'page-hrd-opsi-1' ) || 'opsi-1' === digitalproduk_theme_hrd_marketing_option();
}

function digitalproduk_theme_hrd_marketing_option(): string {
    if ( is_page_template( 'page-hrd-opsi-1' ) ) {
        return 'opsi-1';
    }

    if ( ! is_page_template( 'page-hrd-editorial' ) ) {
        return '';
    }

    return match ( get_queried_object()->post_name ?? '' ) {
        'hrd-2' => 'opsi-2',
        'hrd-3' => 'opsi-1',
        default => '',
    };
}

add_filter( 'body_class', function( array $classes ): array {
    $option = digitalproduk_theme_hrd_marketing_option();
    if ( '' !== $option ) {
        $classes[] = 'hrd-artwork-' . $option;
    }

    return $classes;
} );

function digitalproduk_theme_hrd_lynk_profile_url() {
    return 'https://lynk.id/indotech-berkah-abadi';
}

function digitalproduk_theme_hrd_lynk_product_url() {
    return digitalproduk_theme_hrd_lynk_profile_url() . '/wg40k31ng6j1';
}

add_filter( 'render_block_core/button', function( $content, $block ) {
    $classes = explode( ' ', $block['attrs']['className'] ?? '' );
    $is_offer_arrow = in_array( 'dp-offer-arrow', $classes, true );
    $is_option_hero = in_array( 'hrd3-cta-primary', $classes, true ) && digitalproduk_theme_is_hrd_opsi_1();
    if ( ! digitalproduk_theme_is_hrd_landing() || ( ! $is_offer_arrow && ! $is_option_hero ) ) {
        return $content;
    }

    // Keep the route consistent when a landing button is edited in Gutenberg.
    $tags = new WP_HTML_Tag_Processor( $content );
    if ( $tags->next_tag( [ 'tag_name' => 'A', 'class_name' => 'wp-block-button__link' ] ) ) {
        $tags->set_attribute( 'href', digitalproduk_theme_hrd_lynk_product_url() );
    }

    return $tags->get_updated_html();
}, 10, 2 );

add_action( 'template_redirect', function() {
    if ( is_preview() || ! is_singular( 'digital_product' ) || 'hrd-starterpack' !== get_queried_object()->post_name ) {
        return;
    }

    $landing_url = digitalproduk_theme_hrd_landing_url();
    if ( $landing_url && wp_safe_redirect( $landing_url, 302 ) ) {
        exit;
    }
} );

add_action( 'wp_head', function() {
    if ( is_page( [ 'checkout', 'thank-you' ] ) || is_page_template( [ 'page-checkout', 'page-thank-you' ] ) ) {
        echo '<meta name="referrer" content="no-referrer">' . "\n";
    }
}, 0 );

$digitalproduk_editorial_cover = static function( $cover, $product ) {
    return ( $product['slug'] ?? '' ) === 'hrd-starterpack'
        ? get_theme_file_uri( '/assets/images/hrd/previews/cover.webp' )
        : $cover;
};
add_filter( 'digitalproduk_checkout_product_cover', $digitalproduk_editorial_cover, 10, 2 );
add_filter( 'digitalproduk_catalog_product_cover', $digitalproduk_editorial_cover, 10, 2 );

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
