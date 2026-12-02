<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$order_id  = isset( $_GET['order_id'] ) && is_string( $_GET['order_id'] ) ? sanitize_text_field( wp_unslash( $_GET['order_id'] ) ) : '';
$token     = isset( $_GET['token'] ) && is_string( $_GET['token'] ) ? sanitize_text_field( wp_unslash( $_GET['token'] ) ) : '';
$wa_number = preg_replace( '/[^0-9]/', '', (string) ( $attributes['whatsAppNumber'] ?? '6281234567890' ) );
if ( '6281234567890' === $wa_number ) {
    $wa_number = '';
}

$order_found         = false;
$token_valid         = false;
$product_id          = 0;
$product_title       = 'Produk Digital';
$customer_name       = 'Pelanggan';
$payment_status      = 'pending';
$amount              = 0;
$secure_download_url = '';
$file_format         = 'ZIP / Google Drive';
$access_note         = '';
$cover_img           = '';
$payment_url         = '';

if ( $order_id && $token && strlen( $order_id ) <= 64 && strlen( $token ) <= 128 && ! is_admin() ) {
    $orders = get_posts( [
        'post_type'      => 'product_order',
        'meta_key'       => '_order_id',
        'meta_value'     => $order_id,
        'posts_per_page' => 1,
        'post_status'    => 'any',
    ] );

    if ( ! empty( $orders ) ) {
        $order_post_id = $orders[0]->ID;
        $saved_token   = (string) get_post_meta( $order_post_id, '_download_token', true );
        $order_found   = true;
        $token_valid   = '' !== $saved_token && hash_equals( $saved_token, $token );

        if ( $token_valid ) {
            $product_id     = (int) get_post_meta( $order_post_id, '_product_id', true );
            $product_title  = get_post_meta( $order_post_id, '_product_title', true ) ?: ( $product_id ? get_the_title( $product_id ) : 'Produk Digital' );
            $customer_name  = get_post_meta( $order_post_id, '_customer_name', true ) ?: 'Pelanggan';
            $payment_status = get_post_meta( $order_post_id, '_payment_status', true ) ?: 'pending';
            $amount         = (int) get_post_meta( $order_post_id, '_amount', true );
            $payment_url    = class_exists( 'DPM_Midtrans_Orders' )
                ? DPM_Midtrans_Orders::payment_url( get_post_meta( $order_post_id, '_snap_redirect_url', true ) )
                : '';

            // Server-to-Server Midtrans verification if still pending
            if ( $payment_status === 'pending' && class_exists( 'DPM_Midtrans_Client' ) ) {
                $status_data = DPM_Midtrans_Client::get_transaction_status( $order_id );
                if ( ! is_wp_error( $status_data ) ) {
                    $tx_status    = $status_data['transaction_status'] ?? '';
                    $fraud_status = $status_data['fraud_status'] ?? '';
                    $gross_amount = (int) round( (float) ( $status_data['gross_amount'] ?? 0 ) );

                    if ( $amount > 0 && $gross_amount === $amount && ( $tx_status === 'settlement' || ( $tx_status === 'capture' && $fraud_status === 'accept' ) ) ) {
                        $payment_status = 'success';
                        update_post_meta( $order_post_id, '_payment_status', 'success' );
                        update_post_meta( $order_post_id, '_midtrans_response', wp_json_encode( $status_data ) );
                        if ( ! get_post_meta( $order_post_id, '_paid_at', true ) ) {
                            update_post_meta( $order_post_id, '_paid_at', current_time( 'mysql' ) );
                        }
                    }
                }
            }

            if ( $product_id && get_post_meta( $product_id, '_download_url', true ) ) {
                $secure_download_url = home_url( '/?action=dpm_download&order_id=' . rawurlencode( $order_id ) . '&token=' . rawurlencode( $saved_token ?: $token ) );
                $file_format         = get_post_meta( $product_id, '_file_format', true ) ?: 'ZIP / Google Drive';
                $access_note         = get_post_meta( $product_id, '_access_note', true );
                $cover_img           = digitalproduk_get_product_cover( $product_id );
            }
        }
    }
}

$extra_attrs = [ 'class' => 'dp-order-status-block' ];
if ( $order_found && $token_valid && $payment_status === 'success' ) {
    $extra_attrs['data-purchase-order'] = $order_id;
    $extra_attrs['data-product-id']     = (string) $product_id;
    $extra_attrs['data-product-title']  = $product_title;
    $extra_attrs['data-amount']         = (string) $amount;
}
$wrapper_attributes = get_block_wrapper_attributes( $extra_attrs );
?>
<div <?php echo $wrapper_attributes; ?>>
    <?php if ( $order_found && $token_valid && $payment_status === 'success' ) : ?>
        <div class="dp-status-box">
            <div class="dp-status-badge is-success">
                <?php echo digitalproduk_get_icon( 'check-circle-2', '', 30 ); ?>
            </div>
            <h1 class="dp-status-title"><?php esc_html_e( 'Pembayaran Berhasil!', 'digitalproduk-core' ); ?></h1>
            <p class="dp-status-desc">
                <?php
                printf(
                    /* translators: 1: customer name, 2: order id */
                    esc_html__( 'Terima kasih, %1$s. Pesanan #%2$s telah terverifikasi otomatis.', 'digitalproduk-core' ),
                    esc_html( $customer_name ),
                    esc_html( $order_id )
                );
                ?>
            </p>

            <div class="dp-download-card">
                <div class="dp-download-meta">
                    <?php if ( $cover_img ) : ?>
                        <img src="<?php echo esc_url( $cover_img ); ?>" alt="<?php echo esc_attr( $product_title ); ?>" />
                    <?php endif; ?>
                    <div>
                        <h3><?php echo esc_html( $product_title ); ?></h3>
                        <p><?php echo esc_html( $file_format . ' • ' . digitalproduk_price( $amount ) ); ?></p>
                    </div>
                </div>

                <?php if ( $secure_download_url ) : ?>
                    <a href="<?php echo esc_url( $secure_download_url ); ?>" class="dp-status-btn is-primary">
                        <?php echo digitalproduk_get_icon( 'download', '', 16 ); ?>
                        <span><?php esc_html_e( 'Unduh file', 'digitalproduk-core' ); ?></span>
                    </a>
                <?php else : ?>
                    <p><?php esc_html_e( 'Pembayaran terverifikasi. File unduhan sedang disiapkan.', 'digitalproduk-core' ); ?></p>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $access_note ) ) : ?>
                <div class="dp-access-note">
                    <strong><?php esc_html_e( 'Catatan Penggunaan:', 'digitalproduk-core' ); ?></strong>
                    <span><?php echo nl2br( esc_html( $access_note ) ); ?></span>
                </div>
            <?php endif; ?>
        </div>

    <?php elseif ( ( $order_id || $token ) && ! $token_valid ) : ?>
        <div class="dp-status-box is-danger">
            <div class="dp-status-badge is-danger">
                <?php echo digitalproduk_get_icon( 'shield-alert', '', 30 ); ?>
            </div>
            <h1 class="dp-status-title"><?php esc_html_e( 'Tautan pesanan tidak valid', 'digitalproduk-core' ); ?></h1>
            <p class="dp-status-desc"><?php esc_html_e( 'Buka tautan lengkap dari checkout atau masukkan kembali nomor dan kode akses pesanan.', 'digitalproduk-core' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>" class="dp-status-btn is-primary"><?php esc_html_e( 'Cek pesanan', 'digitalproduk-core' ); ?></a>
        </div>

    <?php elseif ( $order_found && $payment_status === 'pending' ) : ?>
        <div class="dp-status-box">
            <div class="dp-status-badge is-pending">
                <?php echo digitalproduk_get_icon( 'clock', '', 30 ); ?>
            </div>
            <h1 class="dp-status-title"><?php esc_html_e( 'Menunggu Pembayaran', 'digitalproduk-core' ); ?></h1>
            <p class="dp-status-desc">
                <?php echo esc_html( sprintf( __( 'Pesanan #%s sedang menunggu konfirmasi pembayaran dari gateway.', 'digitalproduk-core' ), $order_id ) ); ?>
            </p>
            <div style="display:flex;gap:0.65rem;justify-content:center;flex-wrap:wrap;">
                <?php if ( $payment_url ) : ?>
                    <a href="<?php echo esc_url( $payment_url ); ?>" target="_blank" rel="noopener noreferrer" class="dp-status-btn is-primary"><?php esc_html_e( 'Lanjutkan pembayaran di Midtrans', 'digitalproduk-core' ); ?></a>
                <?php endif; ?>
                <a href="<?php echo esc_url( add_query_arg( [ 'order_id' => $order_id, 'token' => $token ], home_url( '/thank-you/' ) ) ); ?>" class="dp-status-btn is-secondary"><?php esc_html_e( 'Perbarui status', 'digitalproduk-core' ); ?></a>
            </div>
        </div>

    <?php elseif ( $token_valid ) : ?>
        <div class="dp-status-box">
            <h1 class="dp-status-title"><?php esc_html_e( 'Pembayaran belum berhasil', 'digitalproduk-core' ); ?></h1>
            <p class="dp-status-desc"><?php esc_html_e( 'Jika pembayaran sudah didebit, simpan tautan ini untuk pemeriksaan pesanan.', 'digitalproduk-core' ); ?></p>
        </div>
    <?php else : ?>
        <div class="dp-status-box">
            <h1 class="dp-status-title"><?php esc_html_e( 'Cek pesanan', 'digitalproduk-core' ); ?></h1>
            <p class="dp-status-desc"><?php esc_html_e( 'Buka tautan pesanan dari checkout atau isi nomor dan kode akses yang tercantum di tautan tersebut.', 'digitalproduk-core' ); ?></p>
            <form class="dp-order-lookup" action="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>" method="get">
                <label><?php esc_html_e( 'Nomor pesanan', 'digitalproduk-core' ); ?><input type="text" name="order_id" maxlength="64" required></label>
                <label><?php esc_html_e( 'Kode akses', 'digitalproduk-core' ); ?><input type="password" name="token" maxlength="128" autocomplete="off" required></label>
                <button type="submit" class="dp-status-btn is-primary"><?php esc_html_e( 'Periksa status', 'digitalproduk-core' ); ?></button>
            </form>
        </div>
    <?php endif; ?>

    <?php if ( $wa_number ) : ?>
        <div class="dp-status-help">
            <?php esc_html_e( 'Kendala download atau butuh bantuan?', 'digitalproduk-core' ); ?>
            <a href="<?php echo esc_url( 'https://wa.me/' . $wa_number . '?text=' . rawurlencode( 'Halo Admin, butuh bantuan order #' . $order_id ) ); ?>" target="_blank" rel="noopener">
                <?php esc_html_e( 'Hubungi WhatsApp', 'digitalproduk-core' ); ?>
            </a>
        </div>
    <?php endif; ?>
</div>
