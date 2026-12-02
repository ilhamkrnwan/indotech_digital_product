<?php
/**
 * Ads Conversion Tracking (Meta Pixel, TikTok Pixel, GTM)
 *
 * @package DigitalProdukCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DP_Core_Ads_Tracking {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_menu' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'wp_head', [ $this, 'render_head_pixels' ], 5 );
        add_action( 'wp_body_open', [ $this, 'render_gtm_noscript' ], 5 );
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_tracking_bridge' ], 15 );
    }

    public function add_menu() {
        add_submenu_page(
            'edit.php?post_type=digital_product',
            'Tracking & Ads Pixel',
            'Tracking & Ads',
            'manage_options',
            'dp-ads-tracking',
            [ $this, 'render_settings_page' ]
        );
    }

    public function register_settings() {
        register_setting( 'dp_tracking_group', 'dp_meta_pixel_id', [ 'sanitize_callback' => 'sanitize_text_field' ] );
        register_setting( 'dp_tracking_group', 'dp_tiktok_pixel_id', [ 'sanitize_callback' => 'sanitize_text_field' ] );
        register_setting( 'dp_tracking_group', 'dp_gtm_id', [ 'sanitize_callback' => 'sanitize_text_field' ] );
    }

    public function render_settings_page() {
        ?>
        <div class="wrap" style="max-width: 780px;">
            <h1>Pengaturan Tracking &amp; Pixel Iklan</h1>
            <p>Konfigurasikan ID tracking agar halaman Landing Page (seperti <code>/hrd</code>), form Checkout, dan konfirmasi pembayaran di <code>/thank-you</code> otomatis menembakkan event konversi (<code>ViewContent</code>, <code>InitiateCheckout</code>, dan <code>Purchase</code>).</p>

            <form method="post" action="options.php" style="background: #fff; padding: 24px; border-radius: 8px; border: 1px solid #ccd0d4; margin-top: 16px;">
                <?php settings_fields( 'dp_tracking_group' ); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="dp_meta_pixel_id">Meta (Facebook) Pixel ID</label></th>
                        <td>
                            <input type="text" name="dp_meta_pixel_id" id="dp_meta_pixel_id" value="<?php echo esc_attr( get_option( 'dp_meta_pixel_id', '' ) ); ?>" class="regular-text" placeholder="123456789012345" />
                            <p class="description">Hanya angka ID Pixel Meta Ads Anda.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="dp_tiktok_pixel_id">TikTok Pixel ID</label></th>
                        <td>
                            <input type="text" name="dp_tiktok_pixel_id" id="dp_tiktok_pixel_id" value="<?php echo esc_attr( get_option( 'dp_tiktok_pixel_id', '' ) ); ?>" class="regular-text" placeholder="CXXXXXXXXXXXXXXX" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="dp_gtm_id">Google Tag Manager ID</label></th>
                        <td>
                            <input type="text" name="dp_gtm_id" id="dp_gtm_id" value="<?php echo esc_attr( get_option( 'dp_gtm_id', '' ) ); ?>" class="regular-text" placeholder="GTM-XXXXXXX" />
                            <p class="description">Opsional. Event juga dipush ke <code>window.dataLayer</code>.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button( 'Simpan Pengaturan Tracking' ); ?>
            </form>
        </div>
        <?php
    }

    public function render_head_pixels() {
        if ( is_admin() || $this->is_private_checkout() ) {
            return;
        }

        $meta_id   = preg_replace( '/[^0-9]/', '', (string) get_option( 'dp_meta_pixel_id', '' ) );
        $tiktok_id = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) get_option( 'dp_tiktok_pixel_id', '' ) );
        $gtm_id    = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) get_option( 'dp_gtm_id', '' ) );

        if ( $gtm_id ) : ?>
            <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?php echo esc_js( $gtm_id ); ?>');</script>
        <?php endif;

        if ( $meta_id ) : ?>
            <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?php echo esc_js( $meta_id ); ?>');fbq('track','PageView');</script>
        <?php endif;

        if ( $tiktok_id ) : ?>
            <script>!function(w,d,t){w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"];ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e};ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{};ttq._i[e]=[];ttq._i[e]._u=i;ttq._t=ttq._t||{};ttq._t[e]=+new Date;ttq._o=ttq._o||{};ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript";o.async=!0;o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};ttq.load('<?php echo esc_js( $tiktok_id ); ?>');ttq.page();}(window,document,'ttq');</script>
        <?php endif;
    }

    public function render_gtm_noscript() {
        if ( $this->is_private_checkout() ) {
            return;
        }
        $gtm_id = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) get_option( 'dp_gtm_id', '' ) );
        if ( $gtm_id ) {
            echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr( $gtm_id ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
        }
    }

    private function is_private_checkout() {
        return is_page( [ 'checkout', 'thank-you' ] )
            || is_page_template( [ 'page-checkout', 'page-thank-you' ] )
            || isset( $_GET['order_id'], $_GET['token'] )
            || ( is_singular() && has_block( 'digitalproduk/checkout-form', get_queried_object_id() ) );
    }

    public function enqueue_tracking_bridge() {
        wp_register_script( 'dp-tracking-bridge', '', [], DP_CORE_VERSION, true );
        wp_enqueue_script( 'dp-tracking-bridge' );

        $js = <<<'JS'
window.dpTrackEvent = function(eventName, payload) {
    payload = payload || {};
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push(Object.assign({ event: eventName }, payload));

    if (typeof window.fbq === 'function') {
        var fbParams = {};
        if (payload.content_name) fbParams.content_name = payload.content_name;
        if (payload.content_ids) fbParams.content_ids = payload.content_ids;
        if (payload.value) fbParams.value = Number(payload.value);
        fbParams.currency = payload.currency || 'IDR';
        fbParams.content_type = 'product';
        window.fbq('track', eventName, fbParams);
    }

    if (typeof window.ttq === 'object' && typeof window.ttq.track === 'function') {
        var ttMap = {
            ViewContent: 'ViewContent',
            InitiateCheckout: 'InitiateCheckout',
            Purchase: 'CompletePayment'
        };
        window.ttq.track(ttMap[eventName] || eventName, {
            content_id: Array.isArray(payload.content_ids) ? String(payload.content_ids[0] || '') : '',
            content_name: payload.content_name || '',
            value: payload.value ? Number(payload.value) : 0,
            currency: payload.currency || 'IDR'
        });
    }

    document.dispatchEvent(new CustomEvent('digitalproduk:' + eventName, { detail: payload }));
};

document.addEventListener('click', function(e) {
    var trigger = e.target.closest('[data-dp-track]');
    if (!trigger) return;
    var evt = trigger.getAttribute('data-dp-track');
    var name = trigger.getAttribute('data-dp-name') || '';
    var id = trigger.getAttribute('data-dp-id') || '';
    var val = trigger.getAttribute('data-dp-value') || 0;
    window.dpTrackEvent(evt, {
        content_ids: id ? [String(id)] : [],
        content_name: name,
        value: Number(val),
        currency: 'IDR'
    });
});
JS;
        wp_add_inline_script( 'dp-tracking-bridge', $js );
    }
}
