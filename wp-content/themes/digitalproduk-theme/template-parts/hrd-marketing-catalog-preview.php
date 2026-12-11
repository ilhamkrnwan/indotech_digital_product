<?php
/**
 * Render an existing image alongside a short, illustrative catalog excerpt.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

[ $image, $width, $height, $alt ] = $args['image'];
$anchor = $args['anchor'];
$asset_class = str_starts_with( $image, 'previews/' ) ? ' hrd2-catalog-visual--cover' : '';
?>
<div class="hrd2-catalog-visual<?php echo esc_attr( $asset_class ); ?>">
    <img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/marketing/' . $image ) ); ?>"
        width="<?php echo esc_attr( $width ); ?>" height="<?php echo esc_attr( $height ); ?>"
        loading="lazy" decoding="async" alt="<?php echo esc_attr( $alt ); ?>">
    <?php if ( 'detail-rekrutmen' === $anchor ) : ?>
        <div class="hrd2-sample-sheet">
            <table>
                <caption>Cuplikan penilaian wawancara</caption>
                <thead><tr><th scope="col">Aspek kompetensi</th><th scope="col">Nilai</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Orientasi pada kualitas</th><td>4</td></tr>
                    <tr><th scope="row">Kerja sama tim</th><td>5</td></tr>
                </tbody>
            </table>
            <p>Contoh isian · Data ilustrasi</p>
        </div>
    <?php elseif ( 'detail-sop-kpi' === $anchor ) : ?>
        <div class="hrd2-sample-sheet hrd2-catalog-kpi-sheet">
            <table>
                <caption>Cuplikan template KPI Excel</caption>
                <thead><tr><th scope="col">Indikator</th><th scope="col">Target</th><th scope="col">Realisasi</th><th scope="col">Capaian</th></tr></thead>
                <tbody>
                    <tr><th scope="row">Ketepatan laporan</th><td>100%</td><td>95%</td><td>95%</td></tr>
                    <tr><th scope="row">Kelengkapan arsip</th><td>100%</td><td>98%</td><td>98%</td></tr>
                    <tr><th scope="row">Pembelian ulang pelanggan</th><td>60%</td><td>66%</td><td>110%</td></tr>
                </tbody>
            </table>
            <p>Contoh isian · Data ilustrasi</p>
        </div>
    <?php elseif ( 'detail-sop' === $anchor ) : ?>
        <div class="hrd2-document-sheet hrd2-sop-flow">
            <p><strong>Contoh alur SOP rekrutmen</strong></p>
            <ol><li>Kebutuhan</li><li>Seleksi</li><li>Wawancara</li><li>Keputusan</li></ol>
        </div>
    <?php elseif ( isset( $args['sample'] ) ) : ?>
        <div class="hrd2-document-sheet">
            <p class="hrd2-catalog-sample-title"><strong><?php echo esc_html( $args['sample']['title'] ); ?></strong></p>
            <dl>
                <?php foreach ( $args['sample']['rows'] as $label => $value ) : ?>
                    <div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <?php if ( 'detail-bonus-template' !== $anchor ) : ?>
                <p>Contoh isian · Data ilustrasi</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
