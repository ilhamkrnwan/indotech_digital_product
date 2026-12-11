<?php
/**
 * Title: Rapat Evaluasi dan Tindak Lanjut KPI
 * Slug: digitalproduk/hrd-marketing-kpi-review
 * Categories: digitalproduk-landing
 * Inserter: no
 */

$illustration = static function ( string $name, string $alt ): void {
    $asset = get_theme_file_uri( '/assets/images/hrd/marketing/' . $name );
    ?>
    <!-- wp:html -->
    <figure class="hrd2-review-illustration">
        <img src="<?php echo esc_url( $asset . '-960.webp' ); ?>"
            srcset="<?php echo esc_url( $asset . '-480.webp' ); ?> 480w, <?php echo esc_url( $asset . '-960.webp' ); ?> 960w"
            sizes="(min-width: 72rem) 28rem, (min-width: 64rem) 38vw, (min-width: 44rem) 38rem, 92vw"
            width="960" height="720" loading="lazy" decoding="async" alt="<?php echo esc_attr( $alt ); ?>">
    </figure>
    <!-- /wp:html -->
    <?php
};
?>
<!-- wp:group {"tagName":"section","className":"hrd2-copy-section hrd2-kpi-problem","anchor":"masalah-kpi","layout":{"type":"default"}} -->
<section id="masalah-kpi" class="wp-block-group hrd2-copy-section hrd2-kpi-problem">
    <!-- wp:group {"className":"editorial-shell hrd2-copy-shell hrd2-review-layout","layout":{"type":"default"}} -->
    <div class="wp-block-group editorial-shell hrd2-copy-shell hrd2-review-layout">
        <!-- wp:group {"className":"hrd2-review-copy","layout":{"type":"default"}} -->
        <div class="wp-block-group hrd2-review-copy">
            <!-- wp:paragraph {"className":"hrd2-problem-badge"} -->
            <p class="hrd2-problem-badge">Masalah yang sering dihadapi</p>
            <!-- /wp:paragraph -->

            <!-- wp:heading -->
            <h2 class="wp-block-heading">Yang membuat rapat evaluasi sering tersendat</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Template KPI HRDkit membantu tim mencatat target, realisasi, dan bobot indikator dalam satu file Excel.</p>
            <!-- /wp:paragraph -->

            <!-- wp:list {"className":"hrd2-problem-list"} -->
            <ul class="wp-block-list hrd2-problem-list">
                <!-- wp:list-item -->
                <li><strong>Target tercecer</strong> Angka awal ada di file lama, realisasi terbaru ada di laporan bulanan.</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li><strong>Skor belum siap</strong> Bobot tiap indikator harus dihitung ulang sebelum dibandingkan.</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li><strong>Keputusan sulit dilacak</strong> Tim perlu membuka catatan lama untuk mengetahui tindak lanjutnya.</li>
                <!-- /wp:list-item -->
            </ul>
            <!-- /wp:list -->
        </div>
        <!-- /wp:group -->

        <?php $illustration( 'kpi-review-dashboard', 'Ilustrasi grafik KPI di layar laptop dan lembar laporan di meja.' ); ?>
    </div>
    <!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","className":"hrd2-copy-section hrd2-kpi-reason","anchor":"dasar-penilaian-kpi","layout":{"type":"default"}} -->
<section id="dasar-penilaian-kpi" class="wp-block-group hrd2-copy-section hrd2-kpi-reason">
    <!-- wp:group {"className":"editorial-shell hrd2-copy-shell hrd2-review-layout","layout":{"type":"default"}} -->
    <div class="wp-block-group editorial-shell hrd2-copy-shell hrd2-review-layout">
        <!-- wp:group {"className":"hrd2-review-copy","layout":{"type":"default"}} -->
        <div class="wp-block-group hrd2-review-copy">
            <!-- wp:heading -->
            <h2 class="wp-block-heading">Apa yang perlu disepakati setelah meninjau KPI?</h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>CIPD menempatkan penetapan tujuan dan pembahasan progres secara rutin sebagai bagian dari manajemen kinerja. Setelah meninjau hasil, sepakati tiga hal.</p>
            <!-- /wp:paragraph -->

            <!-- wp:list {"className":"hrd2-review-list"} -->
            <ul class="wp-block-list hrd2-review-list">
                <!-- wp:list-item -->
                <li>Tindakan yang akan dikerjakan</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li>Penanggung jawab setiap tindakan</li>
                <!-- /wp:list-item -->

                <!-- wp:list-item -->
                <li>Tanggal tinjauan berikutnya</li>
                <!-- /wp:list-item -->
            </ul>
            <!-- /wp:list -->

            <!-- wp:paragraph {"className":"hrd2-review-reference"} -->
            <p class="hrd2-review-reference"><a href="https://www.cipd.org/en/knowledge/factsheets/performance-factsheet">Baca panduan manajemen kinerja CIPD</a></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <?php $illustration( 'kpi-review-actions', 'Tim HR mendiskusikan daftar tindak lanjut evaluasi kinerja.' ); ?>
    </div>
    <!-- /wp:group -->
</section>
<!-- /wp:group -->
