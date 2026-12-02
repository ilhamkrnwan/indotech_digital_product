<?php
/**
 * Plugin Name: Digital Produk Core
 * Plugin URI: https://indotechnology.co.id/
 * Description: Custom Post Type produk digital, taksonomi, tracking iklan, dan Custom Gutenberg Blocks standar untuk storefront dan landing page.
 * Version: 2.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: Indotechnology
 * Text Domain: digitalproduk-core
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'DP_CORE_VERSION', '2.0.0' );
define( 'DP_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'DP_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once DP_CORE_PATH . 'includes/helpers.php';
require_once DP_CORE_PATH . 'includes/class-product-cpt.php';
require_once DP_CORE_PATH . 'includes/class-ads-tracking.php';
require_once DP_CORE_PATH . 'includes/class-blocks.php';

add_action( 'plugins_loaded', function() {
    new DP_Core_Product_CPT();
    new DP_Core_Ads_Tracking();
    new DP_Core_Blocks();
});

register_activation_hook( __FILE__, function() {
    $cpt = new DP_Core_Product_CPT();
    $cpt->register_cpt_and_taxonomy();
    flush_rewrite_rules();
});

register_deactivation_hook( __FILE__, function() {
    flush_rewrite_rules();
});
