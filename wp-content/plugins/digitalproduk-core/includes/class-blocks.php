<?php
/**
 * Register Custom Gutenberg Block Category and Block Types
 *
 * @package DigitalProdukCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DP_Core_Blocks {

    public function __construct() {
        add_filter( 'block_categories_all', [ $this, 'register_category' ] );
        add_action( 'init', [ $this, 'register_blocks' ] );
    }

    public function register_category( $categories ) {
        array_unshift( $categories, [
            'slug'  => 'digitalproduk',
            'title' => __( 'Digital Produk & Toko', 'digitalproduk-core' ),
        ] );
        return $categories;
    }

    public function register_blocks() {
        $blocks = [
            'product-grid',
            'product-gallery',
            'product-buy-card',
            'checkout-form',
            'order-status',
            'module-tabs',
        ];

        foreach ( $blocks as $block ) {
            $build_dir = DP_CORE_PATH . 'build/blocks/' . $block;
            if ( file_exists( $build_dir . '/block.json' ) ) {
                register_block_type( $build_dir );
            }
        }
    }
}
