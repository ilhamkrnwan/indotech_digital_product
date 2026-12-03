<?php
/**
 * Shared Domain & Presentation Helpers for Digital Produk
 *
 * @package DigitalProdukCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'digitalproduk_price' ) ) {
    /**
     * Format IDR currency string.
     */
    function digitalproduk_price( $amount ) {
        return 'Rp ' . number_format( (float) $amount, 0, ',', '.' );
    }
}

if ( ! function_exists( 'digitalproduk_format_download_url' ) ) {
    /**
     * Convert Google Drive share links into direct download URLs.
     */
    function digitalproduk_format_download_url( $raw_url ) {
        $raw_url = trim( (string) $raw_url );
        if ( empty( $raw_url ) ) {
            return '';
        }

        if ( preg_match( '/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/', $raw_url, $matches ) ) {
            return 'https://drive.google.com/uc?export=download&id=' . $matches[1];
        }

        return $raw_url;
    }
}

if ( ! function_exists( 'digitalproduk_get_icon' ) ) {
    /**
     * Render inline Lucide SVG icon (24x24 viewBox, 2px stroke).
     */
    function digitalproduk_get_icon( $name, $class = '', $size = 20 ) {
        $class_attr = $class
            ? ' class="lucide-icon lucide-' . esc_attr( $name ) . ' ' . esc_attr( $class ) . '"'
            : ' class="lucide-icon lucide-' . esc_attr( $name ) . '"';
        $size_val   = max( 12, (int) $size );

        $icons = [
            'arrow-left'     => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
            'arrow-right'    => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
            'check'          => '<polyline points="20 6 9 17 4 12"/>',
            'check-circle-2' => '<path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/><path d="m9 12 2 2 4-4"/>',
            'chevron-down'   => '<path d="m6 9 6 6 6-6"/>',
            'clock'          => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            'download'       => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/>',
            'lock'           => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
            'message-circle' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
            'package'        => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
            'search'         => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
            'shield-alert'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="M12 8v4"/><path d="M12 16h.01"/>',
            'shield-check'   => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"/><path d="m9 12 2 2 4-4"/>',
            'shopping-bag'   => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        ];

        $inner = $icons[ $name ] ?? $icons['package'];
        return sprintf(
            '<svg%s width="%d" height="%d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
            $class_attr,
            $size_val,
            $size_val,
            $inner
        );
    }
}

if ( ! function_exists( 'digitalproduk_get_product_slides' ) ) {
    /**
     * Retrieve preview slides/images for a Digital Product.
     */
    function digitalproduk_get_product_slides( $product_id ) {
        $slides    = [];
        $slug      = get_post_field( 'post_name', $product_id );
        $theme_dir = get_template_directory();
        $theme_uri = get_template_directory_uri();
        $prod_dir  = $theme_dir . '/assets/images/products/' . $slug;

        if ( $slug && is_dir( $prod_dir ) ) {
            $labels = [
                1 => [ 'title' => 'Tampilan Utama & Storefront Mockup', 'tag' => 'Cover' ],
                2 => [ 'title' => 'Dashboard & Realtime Metrics', 'tag' => 'Dashboard' ],
                3 => [ 'title' => 'Arsitektur, Komponen & Struktur File', 'tag' => 'Fitur' ],
                4 => [ 'title' => 'Bonus, Dokumentasi & Panduan', 'tag' => 'Bonus' ],
            ];

            for ( $i = 1; $i <= 4; $i++ ) {
                $file = $prod_dir . '/slide-' . $i . '.svg';
                if ( file_exists( $file ) ) {
                    $slides[] = [
                        'url'   => $theme_uri . '/assets/images/products/' . $slug . '/slide-' . $i . '.svg',
                        'title' => $labels[ $i ]['title'] ?? ( 'Preview ' . $i ),
                        'tag'   => $labels[ $i ]['tag'] ?? ( 'Slide ' . $i ),
                    ];
                }
            }
        }

        if ( has_post_thumbnail( $product_id ) ) {
            $thumb_url = get_the_post_thumbnail_url( $product_id, 'large' );
            if ( $thumb_url ) {
                array_unshift( $slides, [
                    'url'   => $thumb_url,
                    'title' => get_the_title( $product_id ),
                    'tag'   => 'Featured',
                ] );
            }
        }

        if ( empty( $slides ) && file_exists( $theme_dir . '/assets/images/hero-bundle.png' ) ) {
            $slides[] = [
                'url'   => $theme_uri . '/assets/images/hero-bundle.png',
                'title' => get_the_title( $product_id ),
                'tag'   => 'Mockup',
            ];
        }

        return $slides;
    }
}

if ( ! function_exists( 'digitalproduk_get_product_cover' ) ) {
    /**
     * Get primary cover image URL for a Digital Product.
     */
    function digitalproduk_get_product_cover( $product_id ) {
        if ( has_post_thumbnail( $product_id ) ) {
            $url = get_the_post_thumbnail_url( $product_id, 'large' );
            if ( $url ) {
                return $url;
            }
        }
        $slides = digitalproduk_get_product_slides( $product_id );
        return ! empty( $slides[0]['url'] ) ? $slides[0]['url'] : '';
    }
}

/**
 * Resolve catalog and checkout prices from product metadata in integer rupiah.
 */
function digitalproduk_get_product_prices( $product_id ) {
    $regular = max( 0, (int) get_post_meta( $product_id, '_price', true ) );
    $sale    = max( 0, (int) get_post_meta( $product_id, '_sale_price', true ) );
    $catalog = $sale ?: $regular;
    $daily   = (int) get_post_meta( $product_id, '_checkout_price', true );
    $has_daily_offer = $daily > 0 && $daily < $catalog;

    return [
        'regular'  => $regular,
        'catalog'  => $catalog,
        'checkout' => $has_daily_offer ? $daily : $catalog,
        'daily'    => $has_daily_offer,
        'bonus'    => $has_daily_offer ? max( 0, (int) get_post_meta( $product_id, '_checkout_bonus_value', true ) ) : 0,
    ];
}

function digitalproduk_offer_month() {
    $months = [ 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' ];
    $now = new DateTimeImmutable( 'now', new DateTimeZone( 'Asia/Jakarta' ) );
    return $months[ (int) $now->format( 'n' ) - 1 ];
}

function digitalproduk_render_offer_clock( $compact = false ) {
    $asset = 'assets/js/offer-clock.js';
    wp_enqueue_script( 'digitalproduk-offer-clock', DP_CORE_URL . $asset, [], filemtime( DP_CORE_PATH . $asset ), true );
    ?>
    <p class="<?php echo esc_attr( $compact ? 'dp-offer-clock dp-offer-clock--compact' : 'dp-offer-clock' ); ?>">
        <span class="screen-reader-text"><?php esc_html_e( 'Sisa waktu promo checkout', 'digitalproduk-core' ); ?></span>
        <time class="dp-offer-countdown" data-dp-offer-countdown role="timer" hidden></time>
    </p>
    <?php
}

if ( ! function_exists( 'digitalproduk_get_product_data' ) ) {
    /**
     * Normalized Digital Product payload for blocks and checkout.
     */
    function digitalproduk_get_product_data( $product_id ) {
        $post = get_post( $product_id );
        if ( ! $post || $post->post_type !== 'digital_product' ) {
            return null;
        }

        $pricing       = digitalproduk_get_product_prices( $post->ID );
        $price         = $pricing['regular'] ?: 199000;
        $sale_price    = $pricing['catalog'] ?: $price;
        $total_savings = max( 0, $price - $pricing['checkout'] ) + $pricing['bonus'];
        $file_format   = get_post_meta( $post->ID, '_file_format', true ) ?: 'ZIP / Google Drive';
        $features_meta = get_post_meta( $post->ID, '_features', true );

        if ( ! empty( $features_meta ) ) {
            $features = is_array( $features_meta ) ? $features_meta : explode( "\n", (string) $features_meta );
        } else {
            $features = [
                'Akses file langsung via Google Drive',
                'Lisensi komersial (bebas untuk proyek klien)',
                'Update versi gratis',
            ];
        }

        $features = array_values( array_filter( array_map( 'trim', (array) $features ) ) );
        $terms    = get_the_terms( $post->ID, 'product_category' );
        $term     = ( ! empty( $terms ) && ! is_wp_error( $terms ) ) ? $terms[0] : null;

        return [
            'id'            => $post->ID,
            'title'         => $post->post_title,
            'slug'          => $post->post_name,
            'permalink'     => get_permalink( $post->ID ),
            'excerpt'       => wp_trim_words( get_the_excerpt( $post ) ?: wp_strip_all_tags( $post->post_content ), 16 ),
            'price'         => $price,
            'sale_price'    => $sale_price,
            'price_fmt'     => digitalproduk_price( $sale_price ),
            'orig_fmt'      => ( $price > $sale_price ) ? digitalproduk_price( $price ) : '',
            'checkout_price'=> $pricing['checkout'],
            'checkout_fmt'  => digitalproduk_price( $pricing['checkout'] ),
            'daily_offer'   => $pricing['daily'],
            'bonus_value'   => $pricing['bonus'],
            'bonus_fmt'     => $pricing['bonus'] ? digitalproduk_price( $pricing['bonus'] ) : '',
            'savings_fmt'   => $total_savings > 0 ? digitalproduk_price( $total_savings ) : '',
            'file_format'   => $file_format,
            'access_note'   => trim( (string) get_post_meta( $post->ID, '_access_note', true ) ),
            'features'      => $features,
            'cover'         => digitalproduk_get_product_cover( $post->ID ),
            'category_name' => $term ? $term->name : 'Produk Digital',
            'category_slug' => $term ? $term->slug : 'general',
            'category_url'  => $term ? get_term_link( $term ) : get_post_type_archive_link( 'digital_product' ),
        ];
    }
}
