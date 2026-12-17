<?php
/**
 * Product bonus breakdown and checkout sections for the marketing variant.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$prices        = $args['prices'];
$reference     = $prices['regular'];
$payable       = $prices['checkout'];
$bonus         = $prices['bonus'];
$has_reference = $payable > 0 && $reference > $payable;
$discount      = $has_reference ? $reference - $payable : 0;
$discount_pct  = $has_reference ? (int) round( ( $discount / $reference ) * 100 ) : 0;
$bundle_value  = $has_reference ? $reference + $bonus : 0;
$option        = $args['option'];
$is_option_one = 'opsi-1' === $option;
$is_option_two = 'opsi-2' === $option;
$catalog_price = $prices['catalog'];
$has_catalog_tier = $prices['daily'] && $catalog_price < $reference && $catalog_price > $payable;
$artwork       = '/assets/images/hrd/landing/' . $option . '/15-penawaran-hrd-starterpack-';
[ $artwork_width, $artwork_height ] = 'opsi-2' === $option ? [ 1820, 950 ] : [ 1440, 960 ];
$artwork_small = get_theme_file_uri( $artwork . '640.webp' );
$artwork_full  = get_theme_file_uri( $artwork . $artwork_width . '.webp' );

if ( defined( 'DP_CORE_URL' ) && defined( 'DP_CORE_PATH' ) ) {
    $clock_asset = 'assets/js/offer-clock.js';
    wp_enqueue_script(
        'digitalproduk-offer-clock',
        DP_CORE_URL . $clock_asset,
        [],
        filemtime( DP_CORE_PATH . $clock_asset ),
        true
    );
}

$inclusions = [
    [
        'title' => __( 'Panduan HRD dalam PDF', 'digitalproduk-theme' ),
        'desc'  => __( 'Hiring Mastery, buku saku onboarding, KPI Praktis, dan panduan pelatihan.', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'HR Legal Kit dan template Word', 'digitalproduk-theme' ),
        'desc'  => __( 'Contoh kontrak PKWT dan PKWTT, adendum, surat peringatan, dan paklaring.', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Template kerja Excel', 'digitalproduk-theme' ),
        'desc'  => __( 'Simulasi gaji, scorecard KPI, dan lembar pemantauan Januari sampai Desember.', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Manual Induk SOP HRD dan GA', 'digitalproduk-theme' ),
        'desc'  => __( 'Contoh prosedur rekrutmen, cuti, penggajian, dan pekerjaan lintas divisi.', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Bank Prompt AI untuk pekerjaan HRD', 'digitalproduk-theme' ),
        'desc'  => __( 'Instruksi untuk menyusun draf pekerjaan seperti pertanyaan wawancara dan agenda orientasi.', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Bonus template HRD dan operasional', 'digitalproduk-theme' ),
        'desc'  => __( 'Form promosi jabatan, template persediaan, dan dashboard manajemen proyek.', 'digitalproduk-theme' ),
    ],
];
?>
<?php if ( $bonus > 0 && 'opsi-1' !== $option ) : ?>
    <?php
    $compare_before_uri    = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-before.webp' );
    $compare_before_640    = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-before-640.webp' );
    $compare_after_uri     = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-after.webp' );
    $compare_after_640     = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-after-640.webp' );
    $compare_before_badges = [
        __( 'Susun format wawancara dari awal', 'digitalproduk-theme' ),
        __( 'Cari contoh kontrak kerja', 'digitalproduk-theme' ),
        __( 'Kumpulkan target dan realisasi KPI', 'digitalproduk-theme' ),
    ];
    $compare_after_badges  = [
        __( 'Pilih panduan wawancara STAR', 'digitalproduk-theme' ),
        __( 'Sesuaikan draf PKWT atau PKWTT', 'digitalproduk-theme' ),
        __( 'Masukkan angka ke scorecard KPI', 'digitalproduk-theme' ),
    ];
    ?>
    <section class="hrd2-bonus" id="bonus-hrd" aria-labelledby="hrd2-compare-title">
        <div class="editorial-shell">
            <div class="hrd2-compare-block" aria-labelledby="hrd2-compare-title">
                <div class="hrd2-compare-heading">
                    <h2 id="hrd2-compare-title"><?php esc_html_e( 'Apa bedanya saat dokumen sudah siap?', 'digitalproduk-theme' ); ?></h2>
                    <p><?php esc_html_e( 'Geser garis pembanding untuk melihat perbedaan alur kerja HRD sehari-hari.', 'digitalproduk-theme' ); ?></p>
                </div>

                <div class="hrd2-compare-showcase" data-focus="both">
                    <ul class="hrd2-compare-badges hrd2-compare-badges--before" role="list" aria-label="<?php esc_attr_e( 'Kondisi HRD tanpa persiapan', 'digitalproduk-theme' ); ?>">
                        <?php foreach ( $compare_before_badges as $badge ) : ?>
                            <li>
                                <span class="hrd2-badge-dot" aria-hidden="true"></span>
                                <span><?php echo esc_html( $badge ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="hrd2-compare-stage" style="--compare: 50%;">
                        <figure class="hrd2-compare-layer hrd2-compare-layer--after">
                            <img src="<?php echo esc_url( $compare_after_uri ); ?>"
                                 srcset="<?php echo esc_url( $compare_after_640 ); ?> 640w, <?php echo esc_url( $compare_after_uri ); ?> 1200w"
                                 sizes="(min-width: 56rem) 42rem, 94vw"
                                 width="1200" height="675" loading="lazy" decoding="async" draggable="false"
                                 alt="<?php esc_attr_e( 'Praktisi HRD yang sudah memakai HRD Kit bekerja tenang, rapi, dan percaya diri di meja kerja.', 'digitalproduk-theme' ); ?>">
                        </figure>

                        <figure class="hrd2-compare-layer hrd2-compare-layer--before" aria-hidden="true">
                            <img src="<?php echo esc_url( $compare_before_uri ); ?>"
                                 srcset="<?php echo esc_url( $compare_before_640 ); ?> 640w, <?php echo esc_url( $compare_before_uri ); ?> 1200w"
                                 sizes="(min-width: 56rem) 42rem, 94vw"
                                 width="1200" height="675" loading="lazy" decoding="async" draggable="false"
                                 alt="">
                        </figure>

                        <span class="hrd2-compare-tag hrd2-compare-tag--before" aria-hidden="true"><?php esc_html_e( 'Tanpa persiapan', 'digitalproduk-theme' ); ?></span>
                        <span class="hrd2-compare-tag hrd2-compare-tag--after" aria-hidden="true"><?php esc_html_e( 'Pakai HRD Kit', 'digitalproduk-theme' ); ?></span>

                        <div class="hrd2-compare-divider" aria-hidden="true">
                            <span class="hrd2-compare-handle">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18-6-6 6-6"/><path d="m15 6 6 6-6 6"/></svg>
                            </span>
                        </div>

                        <input class="hrd2-compare-range" type="range" min="5" max="95" value="50"
                               aria-label="<?php esc_attr_e( 'Geser perbandingan HRD tanpa persiapan dan sesudah memakai HRD Kit', 'digitalproduk-theme' ); ?>">
                    </div>

                    <ul class="hrd2-compare-badges hrd2-compare-badges--after" role="list" aria-label="<?php esc_attr_e( 'Kondisi HRD sesudah memakai HRD Kit', 'digitalproduk-theme' ); ?>">
                        <?php foreach ( $compare_after_badges as $badge ) : ?>
                            <li>
                                <span class="hrd2-badge-check" aria-hidden="true">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span><?php echo esc_html( $badge ); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="hrd2-checkout" id="penawaran" aria-labelledby="hrd2-checkout-title">
    <div class="editorial-shell">
        <h2 id="hrd2-checkout-title"><?php esc_html_e( 'Sekarang saatnya lengkapi referensi HRD Anda!', 'digitalproduk-theme' ); ?></h2>
        <div class="hrd-offer-panel hrd2-checkout-panel">
            <div class="hrd2-checkout-ledger">
                <h3><?php esc_html_e( 'Isi lengkap HRD Starterpack 2027', 'digitalproduk-theme' ); ?></h3>

                <ul class="hrd2-inclusion-list" role="list">
                    <?php foreach ( $inclusions as $item ) : ?>
                        <li>
                            <span class="hrd2-check-badge" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            </span>
                            <span class="hrd2-inclusion-text">
                                <strong><?php echo esc_html( $item['title'] ); ?></strong>
                                <span><?php echo esc_html( $item['desc'] ); ?></span>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if ( $has_reference || $bonus > 0 ) : ?>
                    <dl class="hrd2-value-rows">
                        <?php if ( $has_reference ) : ?>
                            <div>
                                <dt><?php esc_html_e( 'Harga paket utama', 'digitalproduk-theme' ); ?></dt>
                                <dd><?php echo esc_html( digitalproduk_price( $reference ) ); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if ( $bonus > 0 ) : ?>
                            <div>
                                <dt><?php esc_html_e( 'Nilai bonus & Bank Prompt AI', 'digitalproduk-theme' ); ?></dt>
                                <dd><?php echo esc_html( digitalproduk_price( $bonus ) ); ?></dd>
                            </div>
                        <?php endif; ?>
                        <?php if ( $has_reference ) : ?>
                            <div class="hrd2-value-total">
                                <dt><?php esc_html_e( 'Total nilai paket & bonus', 'digitalproduk-theme' ); ?></dt>
                                <dd><?php echo esc_html( digitalproduk_price( $bundle_value ) ); ?></dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                <?php endif; ?>
            </div>

            <div class="hrd2-checkout-action">
                <h3 class="hrd2-checkout-action-title"><?php esc_html_e( 'Siap menjadi HRD yang lebih kompeten?', 'digitalproduk-theme' ); ?></h3>
                <div class="hrd2-timer-wrap">
                    <time class="dp-offer-countdown hrd2-countdown" data-dp-offer-countdown data-dp-clock-segmented role="timer" aria-label="00:00:00" hidden>
                        <span class="hrd2-timer-box" data-dp-hours>00</span>
                        <span class="hrd2-timer-sep" aria-hidden="true">:</span>
                        <span class="hrd2-timer-box" data-dp-minutes>00</span>
                        <span class="hrd2-timer-sep" aria-hidden="true">:</span>
                        <span class="hrd2-timer-box" data-dp-seconds>00</span>
                    </time>
                </div>

                <?php if ( $is_option_two ) : ?>
                    <p class="hrd2-offer-intro"><?php esc_html_e( 'Untuk mendapatkan seluruh paket ini, sebenarnya Anda tidak perlu mengeluarkan biaya besar. Berikut penawarannya:', 'digitalproduk-theme' ); ?></p>
                <?php endif; ?>

                <?php if ( $payable > 0 ) : ?>
                    <div class="hrd2-price-showcase">
                        <?php if ( $is_option_two ) : ?>
                            <?php if ( $has_reference ) : ?>
                                <dl class="hrd2-price-tiers">
                                    <div>
                                        <dt><?php esc_html_e( 'Harga Normal', 'digitalproduk-theme' ); ?></dt>
                                        <dd><del><?php echo esc_html( digitalproduk_price( $reference ) ); ?></del></dd>
                                    </div>
                                    <?php if ( $has_catalog_tier ) : ?>
                                        <div>
                                            <dt><?php echo esc_html( 'Desember' === digitalproduk_offer_month() ? __( 'Promo Akhir Tahun', 'digitalproduk-theme' ) : __( 'Harga Promo', 'digitalproduk-theme' ) ); ?></dt>
                                            <dd><del><?php echo esc_html( digitalproduk_price( $catalog_price ) ); ?></del></dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>
                            <?php endif; ?>
                            <p class="hrd2-today-kicker"><?php esc_html_e( 'Tapi khusus order hari ini...', 'digitalproduk-theme' ); ?></p>
                            <div class="hrd2-price-compare hrd2-today-caption">
                                <span><?php esc_html_e( 'Cukup bayar', 'digitalproduk-theme' ); ?></span>
                                <?php if ( $discount_pct > 0 ) : ?>
                                    <span class="hrd2-price-badge"><?php printf( esc_html__( 'Hemat %d%%', 'digitalproduk-theme' ), $discount_pct ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php elseif ( $has_reference && $is_option_one ) : ?>
                            <dl class="hrd3-offer-price-tiers">
                                <div>
                                    <dt><?php esc_html_e( 'Harga normal', 'digitalproduk-theme' ); ?></dt>
                                    <dd><del><?php echo esc_html( digitalproduk_price( $reference ) ); ?></del></dd>
                                </div>
                                <?php if ( $has_catalog_tier ) : ?>
                                    <div>
                                        <dt><?php echo esc_html( 'Desember' === digitalproduk_offer_month() ? __( 'Promo akhir tahun', 'digitalproduk-theme' ) : __( 'Harga promo', 'digitalproduk-theme' ) ); ?></dt>
                                        <dd><?php echo esc_html( digitalproduk_price( $catalog_price ) ); ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        <?php elseif ( $has_reference ) : ?>
                            <div class="hrd2-price-compare">
                                <del class="hrd2-price-original"><?php echo esc_html( digitalproduk_price( $reference ) ); ?></del>
                                <?php if ( $discount_pct > 0 ) : ?>
                                    <span class="hrd2-price-badge"><?php printf( esc_html__( 'Hemat %d%%', 'digitalproduk-theme' ), $discount_pct ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ( $is_option_one ) : ?>
                            <p class="hrd2-today-kicker"><?php esc_html_e( 'Tapi khusus order hari ini...', 'digitalproduk-theme' ); ?></p>
                            <div class="hrd2-price-compare hrd3-offer-price-caption">
                                <span><?php esc_html_e( 'Cukup bayar', 'digitalproduk-theme' ); ?></span>
                                <?php if ( $discount_pct > 0 ) : ?>
                                    <span class="hrd2-price-badge"><?php printf( esc_html__( 'Hemat %d%%', 'digitalproduk-theme' ), $discount_pct ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <p class="hrd2-pay-amount"><?php echo esc_html( digitalproduk_price( $payable ) ); ?></p>
                        <p class="hrd2-pay-subline"><?php esc_html_e( 'Tidak perlu ragu lagi', 'digitalproduk-theme' ); ?></p>
                    </div>
                <?php endif; ?>

                <img class="hrd-landing-offer-image" src="<?php echo esc_url( $artwork_small ); ?>"
                    srcset="<?php echo esc_url( $artwork_small ); ?> 640w, <?php echo esc_url( $artwork_full ); ?> <?php echo esc_attr( (string) $artwork_width ); ?>w"
                    sizes="(min-width: 60rem) 24rem, 85vw" width="<?php echo esc_attr( (string) $artwork_width ); ?>"
                    height="<?php echo esc_attr( (string) $artwork_height ); ?>" alt="" loading="lazy" decoding="async">

                <a class="hrd-offer-checkout" href="<?php echo esc_url( $args['cta_url'] ); ?>">
                    <span class="hrd2-cta-text"><?php esc_html_e( 'Beli HRD Starterpack', 'digitalproduk-theme' ); ?></span>
                    <?php echo digitalproduk_get_icon( 'arrow-right', '', 20 ); ?>
                </a>

                <ul class="hrd2-trust-strip" role="list">
                    <li>
                        <?php echo digitalproduk_get_icon( 'lock', '', 14 ); ?>
                        <span><?php esc_html_e( 'Checkout aman via Lynk.id', 'digitalproduk-theme' ); ?></span>
                    </li>
                    <li>
                        <?php echo digitalproduk_get_icon( 'download', '', 14 ); ?>
                        <span><?php esc_html_e( 'Akses Google Drive', 'digitalproduk-theme' ); ?></span>
                    </li>
                    <li>
                        <?php echo digitalproduk_get_icon( 'check-circle-2', '', 14 ); ?>
                        <span><?php esc_html_e( 'Pakai selamanya', 'digitalproduk-theme' ); ?></span>
                    </li>
                </ul>

                <p class="hrd2-checkout-note"><?php esc_html_e( 'Periksa harga akhir dan ketersediaan di Lynk.id sebelum membayar.', 'digitalproduk-theme' ); ?></p>
            </div>
        </div>
    </div>
</section>
