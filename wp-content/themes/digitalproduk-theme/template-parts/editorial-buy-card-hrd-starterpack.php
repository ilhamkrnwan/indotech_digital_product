<?php
/**
 * HRD offer panel. The buy-card block supplies the current product and checkout URL.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$product = $args['product'];
$daily_offer = $args['daily_offer'];
$has_bonus = $daily_offer && $product['bonus_value'] > 0;
$has_original = (bool) $product['orig_fmt'];
$current_price = $daily_offer ? $product['checkout_price'] : $product['sale_price'];
$illustration = '/assets/images/hrd/offer-folder.webp';
?>
<div <?php echo $args['wrapper_attributes']; ?>>
    <div class="hrd-offer-panel">
        <div class="hrd-offer-banner">
            <header class="hrd-offer-title">
                <h3><?php echo esc_html( $args['editorial_title'] ); ?></h3>
                <?php if ( $args['show_badge'] ) : ?>
                    <p><?php echo esc_html( $args['badge_text'] ); ?></p>
                <?php endif; ?>
            </header>

            <?php if ( $daily_offer ) : ?>
                <div class="hrd-offer-timer">
                    <?php echo digitalproduk_get_icon( 'clock', '', 24 ); ?>
                    <div>
                        <p><?php esc_html_e( 'Hingga tengah malam WIB', 'digitalproduk-theme' ); ?></p>
                        <?php digitalproduk_render_offer_clock( true ); ?>
                    </div>
                </div>
            <?php endif; ?>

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
                        <dt><?php echo esc_html( $daily_offer ? __( 'Harga hari ini', 'digitalproduk-theme' ) : __( 'Harga paket', 'digitalproduk-theme' ) ); ?></dt>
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

            <div class="hrd-offer-visual">
                <img class="hrd-offer-art" src="<?php echo esc_url( get_theme_file_uri( $illustration ) ); ?>" width="768" height="768" alt="" loading="lazy" decoding="async">
                <?php if ( $has_bonus ) : ?>
                    <div class="hrd-offer-bonus-badge">
                        <span class="hrd-offer-bonus-icon"><?php echo digitalproduk_get_icon( 'package', '', 24 ); ?></span>
                        <div>
                            <h4><?php esc_html_e( 'Bonus gratis', 'digitalproduk-theme' ); ?></h4>
                            <strong><?php echo esc_html( $product['bonus_fmt'] ); ?></strong>
                            <p><?php esc_html_e( 'Khusus harga hari ini', 'digitalproduk-theme' ); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="hrd-offer-footer">
            <?php if ( $has_bonus && $args['bonus_description'] ) : ?>
                <div class="hrd-offer-bonus-contents">
                    <strong><?php esc_html_e( 'Isi bonus', 'digitalproduk-theme' ); ?></strong>
                    <p><?php echo esc_html( $args['bonus_description'] ); ?></p>
                </div>
            <?php endif; ?>
            <a class="hrd-offer-checkout" href="<?php echo esc_url( $args['cta_href'] ); ?>">
                <?php echo esc_html( $args['cta_label'] ); ?>
                <?php echo digitalproduk_get_icon( 'arrow-right', '', 20 ); ?>
            </a>
        </div>
    </div>
    <aside class="hrd-floating-checkout" aria-label="<?php esc_attr_e( 'Panel pembelian', 'digitalproduk-theme' ); ?>" hidden>
        <div class="hrd-floating-checkout-details">
            <span><?php echo esc_html( $args['editorial_title'] ); ?></span>
            <strong><?php echo esc_html( digitalproduk_price( $current_price ) ); ?></strong>
        </div>
        <a class="hrd-floating-checkout-link" href="<?php echo esc_url( $args['cta_href'] ); ?>"><?php echo esc_html( $args['cta_label'] ); ?></a>
        <button class="hrd-floating-checkout-close" type="button" aria-label="<?php esc_attr_e( 'Tutup panel pembelian', 'digitalproduk-theme' ); ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </aside>
</div>
