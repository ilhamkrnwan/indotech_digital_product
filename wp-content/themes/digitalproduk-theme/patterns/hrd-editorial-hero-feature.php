<?php
/**
 * Title: Sampul Hero HRD Starterpack
 * Slug: digitalproduk/hrd-editorial-hero-feature
 * Categories: digitalproduk-landing
 * Inserter: no
 */

$slides = [
    [
        'slug' => 'cover',
        'alt'  => 'Sampul HRD Starterpack 2027 dengan 3.100+ file, termasuk template, SOP, KPI, dan formulir SDM.',
    ],
    [
        'slug' => 'administrasi-hrd',
        'alt'  => 'Contoh kebutuhan administrasi HRD meliputi rekrutmen, pengelolaan formulir, penyusunan SOP, dan KPI.',
    ],
    [
        'slug' => 'format-dan-akses',
        'alt'  => 'Dokumen tersedia dalam format Word, Excel, dan PDF serta diakses melalui Google Drive.',
    ],
    [
        'slug' => 'rekrutmen-dan-payroll',
        'alt'  => 'Ilustrasi surat panggilan wawancara, penilaian kandidat, kontrak PKWT dan PKWTT, serta slip gaji.',
    ],
    [
        'slug' => 'form-sdm',
        'alt'  => 'Ilustrasi formulir cuti dan daftar periksa onboarding dari seri Form SDM 01–48.',
    ],
    [
        'slug' => 'sop-dan-kpi',
        'alt'  => 'Ilustrasi tabel KPI dan alur rekrutmen dari koleksi SOP 18 divisi dan 13 kamus KPI.',
    ],
    [
        'slug' => 'ringkasan-paket',
        'alt'  => 'Ringkasan isi paket HRD Starterpack 2027: 3.100+ file siap pakai di Google Drive.',
    ],
];
$checkout_url = digitalproduk_theme_hrd_lynk_product_url();
?>
<!-- wp:group {"layout":{"type":"default"},"className":"hero-feature"} -->
<div class="wp-block-group hero-feature">
<!-- wp:html -->
<div class="hero-slider" role="region" aria-roledescription="carousel" aria-label="Pratinjau isi HRD Starterpack">
    <div class="hero-slider-viewport">
        <ul class="hero-labels" role="list" aria-label="Isi dan akses paket">
            <li>E-book 2027</li>
            <li>Bank Prompt AI</li>
            <li>Google Drive</li>
        </ul>

        <div class="hero-slider-stage" role="group" aria-label="Pratinjau aktif">
            <?php foreach ( $slides as $index => $slide ) : ?>
                <?php
                $path = '/assets/images/hrd/previews/' . $slide['slug'];
                $full = get_theme_file_uri( $path . '.webp' );
                $small = get_theme_file_uri( $path . '-480.webp' );
                $is_first = 0 === $index;
                ?>
                <figure class="hero-slide<?php echo $is_first ? ' is-active' : ''; ?>"
                        data-slide-index="<?php echo esc_attr( (string) $index ); ?>"
                        aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>">
                    <img src="<?php echo esc_url( $full ); ?>"
                         srcset="<?php echo esc_url( $small ); ?> 480w, <?php echo esc_url( $full ); ?> 1080w"
                         sizes="(min-width: 95rem) 25rem, (min-width: 72rem) 27vw, (min-width: 25rem) 19rem, 85vw"
                         width="1080" height="1080"
                         <?php echo $is_first ? 'fetchpriority="high" ' : ''; ?>decoding="async" draggable="false"
                         alt="<?php echo esc_attr( $slide['alt'] ); ?>">
                </figure>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="button" class="hero-slider-btn hero-slider-btn--prev" aria-label="Slide sebelumnya" hidden></button>
    <button type="button" class="hero-slider-btn hero-slider-btn--next" aria-label="Slide berikutnya" hidden></button>
    <div class="wp-block-buttons hero-feature-action">
        <div class="wp-block-button dp-editorial-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>">Beli sekarang</a></div>
    </div>
    <span class="screen-reader-text hero-slider-status" role="status"></span>
</div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
