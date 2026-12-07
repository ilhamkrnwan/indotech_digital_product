<?php
/**
 * Title: Contoh Dokumen HRD Starterpack
 * Slug: digitalproduk/hrd-editorial-gallery
 * Categories: digitalproduk-landing
 * Inserter: no
 */

$previews = [
    'administrasi-hrd' => 'Contoh kebutuhan administrasi HRD meliputi rekrutmen, pengelolaan formulir, penyusunan SOP, dan KPI.',
    'format-dan-akses' => 'Dokumen tersedia dalam format Word, Excel, dan PDF serta diakses melalui Google Drive.',
    'rekrutmen-dan-payroll' => 'Ilustrasi surat panggilan wawancara, penilaian kandidat, kontrak PKWT dan PKWTT, serta slip gaji.',
    'form-sdm' => 'Ilustrasi formulir cuti dan daftar periksa onboarding dari seri Form SDM 01–48.',
    'sop-dan-kpi' => 'Ilustrasi tabel KPI dan alur rekrutmen dari koleksi SOP 18 divisi dan 13 kamus KPI.',
];
?>
<!-- wp:html -->
<section class="dp-hrd editorial-gallery" id="contoh-dokumen" aria-labelledby="hrd-gallery-title">
    <div class="editorial-shell">
        <h2 id="hrd-gallery-title">Contoh dokumen HRD Starterpack</h2>
        <ul class="gallery-layout" role="list">
            <?php foreach ( $previews as $slug => $description ) : ?>
                <?php
                $path = '/assets/images/hrd/previews/' . $slug;
                $image = get_theme_file_uri( $path . '.webp' );
                $preview = get_theme_file_uri( $path . '-480.webp' );
                ?>
                <li>
                    <a class="gallery-tile" href="<?php echo esc_url( $image ); ?>">
                        <img src="<?php echo esc_url( $preview ); ?>"
                             srcset="<?php echo esc_url( $preview ); ?> 480w, <?php echo esc_url( $image ); ?> 1080w"
                             sizes="(min-width: 90rem) 16rem, (min-width: 58rem) 18vw, (min-width: 40rem) 30vw, 45vw"
                             width="1080" height="1080"
                             loading="lazy" decoding="async" alt="<?php echo esc_attr( $description ); ?>">
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<!-- /wp:html -->
