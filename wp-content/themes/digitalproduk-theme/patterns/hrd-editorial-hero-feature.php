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
$is_marketing = '' !== digitalproduk_theme_hrd_marketing_option();
$is_primary = $is_marketing && is_page( 'hrd' );
$uses_arc = $is_marketing && ! $is_primary;
$checkout_label = $is_marketing ? __( 'Beli di Lynk.id', 'digitalproduk-theme' ) : __( 'Beli sekarang', 'digitalproduk-theme' );
$preview_dir = $is_marketing ? '/assets/images/hrd/marketing/previews/' : '/assets/images/hrd/previews/';
if ( $is_primary ) {
    $preview_dir = '/assets/images/hrd/landing/';
    $slides = [
        [
            'slug' => 'shared/01-hero-rapat-lintas-divisi',
            'alt' => 'Tim HRD berdiskusi dalam rapat lintas divisi.',
            'width' => 1280,
            'height' => 853,
        ],
        [
            'slug' => 'opsi-1/04-folder-rekrutmen-seleksi',
            'alt' => 'Materi rekrutmen dan seleksi, termasuk panduan wawancara dan scorecard kandidat.',
            'width' => 1200,
            'height' => 1200,
        ],
        [
            'slug' => 'opsi-1/08-folder-penggajian-remunerasi',
            'alt' => 'Materi penggajian dan remunerasi, termasuk simulasi gaji dan rekap lembur.',
            'width' => 1200,
            'height' => 1200,
        ],
        [
            'slug' => 'opsi-1/09-folder-kpi-kinerja',
            'alt' => 'Materi KPI dan penilaian kinerja, termasuk scorecard dan lembar pemantauan.',
            'width' => 1200,
            'height' => 1200,
        ],
    ];
} elseif ( $uses_arc ) {
    $slides = [
        $slides[0],
        [
            'slug'  => 'rekrutmen',
            'title' => 'Rekrutmen dan onboarding',
            'items' => [
                'Form permintaan tenaga kerja',
                'Lembar screening CV',
                'Scorecard wawancara',
                'Checklist onboarding',
            ],
        ],
        [
            'slug'  => 'personalia',
            'title' => 'Dokumen personalia',
            'items' => [
                'Contoh kontrak PKWT dan PKWTT',
                'Addendum perjanjian kerja',
                'Form perubahan data karyawan',
                'Surat keterangan kerja',
            ],
        ],
        [
            'slug'  => 'kinerja',
            'title' => 'KPI, SOP, dan pelatihan',
            'items' => [
                'Template KPI Excel',
                'Lembar monitoring bulanan',
                'Manual SOP HRD dan GA',
                'Form analisis kebutuhan pelatihan',
            ],
        ],
        [
            'slug'  => 'penggajian',
            'title' => 'Penggajian dan absensi',
            'items' => [
                'Simulasi gaji dan tunjangan',
                'Register payroll dan slip gaji',
                'Form lembur dan kasbon',
                'Form cuti, izin, dan koreksi absensi',
            ],
        ],
    ];
}
?>
<!-- wp:group {"layout":{"type":"default"},"className":"hero-feature"} -->
<div class="wp-block-group hero-feature">
<!-- wp:html -->
<div class="hero-slider<?php echo $uses_arc ? ' hero-slider--arc' : ''; ?>" role="region" aria-roledescription="carousel" aria-label="Pratinjau isi HRD Starterpack">
    <?php if ( $uses_arc ) : ?>
        <button type="button" class="hero-slider-btn hero-slider-btn--rotation"
                aria-label="<?php esc_attr_e( 'Jeda putar otomatis', 'digitalproduk-theme' ); ?>"
                data-label-pause="<?php esc_attr_e( 'Jeda putar otomatis', 'digitalproduk-theme' ); ?>"
                data-label-play="<?php esc_attr_e( 'Mulai putar otomatis', 'digitalproduk-theme' ); ?>" hidden></button>
    <?php endif; ?>
    <div class="hero-slider-viewport">
        <ul class="hero-labels" role="list" aria-label="Isi dan akses paket">
            <li>E-book 2027</li>
            <li>Bank Prompt AI</li>
            <li>Google Drive</li>
        </ul>

        <div class="hero-slider-stage" role="group" aria-label="<?php echo $is_marketing ? 'Kartu isi paket' : 'Pratinjau aktif'; ?>">
            <?php foreach ( $slides as $index => $slide ) : ?>
                <?php if ( isset( $slide['items'] ) ) : ?>
                    <div class="hero-slide hero-slide--content" data-slide-index="<?php echo esc_attr( (string) $index ); ?>">
                        <div class="hero-kit-card hero-kit-card--<?php echo esc_attr( $slide['slug'] ); ?>">
                            <p class="hero-kit-title"><?php echo esc_html( $slide['title'] ); ?></p>
                            <ul class="hero-kit-files" role="list">
                                <?php foreach ( $slide['items'] as $item ) : ?>
                                    <li><?php echo esc_html( $item ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <button class="hero-kit-trigger" type="button" hidden
                                aria-label="<?php echo esc_attr( sprintf( __( 'Tampilkan kartu %s', 'digitalproduk-theme' ), $slide['title'] ) ); ?>"></button>
                    </div>
                    <?php continue; ?>
                <?php endif; ?>
                <?php
                $path = $preview_dir . $slide['slug'];
                $width = $slide['width'] ?? 1080;
                $height = $slide['height'] ?? 1080;
                $small_width = $is_primary ? 640 : 480;
                $full = get_theme_file_uri( $path . ( $is_primary ? '-' . $width : '' ) . '.webp' );
                $small = get_theme_file_uri( $path . '-' . $small_width . '.webp' );
                $is_first = 0 === $index;
                ?>
                <figure class="hero-slide<?php echo $is_first ? ' is-active' : ''; ?>"
                        data-slide-index="<?php echo esc_attr( (string) $index ); ?>"
                        aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>">
                    <img src="<?php echo esc_url( $full ); ?>"
                         srcset="<?php echo esc_url( $small ); ?> <?php echo esc_attr( (string) $small_width ); ?>w, <?php echo esc_url( $full ); ?> <?php echo esc_attr( (string) $width ); ?>w"
                         sizes="<?php echo $uses_arc ? '(min-width: 54rem) 21rem, (min-width: 42rem) 39vw, (min-width: 23rem) 61vw, 70vw' : '(min-width: 95rem) 25rem, (min-width: 72rem) 27vw, (min-width: 25rem) 19rem, 85vw'; ?>"
                         width="<?php echo esc_attr( (string) $width ); ?>" height="<?php echo esc_attr( (string) $height ); ?>"
                         <?php echo $is_first ? 'fetchpriority="high" ' : ''; ?>decoding="async" draggable="false"
                         alt="<?php echo esc_attr( $slide['alt'] ); ?>">
                </figure>
            <?php endforeach; ?>
        </div>
    </div>

    <button type="button" class="hero-slider-btn hero-slider-btn--prev" aria-label="Slide sebelumnya" hidden></button>
    <button type="button" class="hero-slider-btn hero-slider-btn--next" aria-label="Slide berikutnya" hidden></button>
    <div class="wp-block-buttons hero-feature-action">
        <div class="wp-block-button dp-editorial-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>"><?php echo esc_html( $checkout_label ); ?></a></div>
    </div>
    <span class="screen-reader-text hero-slider-status" role="status"></span>
</div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
