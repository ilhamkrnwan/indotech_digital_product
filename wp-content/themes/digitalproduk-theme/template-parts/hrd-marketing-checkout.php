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
        'title' => __( 'E-book HRD 2027 & Hiring Mastery', 'digitalproduk-theme' ),
        'desc'  => __( 'Panduan rekrutmen, penggajian, KPI praktis & pelatihan', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Rekrutmen & Onboarding Lengkap', 'digitalproduk-theme' ),
        'desc'  => __( 'Screening CV, wawancara STAR, scorecard & rencana 30–60–90 hari', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Kontrak Kerja, Pembinaan & SP', 'digitalproduk-theme' ),
        'desc'  => __( 'Draf PKWT, PKWTT, harian, addendum, surat peringatan SP1–SP3 & HR Legal Kit', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Offboarding & Administrasi Personalia', 'digitalproduk-theme' ),
        'desc'  => __( 'Checklist exit clearance, paklaring, cuti, izin & register masa kontrak', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Penggajian, Lembur & Remunerasi', 'digitalproduk-theme' ),
        'desc'  => __( 'Struktur upah, tabel salary grade, simulasi payroll & format slip gaji', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( '13 Kamus KPI & Scorecard Excel', 'digitalproduk-theme' ),
        'desc'  => __( 'Template KPI otomatis target vs realisasi & form evaluasi kinerja', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Manual Induk 65+ SOP (18 Divisi)', 'digitalproduk-theme' ),
        'desc'  => __( 'Prosedur HRD, GA & operasional lintas divisi siap sesuaikan', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Bank Prompt AI Pekerjaan HRD', 'digitalproduk-theme' ),
        'desc'  => __( 'Prompt siap salin untuk job desc, wawancara, KPI & payroll di ChatGPT/Claude/Gemini', 'digitalproduk-theme' ),
    ],
    [
        'title' => __( 'Bonus 3.100+ Template Siap Edit', 'digitalproduk-theme' ),
        'desc'  => __( 'Format Word, Excel & PDF tersusun rapi dalam satu folder Google Drive', 'digitalproduk-theme' ),
    ],
];
?>
<?php if ( $bonus > 0 ) : ?>
    <?php
    $compare_before_uri    = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-before.webp' );
    $compare_before_640    = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-before-640.webp' );
    $compare_after_uri     = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-after.webp' );
    $compare_after_640     = get_theme_file_uri( '/assets/images/hrd/marketing/hrd-compare-after-640.webp' );
    $compare_before_badges = [
        __( 'Susun SOP & PKWT dari nol', 'digitalproduk-theme' ),
        __( 'Data KPI & absensi tercecer', 'digitalproduk-theme' ),
        __( 'Bingung format wawancara', 'digitalproduk-theme' ),
        __( 'Lembur revisi dokumen', 'digitalproduk-theme' ),
    ];
    $compare_after_badges  = [
        __( '3.100+ Template Siap Edit', 'digitalproduk-theme' ),
        __( '65+ SOP & 13 Kamus KPI', 'digitalproduk-theme' ),
        __( 'Bank Prompt AI HRD', 'digitalproduk-theme' ),
        __( 'Kerja rapi, hemat waktu', 'digitalproduk-theme' ),
    ];
    ?>
    <section class="hrd2-bonus" id="bonus-hrd" aria-labelledby="hrd2-bonus-title">
        <div class="editorial-shell">
            <div class="hrd2-compare-block" aria-labelledby="hrd2-compare-title">
                <div class="hrd2-compare-heading">
                    <h2 id="hrd2-compare-title"><?php esc_html_e( 'Tanpa persiapan vs sudah pakai HRD Kit', 'digitalproduk-theme' ); ?></h2>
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

            <div class="hrd2-bonus-heading">
                <h2 id="hrd2-bonus-title"><?php esc_html_e( 'Mulai dengan Bank Prompt AI', 'digitalproduk-theme' ); ?></h2>
            </div>
            <div class="hrd2-bonus-grid">
                <article class="hrd2-bonus-card hrd2-bonus-card--prompt">
                    <h3><?php esc_html_e( 'Cara memakai prompt', 'digitalproduk-theme' ); ?></h3>
                    <ol class="hrd2-prompt-steps">
                        <li>
                            <strong><?php esc_html_e( 'Beri konteks', 'digitalproduk-theme' ); ?></strong>
                            <?php esc_html_e( 'Sebutkan jenis perusahaan, jabatan, atau situasi yang relevan.', 'digitalproduk-theme' ); ?>
                        </li>
                        <li>
                            <strong><?php esc_html_e( 'Tentukan hasilnya', 'digitalproduk-theme' ); ?></strong>
                            <?php esc_html_e( 'Minta format yang Anda butuhkan, seperti tabel, checklist, atau draf dokumen.', 'digitalproduk-theme' ); ?>
                        </li>
                        <li>
                            <strong><?php esc_html_e( 'Periksa drafnya', 'digitalproduk-theme' ); ?></strong>
                            <?php esc_html_e( 'Tinjau isi dan sesuaikan dengan kebijakan perusahaan sebelum membagikannya.', 'digitalproduk-theme' ); ?>
                        </li>
                    </ol>
                    <figure class="hrd2-prompt-example">
                        <figcaption><?php esc_html_e( 'Contoh prompt', 'digitalproduk-theme' ); ?></figcaption>
                        <blockquote><?php esc_html_e( 'Susun uraian jabatan Staf Administrasi untuk perusahaan distribusi. Pisahkan tugas harian dan kualifikasi dalam dua bagian.', 'digitalproduk-theme' ); ?></blockquote>
                    </figure>
                </article>
                <?php get_template_part( 'template-parts/hrd-marketing-prompt-index' ); ?>
            </div>
            <div class="hrd2-bonus-tally">
                <a href="#penawaran"><?php esc_html_e( 'Lihat nilai bonus dalam penawaran', 'digitalproduk-theme' ); ?></a>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="hrd2-checkout" id="penawaran" aria-labelledby="hrd2-checkout-title">
    <div class="editorial-shell">
        <h2 id="hrd2-checkout-title"><?php esc_html_e( 'Semua yang Anda dapatkan dalam satu paket', 'digitalproduk-theme' ); ?></h2>
        <div class="hrd-offer-panel hrd2-checkout-panel">
            <div class="hrd2-checkout-ledger">
                <div class="hrd2-ledger-head">
                    <h3><?php esc_html_e( 'Isi lengkap HRD Starterpack 2027', 'digitalproduk-theme' ); ?></h3>
                    <span class="hrd2-ledger-pill"><?php esc_html_e( '3.100+ File', 'digitalproduk-theme' ); ?></span>
                </div>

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
                <div class="hrd2-timer-wrap">
                    <time class="dp-offer-countdown hrd2-countdown" data-dp-offer-countdown data-dp-clock-segmented role="timer" aria-label="00:00:00" hidden>
                        <span class="hrd2-timer-box" data-dp-hours>00</span>
                        <span class="hrd2-timer-sep" aria-hidden="true">:</span>
                        <span class="hrd2-timer-box" data-dp-minutes>00</span>
                        <span class="hrd2-timer-sep" aria-hidden="true">:</span>
                        <span class="hrd2-timer-box" data-dp-seconds>00</span>
                    </time>
                </div>

                <?php if ( $payable > 0 ) : ?>
                    <div class="hrd2-price-showcase">
                        <?php if ( $has_reference ) : ?>
                            <div class="hrd2-price-compare">
                                <del class="hrd2-price-original"><?php echo esc_html( digitalproduk_price( $reference ) ); ?></del>
                                <?php if ( $discount_pct > 0 ) : ?>
                                    <span class="hrd2-price-badge"><?php printf( esc_html__( 'Hemat %d%%', 'digitalproduk-theme' ), $discount_pct ); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <p class="hrd2-pay-amount"><?php echo esc_html( digitalproduk_price( $payable ) ); ?></p>
                        <p class="hrd2-pay-subline"><?php esc_html_e( 'Sekali bayar · tanpa biaya bulanan', 'digitalproduk-theme' ); ?></p>
                    </div>
                <?php endif; ?>

                <a class="hrd-offer-checkout" href="<?php echo esc_url( $args['cta_url'] ); ?>">
                    <span class="hrd2-cta-text"><?php esc_html_e( 'Ya, Saya Mau Paket Ini!', 'digitalproduk-theme' ); ?></span>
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
