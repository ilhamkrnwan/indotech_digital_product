<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$query_id = $_GET['product_id'] ?? ( $_GET['id'] ?? '' );
$query_product_id = is_string( $query_id ) && ctype_digit( $query_id ) ? absint( $query_id ) : 0;
if ( ! $query_product_id && isset( $_GET['product'] ) && is_string( $_GET['product'] ) ) {
    $requested_product = get_page_by_path( sanitize_title( wp_unslash( $_GET['product'] ) ), OBJECT, 'digital_product' );
    $query_product_id = $requested_product && 'publish' === $requested_product->post_status ? $requested_product->ID : 0;
}
$block_product_id = absint( $attributes['productId'] ?? 0 );
$is_locked = ! empty( $attributes['lockProduct'] ) || ( $_GET['locked'] ?? '' ) === '1';
$selected_id = ( $is_locked && $block_product_id ) ? $block_product_id : ( $query_product_id ?: $block_product_id );

$query = [
    'post_type'   => 'digital_product',
    'post_status' => 'publish',
    'numberposts' => -1,
    'fields'      => 'ids',
];
if ( $is_locked && $selected_id ) {
    $query['post__in'] = [ $selected_id ];
}

$products = [];
$gateway_ready = class_exists( 'DPM_Midtrans_Client' ) && (bool) DPM_Midtrans_Client::get_server_key();
foreach ( $is_locked && ! $selected_id ? [] : get_posts( $query ) as $product_id ) {
    $data = digitalproduk_get_product_data( $product_id );
    if ( ! $data ) {
        continue;
    }
    $products[ $product_id ] = array_intersect_key( $data, array_flip( [
        'id', 'title', 'excerpt', 'orig_fmt', 'checkout_price', 'daily_offer', 'bonus_fmt', 'file_format', 'access_note', 'features', 'cover',
    ] ) );
    $products[ $product_id ]['category_name'] = html_entity_decode( $data['category_name'], ENT_QUOTES, 'UTF-8' );
    $products[ $product_id ]['price_fmt'] = $data['daily_offer'] ? $data['checkout_fmt'] : $data['price_fmt'];
    $products[ $product_id ]['monthly_fmt'] = $data['daily_offer'] ? $data['price_fmt'] : '';
    $daily_discount = $data['daily_offer'] ? max( 0, $data['sale_price'] - $data['checkout_price'] ) : 0;
    $price_savings  = max( 0, $data['price'] - $data['checkout_price'] );
    $total_savings  = $price_savings + max( 0, (int) $data['bonus_value'] );
    $products[ $product_id ]['daily_discount_fmt'] = $daily_discount > 0 ? '- ' . digitalproduk_price( $daily_discount ) : '';
    $products[ $product_id ]['savings_fmt'] = $total_savings > 0 ? digitalproduk_price( $total_savings ) : '';
    $products[ $product_id ]['title'] = html_entity_decode( $data['title'], ENT_QUOTES, 'UTF-8' );
    $products[ $product_id ]['cover'] = esc_url_raw( apply_filters( 'digitalproduk_checkout_product_cover', $data['cover'], $data ) );
    $products[ $product_id ]['ready'] = class_exists( 'DPM_Midtrans_Orders' )
        && DPM_Midtrans_Orders::has_fulfillment( $product_id )
        && $data['checkout_price'] > 0;
}

$product = $products[ $selected_id ] ?? null;
$has_daily_offer = in_array( true, array_column( $products, 'daily_offer' ), true );
$prefix  = wp_unique_id( 'dp-checkout-' );
$heading = $attributes['heading'] ?? __( 'Checkout Pembayaran', 'digitalproduk-core' );
$subheading = $attributes['subheading'] ?? __( 'Periksa pesanan dan isi data pembeli sebelum melanjutkan ke Midtrans.', 'digitalproduk-core' );
$wa_number = preg_replace( '/[^0-9]/', '', (string) ( $attributes['whatsAppNumber'] ?? '' ) );
if ( '6281234567890' === $wa_number ) {
    $wa_number = '';
}

$wrapper = get_block_wrapper_attributes( [
    'class'              => 'dp-checkout-block',
    'data-thank-you'     => home_url( '/thank-you/' ),
    'data-gateway-ready' => $gateway_ready ? 'true' : 'false',
] );
?>
<div <?php echo $wrapper; ?>>
    <script type="application/json" class="dp-checkout-products-json"><?php
        echo wp_json_encode( (object) $products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT );
    ?></script>

    <div class="dp-checkout-header">
        <h1 class="dp-checkout-title"><?php echo esc_html( $heading ); ?></h1>
        <p class="dp-checkout-subtitle"><?php echo esc_html( $subheading ); ?></p>
    </div>

    <div class="dp-checkout-grid">
        <section class="dp-checkout-card dp-order-summary" aria-labelledby="<?php echo esc_attr( $prefix . '-summary' ); ?>">
            <h2 id="<?php echo esc_attr( $prefix . '-summary' ); ?>"><?php esc_html_e( 'Ringkasan pesanan', 'digitalproduk-core' ); ?></h2>

            <?php if ( ! $is_locked && $products ) : ?>
                <div class="dp-form-group">
                    <label for="<?php echo esc_attr( $prefix . '-product' ); ?>" class="dp-form-label"><?php esc_html_e( 'Produk digital', 'digitalproduk-core' ); ?></label>
                    <select id="<?php echo esc_attr( $prefix . '-product' ); ?>" class="dp-form-control dp-checkout-selector" required>
                        <option value="" disabled <?php selected( ! $product ); ?>><?php esc_html_e( 'Pilih produk', 'digitalproduk-core' ); ?></option>
                        <?php foreach ( $products as $option ) : ?>
                            <option value="<?php echo esc_attr( $option['id'] ); ?>" <?php selected( $selected_id, $option['id'] ); ?>>
                                <?php echo esc_html( $option['title'] . ' — ' . $option['price_fmt'] ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <p class="dp-summary-placeholder" <?php echo $product ? 'hidden' : ''; ?>>
                <?php echo esc_html( $is_locked || ! $products
                    ? __( 'Produk ini tidak tersedia. Kembali ke katalog untuk melihat produk lainnya.', 'digitalproduk-core' )
                    : __( 'Pilih produk untuk melihat harga dan format file.', 'digitalproduk-core' ) ); ?>
            </p>

            <div class="dp-summary-card" <?php echo $product ? '' : 'hidden'; ?>>
                <img class="dp-summary-img" <?php if ( ! empty( $product['cover'] ) ) : ?>
                    src="<?php echo esc_url( $product['cover'] ); ?>"
                <?php else : ?>
                    hidden
                <?php endif; ?> alt="" width="80" height="68">
                <div class="dp-summary-head-copy">
                    <span class="dp-summary-category" <?php echo empty( $product['category_name'] ) ? 'hidden' : ''; ?>><?php echo esc_html( $product['category_name'] ?? '' ); ?></span>
                    <p class="dp-summary-title"><?php echo esc_html( $product['title'] ?? '' ); ?></p>
                    <p class="dp-summary-format"><?php echo esc_html( $product['file_format'] ?? '' ); ?></p>
                </div>
            </div>

            <p class="dp-summary-excerpt" <?php echo empty( $product['excerpt'] ) ? 'hidden' : ''; ?>><?php echo esc_html( $product['excerpt'] ?? '' ); ?></p>

            <div class="dp-summary-includes" <?php echo empty( $product['features'] ) ? 'hidden' : ''; ?>>
                <h3 class="dp-summary-section-label"><?php esc_html_e( 'Yang Anda dapatkan', 'digitalproduk-core' ); ?></h3>
                <ul class="dp-summary-features-list">
                    <?php foreach ( (array) ( $product['features'] ?? [] ) as $feat ) : ?>
                        <li>
                            <?php echo digitalproduk_get_icon( 'check', 'dp-summary-check', 15 ); ?>
                            <span><?php echo esc_html( $feat ); ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <dl class="dp-summary-breakdown" <?php echo $product ? '' : 'hidden'; ?>>
                <div class="dp-breakdown-row dp-summary-normal" <?php echo empty( $product['orig_fmt'] ) ? 'hidden' : ''; ?>>
                    <dt><?php esc_html_e( 'Harga normal', 'digitalproduk-core' ); ?></dt>
                    <dd><del class="dp-summary-orig"><?php echo esc_html( $product['orig_fmt'] ?? '' ); ?></del></dd>
                </div>
                <div class="dp-breakdown-row dp-summary-monthly" <?php echo empty( $product['monthly_fmt'] ) ? 'hidden' : ''; ?>>
                    <dt><?php esc_html_e( 'Promo bulan', 'digitalproduk-core' ); ?> <span data-dp-offer-month><?php echo esc_html( digitalproduk_offer_month() ); ?></span></dt>
                    <dd class="dp-summary-monthly-value"><?php echo esc_html( $product['monthly_fmt'] ?? '' ); ?></dd>
                </div>
                <div class="dp-breakdown-row dp-summary-daily-discount" <?php echo empty( $product['daily_discount_fmt'] ) ? 'hidden' : ''; ?>>
                    <dt><?php esc_html_e( 'Potongan checkout hari ini', 'digitalproduk-core' ); ?></dt>
                    <dd class="dp-summary-daily-discount-value"><?php echo esc_html( $product['daily_discount_fmt'] ?? '' ); ?></dd>
                </div>
                <div class="dp-breakdown-row dp-summary-bonus" <?php echo empty( $product['bonus_fmt'] ) ? 'hidden' : ''; ?>>
                    <dt><?php esc_html_e( 'Bonus gratis', 'digitalproduk-core' ); ?></dt>
                    <dd><span><?php esc_html_e( 'Senilai', 'digitalproduk-core' ); ?></span> <span class="dp-summary-bonus-value"><?php echo esc_html( $product['bonus_fmt'] ?? '' ); ?></span></dd>
                </div>
                <div class="dp-breakdown-total-row">
                    <div>
                        <dt><?php esc_html_e( 'Total pembayaran', 'digitalproduk-core' ); ?></dt>
                        <span class="dp-summary-savings" <?php echo empty( $product['savings_fmt'] ) ? 'hidden' : ''; ?>><?php esc_html_e( 'Hemat', 'digitalproduk-core' ); ?> <strong class="dp-summary-savings-value"><?php echo esc_html( $product['savings_fmt'] ?? '' ); ?></strong></span>
                    </div>
                    <dd class="dp-breakdown-total"><?php echo esc_html( $product['price_fmt'] ?? '' ); ?></dd>
                </div>
            </dl>
            <?php if ( $has_daily_offer ) : ?>
                <div class="dp-summary-clock" <?php echo empty( $product['daily_offer'] ) ? 'hidden' : ''; ?>>
                    <span class="dp-summary-clock-label"><?php esc_html_e( 'Batas promo harian (reset 00.00 WIB)', 'digitalproduk-core' ); ?></span>
                    <?php digitalproduk_render_offer_clock(); ?>
                </div>
            <?php endif; ?>

            <div class="dp-summary-delivery" <?php echo $product ? '' : 'hidden'; ?>>
                <h3 class="dp-summary-section-label"><?php esc_html_e( 'Rincian akses & pembayaran', 'digitalproduk-core' ); ?></h3>
                <ul class="dp-summary-delivery-list">
                    <li>
                        <?php echo digitalproduk_get_icon( 'download', 'dp-summary-meta-ico', 15 ); ?>
                        <span><?php esc_html_e( 'Akses file otomatis langsung terbuka setelah pembayaran terverifikasi.', 'digitalproduk-core' ); ?></span>
                    </li>
                    <li>
                        <?php echo digitalproduk_get_icon( 'shield-check', 'dp-summary-meta-ico', 15 ); ?>
                        <span><?php esc_html_e( 'Sekali bayar tanpa langganan, boleh untuk tim internal & proyek klien.', 'digitalproduk-core' ); ?></span>
                    </li>
                    <li>
                        <?php echo digitalproduk_get_icon( 'package', 'dp-summary-meta-ico', 15 ); ?>
                        <span><?php esc_html_e( 'Mendukung QRIS (GoPay, OVO, ShopeePay, DANA) & Virtual Account.', 'digitalproduk-core' ); ?></span>
                    </li>
                </ul>
                <p class="dp-summary-access-note" <?php echo empty( $product['access_note'] ) ? 'hidden' : ''; ?>><?php echo esc_html( $product['access_note'] ?? '' ); ?></p>
            </div>
        </section>

        <section class="dp-checkout-card" aria-labelledby="<?php echo esc_attr( $prefix . '-buyer' ); ?>">
            <h2 id="<?php echo esc_attr( $prefix . '-buyer' ); ?>"><?php esc_html_e( 'Data pembeli', 'digitalproduk-core' ); ?></h2>
            <form class="dp-checkout-form" method="post">
                <input type="hidden" name="product_id" value="<?php echo esc_attr( $product['id'] ?? '' ); ?>">
                <fieldset <?php echo $gateway_ready && ! empty( $product['ready'] ) ? '' : 'disabled'; ?>>
                    <div class="dp-form-group">
                        <label for="<?php echo esc_attr( $prefix . '-name' ); ?>" class="dp-form-label"><?php esc_html_e( 'Nama lengkap', 'digitalproduk-core' ); ?></label>
                        <input class="dp-form-control" id="<?php echo esc_attr( $prefix . '-name' ); ?>" type="text" name="name" autocomplete="name" required maxlength="100">
                    </div>
                    <div class="dp-form-group">
                        <label for="<?php echo esc_attr( $prefix . '-email' ); ?>" class="dp-form-label"><?php esc_html_e( 'Email aktif', 'digitalproduk-core' ); ?></label>
                        <input class="dp-form-control" id="<?php echo esc_attr( $prefix . '-email' ); ?>" type="email" name="email" autocomplete="email" required maxlength="254">
                    </div>
                    <div class="dp-form-group">
                        <label for="<?php echo esc_attr( $prefix . '-phone' ); ?>" class="dp-form-label"><?php esc_html_e( 'Nomor WhatsApp (opsional)', 'digitalproduk-core' ); ?></label>
                        <input class="dp-form-control" id="<?php echo esc_attr( $prefix . '-phone' ); ?>" type="tel" name="phone" autocomplete="tel" maxlength="30">
                    </div>
                </fieldset>

                <p class="dp-checkout-notice" role="status" <?php echo $gateway_ready && ( ! $product || ! empty( $product['ready'] ) ) ? 'hidden' : ''; ?>>
                    <?php
                    if ( ! $gateway_ready ) {
                        esc_html_e( 'Pembayaran sedang tidak tersedia. Coba lagi nanti.', 'digitalproduk-core' );
                    } elseif ( $product && empty( $product['ready'] ) ) {
                        esc_html_e( 'Produk belum bisa dibeli. File unduhan atau harga sedang disiapkan.', 'digitalproduk-core' );
                    }
                    ?>
                </p>

                <button type="submit" class="dp-checkout-submit" disabled>
                    <?php echo digitalproduk_get_icon( 'lock', '', 16 ); ?>
                    <span><?php esc_html_e( 'Lanjut ke pembayaran', 'digitalproduk-core' ); ?></span>
                </button>
                <noscript><p><?php esc_html_e( 'Aktifkan JavaScript untuk melanjutkan pembayaran.', 'digitalproduk-core' ); ?></p></noscript>

                <p class="dp-checkout-instructions"><?php esc_html_e( 'Pilih metode pembayaran di Midtrans. Simpan tautan pesanan untuk mengecek status dan mengunduh file setelah pembayaran terverifikasi.', 'digitalproduk-core' ); ?></p>

                <div class="dp-checkout-actions" hidden>
                    <a target="_blank" rel="noopener noreferrer" class="dp-checkout-fallback" hidden><?php esc_html_e( 'Buka pembayaran Midtrans', 'digitalproduk-core' ); ?></a>
                    <a class="dp-checkout-status"><?php esc_html_e( 'Buka tautan pesanan', 'digitalproduk-core' ); ?></a>
                </div>
            </form>

            <?php if ( $wa_number ) : ?>
                <p class="dp-checkout-help"><a href="<?php echo esc_url( 'https://wa.me/' . $wa_number ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Bantuan via WhatsApp', 'digitalproduk-core' ); ?></a></p>
            <?php endif; ?>
            <p class="dp-checkout-help"><a href="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>"><?php esc_html_e( 'Sudah punya tautan pesanan?', 'digitalproduk-core' ); ?></a></p>
        </section>
    </div>
</div>
