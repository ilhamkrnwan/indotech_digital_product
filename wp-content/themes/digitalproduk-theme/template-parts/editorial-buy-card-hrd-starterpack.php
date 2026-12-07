<?php
/**
 * HRD offer panel. The editorial landing uses the Lynk.id product page for orders.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$product = $args['product'];
$uses_lynk = is_page_template( 'page-hrd-editorial' );
$cta_url = $uses_lynk ? digitalproduk_theme_hrd_lynk_product_url() : $args['cta_href'];
$cta_label = $uses_lynk ? __( 'Beli di Lynk.id', 'digitalproduk-theme' ) : $args['cta_label'];
$daily_offer = (bool) $args['daily_offer'];
$has_bonus = $daily_offer && $product['bonus_value'] > 0;
$has_original = (bool) $product['orig_fmt'];
$current_price = $daily_offer ? $product['checkout_price'] : $product['sale_price'];
$reference_price = $product['price'] > $current_price ? $product['price'] : ( $product['sale_price'] > $current_price ? $product['sale_price'] : 0 );
$discount_pct = $reference_price > 0 ? (int) round( ( ( $reference_price - $current_price ) / $reference_price ) * 100 ) : 0;
$previous_fmt = $daily_offer ? $product['price_fmt'] : $product['orig_fmt'];
$overview = get_theme_file_uri( '/assets/images/hrd/previews/ringkasan-paket.webp' );
$overview_preview = get_theme_file_uri( '/assets/images/hrd/previews/ringkasan-paket-480.webp' );
?>
<div <?php echo $args['wrapper_attributes']; ?>>
    <div class="hrd-offer-panel">
        <div class="hrd-offer-banner">
            <header class="hrd-offer-heading">
                <div class="hrd-offer-title">
                    <h3><?php echo esc_html( $args['editorial_title'] ); ?></h3>
                    <?php if ( $args['show_badge'] ) : ?>
                        <p><?php echo esc_html( $args['badge_text'] ); ?></p>
                    <?php endif; ?>
                </div>

                <?php if ( $daily_offer ) : ?>
                    <div class="hrd-offer-timer">
                        <?php echo digitalproduk_get_icon( 'clock', '', 20 ); ?>
                        <div>
                            <p><?php esc_html_e( 'Hingga tengah malam WIB', 'digitalproduk-theme' ); ?></p>
                            <?php digitalproduk_render_offer_clock( true ); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </header>

            <div class="hrd-offer-pricing">
                <dl class="hrd-offer-prices">
                    <?php if ( $has_original ) : ?>
                        <div class="hrd-offer-tier hrd-offer-tier--regular">
                            <dt><?php echo esc_html( $daily_offer ? __( 'Harga asli e-book', 'digitalproduk-theme' ) : __( 'Harga normal', 'digitalproduk-theme' ) ); ?></dt>
                            <dd>
                                <del class="hrd-offer-previous-price">
                                    <?php echo esc_html( $product['orig_fmt'] ); ?>
                                    <span class="hrd-offer-strike" aria-hidden="true"></span>
                                </del>
                            </dd>
                        </div>
                    <?php endif; ?>
                    <?php if ( $daily_offer ) : ?>
                        <div class="hrd-offer-tier hrd-offer-tier--monthly">
                            <dt><?php esc_html_e( 'Promo bulan', 'digitalproduk-theme' ); ?> <span data-dp-offer-month><?php echo esc_html( digitalproduk_offer_month() ); ?></span></dt>
                            <dd>
                                <del class="hrd-offer-previous-price">
                                    <?php echo esc_html( $product['price_fmt'] ); ?>
                                    <span class="hrd-offer-strike" aria-hidden="true"></span>
                                </del>
                            </dd>
                        </div>
                    <?php endif; ?>
                    <div class="hrd-offer-tier hrd-offer-tier--current">
                        <dt class="hrd-offer-tier-label">
                            <span><?php echo esc_html( $daily_offer ? __( 'Harga hari ini', 'digitalproduk-theme' ) : __( 'Harga paket', 'digitalproduk-theme' ) ); ?></span>
                            <?php if ( $discount_pct > 0 ) : ?>
                                <span class="hrd-offer-discount-pill"><?php printf( esc_html__( 'Hemat %d%%', 'digitalproduk-theme' ), $discount_pct ); ?></span>
                            <?php endif; ?>
                        </dt>
                        <dd>
                            <span class="hrd-offer-current-price"><?php echo esc_html( digitalproduk_price( $current_price ) ); ?></span>
                            <span class="hrd-offer-price-sheen" aria-hidden="true"></span>
                        </dd>
                    </div>
                </dl>
                <?php if ( $product['savings_fmt'] ) : ?>
                    <p class="hrd-offer-savings">
                        <strong><?php printf( esc_html__( 'Hemat %s', 'digitalproduk-theme' ), esc_html( $product['savings_fmt'] ) ); ?></strong>
                        <span>
                            <?php if ( $has_bonus ) : ?>
                                <?php printf( esc_html__( 'termasuk bonus senilai %s', 'digitalproduk-theme' ), esc_html( $product['bonus_fmt'] ) ); ?>
                            <?php else : ?>
                                <?php echo esc_html( $has_original ? __( 'dibanding harga asli', 'digitalproduk-theme' ) : __( 'dibanding promo bulanan', 'digitalproduk-theme' ) ); ?>
                            <?php endif; ?>
                        </span>
                    </p>
                <?php endif; ?>
            </div>

            <div class="hrd-offer-action">
                <a class="hrd-offer-checkout" href="<?php echo esc_url( $cta_url ); ?>">
                    <?php echo esc_html( $cta_label ); ?>
                    <?php echo digitalproduk_get_icon( 'arrow-right', '', 20 ); ?>
                </a>
                <?php if ( $uses_lynk ) : ?>
                    <p class="hrd-offer-checkout-note"><?php esc_html_e( 'Checkout aman via Lynk.id · Akses Google Drive otomatis dikirim ke email.', 'digitalproduk-theme' ); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="hrd-offer-inclusions">
            <figure class="hrd-offer-overview">
                <img src="<?php echo esc_url( $overview ); ?>"
                     srcset="<?php echo esc_url( $overview_preview ); ?> 480w, <?php echo esc_url( $overview ); ?> 1254w"
                     sizes="(min-width: 24rem) 18rem, 78vw" width="1254" height="1254"
                     loading="lazy" decoding="async"
                     alt="Ringkasan 3.100+ file HRD Starterpack, termasuk e-book HRD, prompt AI, formulir SDM, SOP, dan KPI.">
            </figure>

            <?php if ( $has_bonus ) : ?>
                <div class="hrd-offer-bonus-contents">
                    <div class="hrd-offer-bonus-head">
                        <h4><?php esc_html_e( 'Bonus pembelian hari ini', 'digitalproduk-theme' ); ?></h4>
                        <span class="hrd-offer-bonus-pill"><?php esc_html_e( 'Gratis', 'digitalproduk-theme' ); ?></span>
                    </div>
                    <strong><?php printf( esc_html__( 'Senilai %s', 'digitalproduk-theme' ), esc_html( $product['bonus_fmt'] ) ); ?></strong>
                    <?php if ( $args['bonus_description'] ) : ?>
                        <p><?php echo esc_html( $args['bonus_description'] ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <aside class="hrd-floating-checkout" aria-label="<?php esc_attr_e( 'Panel pembelian', 'digitalproduk-theme' ); ?>" hidden>
        <div class="hrd-floating-checkout-details">
            <span><?php echo esc_html( $args['editorial_title'] ); ?></span>
            <span class="hrd-floating-checkout-price">
                <strong><?php echo esc_html( digitalproduk_price( $current_price ) ); ?></strong>
                <?php if ( $previous_fmt ) : ?>
                    <del><?php echo esc_html( $previous_fmt ); ?></del>
                <?php endif; ?>
            </span>
        </div>
        <a class="hrd-floating-checkout-link" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
        <button class="hrd-floating-checkout-close" type="button" aria-label="<?php esc_attr_e( 'Tutup panel pembelian', 'digitalproduk-theme' ); ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </aside>
</div>
