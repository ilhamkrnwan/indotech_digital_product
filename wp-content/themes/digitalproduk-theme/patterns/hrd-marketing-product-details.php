<?php
/**
 * Title: Isi HRD Starterpack
 * Slug: digitalproduk/hrd-marketing-product-details
 * Categories: digitalproduk-landing
 * Inserter: no
 */

$categories = [
    [
        'anchor' => 'detail-rekrutmen',
        'title'  => 'Rekrutmen dan seleksi',
        'image'  => [ 'hrd-team-720.webp', 720, 480, 'Dua staf HR meninjau berkas kandidat.' ],
        'items'  => [
            [ 'Panduan Hiring Mastery', 'PDF', 'Alur rekrutmen dari penyaringan CV hingga keputusan seleksi.' ],
            [ 'Form permintaan tenaga kerja', [ 'DOCX', 'PDF' ] ],
            [ 'Analisis jabatan dan deskripsi pekerjaan', [ 'DOCX', 'PDF' ] ],
            [ 'Contoh iklan lowongan per departemen', 'PDF' ],
            [ 'Daftar pelacakan kandidat dan lembar penyaringan CV', 'PDF' ],
            [ 'Panduan wawancara STAR dan bank pertanyaan kompetensi', [ 'DOCX', 'PDF' ] ],
            [ 'Lembar tugas seleksi dan rubrik penilaian', 'PDF' ],
            [ 'Kuesioner pemeriksaan referensi kandidat', 'PDF' ],
            [ 'Scorecard kandidat dan form penilaian wawancara', [ 'XLSX', 'PDF' ] ],
            [ 'Persetujuan dan surat penawaran kerja', [ 'DOC', 'PDF' ] ],
            [ 'Rencana rekrutmen karyawan baru', 'XLSX' ],
            [ 'SOP seleksi karyawan', 'DOCX' ],
        ],
    ],
    [
        'anchor' => 'detail-onboarding',
        'title'  => 'Onboarding dan administrasi personalia',
        'image'  => [ 'hrd-coordinator-720.webp', 720, 720, 'Staf HR meninjau dokumen personalia.' ],
        'sample' => [
            'title' => 'Rencana onboarding',
            'rows'  => [
                'Hari ke-30' => 'Tinjau orientasi dan tugas awal',
                'Hari ke-60' => 'Evaluasi progres pekerjaan',
                'Hari ke-90' => 'Bahas hasil masa percobaan',
            ],
        ],
        'items'  => [
            [ 'Buku saku onboarding', 'PDF', 'Panduan orientasi dan pendampingan hingga hari ke-90.' ],
            [ 'Checklist persiapan sebelum mulai bekerja', 'PDF' ],
            [ 'Email sambutan dan agenda orientasi hari pertama', 'PDF' ],
            [ 'Checklist minggu pertama dan surat tugas pendamping', 'PDF' ],
            [ 'Rencana kerja dan evaluasi 30, 60, dan 90 hari', 'PDF' ],
            [ 'Form permintaan akses dan berita acara serah terima aset', 'PDF' ],
            [ 'Form perubahan data dan checklist berkas personalia', 'PDF' ],
            [ 'Form evaluasi masa percobaan', 'XLSX' ],
            [ 'Form cuti, izin, dan koreksi absensi', [ 'DOCX', 'PDF' ] ],
            [ 'Form pengangkatan karyawan tetap', 'XLSX' ],
        ],
    ],
    [
        'anchor' => 'detail-administrasi',
        'title'  => 'Kontrak kerja dan pembinaan',
        'image'  => [ 'hrd-practitioner-720.webp', 720, 720, 'Staf HR memegang map dokumen kerja.' ],
        'sample' => [
            'title' => 'Draf kontrak PKWT',
            'rows'  => [
                'Perusahaan' => 'Nama badan usaha',
                'Karyawan'   => 'Identitas pihak kedua',
            ],
        ],
        'items'  => [
            [ 'HR Legal Kit', 'PDF', 'Contoh dokumen hubungan kerja beserta contoh isian.' ],
            [ 'Draf perjanjian kerja waktu tertentu (PKWT)', 'DOCX' ],
            [ 'Draf perjanjian kerja waktu tidak tertentu (PKWTT)', 'DOCX' ],
            [ 'Contoh perjanjian kerja harian', 'PDF' ],
            [ 'Draf adendum perjanjian kerja', 'DOCX' ],
            [ 'Surat pengangkatan atau penempatan karyawan', [ 'DOCX', 'PDF' ] ],
            [ 'Lembar persetujuan penerbitan dokumen', 'PDF' ],
            [ 'Undangan klarifikasi dan berita acara pemeriksaan', [ 'DOCX', 'PDF' ] ],
            [ 'Surat peringatan SP1, SP2, dan SP3', 'DOCX' ],
            [ 'Form rencana perbaikan perilaku', 'PDF' ],
            [ 'Draf peraturan perusahaan', 'DOCX' ],
        ],
    ],
    [
        'anchor' => 'detail-offboarding',
        'title'  => 'Offboarding dan pengelolaan arsip',
        'image'  => [ 'hrd-operations-720.webp', 720, 720, 'Staf operasional membawa map arsip.' ],
        'sample' => [
            'title' => 'Checklist exit clearance',
            'rows'  => [
                'Pekerjaan' => 'Serahkan tugas dan dokumen',
                'Aset'      => 'Kembalikan perangkat kerja',
                'Akses'     => 'Konfirmasi penutupan akun',
            ],
        ],
        'items'  => [
            [ 'Pemberitahuan berakhirnya PKWT', 'PDF' ],
            [ 'Surat pengunduran diri dan konfirmasi penerimaan', [ 'DOCX', 'PDF' ] ],
            [ 'Paklaring atau surat keterangan kerja', 'DOCX' ],
            [ 'Checklist exit clearance', 'PDF' ],
            [ 'Form serah terima pekerjaan, aset, dan akses', 'PDF' ],
            [ 'Daftar induk dokumen personalia', 'PDF' ],
            [ 'Daftar pantau masa kontrak dan form peminjaman arsip', 'PDF' ],
        ],
    ],
    [
        'anchor' => 'detail-payroll',
        'title'  => 'Penggajian dan remunerasi',
        'image'  => [ 'previews/rekrutmen-dan-payroll-480.webp', 480, 480, 'Pratinjau paket rekrutmen dan payroll, termasuk slip gaji.' ],
        'sample' => [
            'title' => 'Draf slip gaji',
            'rows'  => [
                'Gaji pokok'      => 'Rp5.000.000',
                'Tunjangan'       => 'Rp500.000',
                'Potongan'        => 'Rp250.000',
                'Jumlah diterima' => 'Rp5.250.000',
            ],
        ],
        'items'  => [
            [ 'Panduan sistem penggajian dan remunerasi', 'PDF' ],
            [ 'Contoh struktur dan skala gaji', [ 'XLSX', 'PDF' ] ],
            [ 'Simulasi gaji pokok, tunjangan, lembur, dan potongan', [ 'XLSX', 'PDF' ] ],
            [ 'Form permintaan dan rekap lembur', [ 'XLS', 'PDF' ] ],
            [ 'Form pengajuan kasbon dan koreksi payroll', 'PDF' ],
            [ 'Daftar payroll dan contoh slip gaji', [ 'DOCX', 'PDF' ] ],
            [ 'Form kenaikan gaji dan pemberian bonus', 'XLSX' ],
        ],
    ],
    [
        'anchor' => 'detail-sop-kpi',
        'title'  => 'KPI dan penilaian kinerja',
        'image'  => [ 'kpi-review-dashboard-480.webp', 480, 360, 'Ilustrasi lembar kerja KPI dengan grafik target dan realisasi.' ],
        'items'  => [
            [ 'E-book KPI Praktis dan Master Kit Penilaian Kinerja', 'PDF' ],
            [ 'Kamus indikator KPI per jabatan', 'XLSX', 'Termasuk contoh untuk staf gudang dan manajer pemasaran.' ],
            [ 'Contoh scorecard untuk berbagai jabatan', [ 'XLSX', 'PDF' ] ],
            [ 'Template KPI dengan target, realisasi, dan bobot', 'XLSX' ],
            [ 'Rumus capaian dan skor tertimbang', 'XLSX' ],
            [ 'Lembar pemantauan Januari–Desember', 'XLSX' ],
            [ 'Form penilaian kinerja karyawan', 'XLSX' ],
            [ 'Rencana pengembangan individu dan perbaikan kinerja', 'PDF' ],
            [ 'Form pemantauan KPI', 'XLSX' ],
        ],
    ],
    [
        'anchor' => 'detail-pelatihan',
        'title'  => 'Pelatihan dan pengembangan',
        'image'  => [ 'kpi-review-actions-480.webp', 480, 360, 'Tim mendiskusikan rencana tindak lanjut bersama.' ],
        'sample' => [
            'title' => 'Analisis kebutuhan pelatihan',
            'rows'  => [
                'Kebutuhan' => 'Laporan bulanan yang akurat',
                'Peserta'   => 'Tim administrasi',
                'Evaluasi'  => 'Bandingkan hasil sebelum dan sesudah',
            ],
        ],
        'items'  => [
            [ 'Panduan Training & Development', 'PDF' ],
            [ 'Form analisis kebutuhan pelatihan (TNA)', 'PDF' ],
            [ 'Matriks rencana dan prioritas pelatihan per divisi', [ 'XLSX', 'PDF' ] ],
            [ 'Rencana pelatihan tahunan dan anggaran', [ 'XLSX', 'PDF' ] ],
            [ 'Form pemahaman materi dan kepuasan peserta', 'XLSX' ],
            [ 'Form rencana penerapan hasil pelatihan', 'XLSX' ],
            [ 'Form perbandingan kinerja sebelum dan sesudah pelatihan', 'XLSX' ],
        ],
    ],
    [
        'anchor' => 'detail-sop',
        'title'  => 'SOP HRD, GA, dan operasional lintas divisi',
        'image'  => [ 'previews/sop-dan-kpi-480.webp', 480, 480, 'Pratinjau paket SOP lintas divisi dan kamus KPI.' ],
        'items'  => [
            [ 'Manual Induk 65 SOP HRD, GA, dan lintas divisi', 'PDF' ],
            [ 'Kerangka SOP dan riwayat perubahan dokumen', 'PDF' ],
            [ 'Daftar pantau SOP dan jadwal peninjauan', 'XLSX' ],
            [ 'SOP rekrutmen, onboarding, dan pembaruan data', [ 'DOCX', 'PDF' ] ],
            [ 'SOP absensi, cuti, lembur, dan penggajian', [ 'DOCX', 'PDF' ] ],
            [ 'SOP pembelian ATK dan pengelolaan vendor', [ 'DOCX', 'PDF' ] ],
            [ 'SOP penerimaan barang dan pemeriksaan stok', [ 'DOCX', 'PDF' ] ],
            [ 'SOP kas kecil dan penggantian biaya', 'PDF' ],
        ],
    ],
    [
        'anchor' => 'detail-bank-prompt',
        'title'  => 'Bank Prompt AI untuk pekerjaan HRD',
        'image'  => [ 'previews/ringkasan-paket-480.webp', 480, 480, 'Ringkasan paket yang mencantumkan e-book HRD dan prompt AI.' ],
        'sample' => [
            'title' => 'Contoh penggunaan prompt',
            'rows'  => [
                'Pekerjaan' => 'Menyiapkan wawancara terstruktur',
                'Masukan'   => 'Jabatan dan kompetensi yang dinilai',
                'Hasil'     => 'Pertanyaan STAR dan rubrik penilaian',
            ],
        ],
        'items'  => [
            [ 'Perencanaan kebutuhan tenaga kerja', [ 'DOCX', 'PDF' ] ],
            [ 'Deskripsi pekerjaan dan publikasi lowongan', [ 'DOCX', 'PDF' ] ],
            [ 'Pertanyaan wawancara STAR dan rubrik penilaian', [ 'DOCX', 'PDF' ] ],
            [ 'Agenda orientasi dan rencana 30, 60, dan 90 hari', [ 'DOCX', 'PDF' ] ],
            [ 'Analisis kehadiran, lembur, dan payroll', [ 'DOCX', 'PDF' ] ],
            [ 'Penyusunan KPI dan tindak lanjut evaluasi', [ 'DOCX', 'PDF' ] ],
            [ 'Analisis kebutuhan dan evaluasi pelatihan', [ 'DOCX', 'PDF' ] ],
        ],
    ],
    [
        'anchor' => 'detail-bonus-template',
        'title'  => 'Bonus template HRD dan operasional',
        'image'  => [ 'previews/format-dan-akses-480.webp', 480, 480, 'Pratinjau paket dengan template Word dan Excel yang dapat diedit.' ],
        'sample' => [
            'title' => 'Contoh jenis template bonus',
            'rows'  => [
                'HRD'        => 'Pengelolaan karyawan',
                'Persediaan' => 'Pencatatan stok',
                'Penjualan'  => 'Dashboard penjualan',
                'Proyek'     => 'Pemantauan status proyek',
            ],
        ],
        'items'  => [
            [ 'Form usulan promosi dan promosi jabatan', 'XLSX' ],
            [ 'Rencana program kerja HR', 'XLS' ],
            [ 'Form penilaian wawancara berbasis kompetensi', 'XLSX' ],
            [ 'Template pengelolaan data karyawan', 'XLSX' ],
            [ 'Template persediaan dan operasional produksi', 'XLSX' ],
            [ 'Dashboard penjualan dan template pemasaran', 'XLSX' ],
            [ 'Dashboard manajemen proyek', 'XLSX' ],
        ],
    ],
];
?>
<!-- wp:group {"tagName":"section","className":"hrd2-copy-section hrd2-package-catalog","anchor":"daftar-isi-hrdkit","layout":{"type":"default"}} -->
<section id="daftar-isi-hrdkit" class="wp-block-group hrd2-copy-section hrd2-package-catalog">
    <!-- wp:group {"className":"editorial-shell hrd2-copy-shell","layout":{"type":"default"}} -->
    <div class="wp-block-group editorial-shell hrd2-copy-shell">
        <!-- wp:heading -->
        <h2 class="wp-block-heading">Apa saja yang akan Anda pelajari?</h2>
        <!-- /wp:heading -->
        <!-- wp:paragraph -->
        <p>Buka kategori sesuai tugas Anda untuk melihat panduan, template, dan contoh isian. Label format menunjukkan berkas sumber, termasuk untuk contoh yang ada di dalam panduan.</p>
        <!-- /wp:paragraph -->

        <?php foreach ( $categories as $index => $category ) : ?>
            <?php if ( 8 === $index ) : ?>
                <!-- wp:heading {"level":3,"className":"hrd2-catalog-bonus-title"} -->
                <h3 class="wp-block-heading hrd2-catalog-bonus-title">Apa saja materi tambahannya?</h3>
                <!-- /wp:heading -->
            <?php endif; ?>
            <?php
            $anchor = $category['anchor'];
            $class = 'hrd2-catalog-panel';
            if ( $index >= 8 ) {
                $class .= ' hrd2-catalog-panel--bonus';
            }
            $attributes = [ 'anchor' => $anchor, 'className' => $class ];
            if ( 0 === $index ) {
                $attributes['showContent'] = true;
            }
            ?>
            <!-- wp:details <?php echo wp_json_encode( $attributes ); ?> -->
            <details class="wp-block-details <?php echo esc_attr( $class ); ?>" id="<?php echo esc_attr( $anchor ); ?>" name="hrd-starterpack-catalog"<?php echo 0 === $index ? ' open' : ''; ?>>
                <summary><?php echo esc_html( $category['title'] ); ?></summary>
                <!-- wp:group {"className":"hrd2-catalog-panel-body","layout":{"type":"default"}} -->
                <div class="wp-block-group hrd2-catalog-panel-body">
                    <!-- wp:html -->
                    <?php get_template_part( 'template-parts/hrd-marketing-catalog-preview', null, $category ); ?>
                    <!-- /wp:html -->

                    <!-- wp:group {"className":"hrd2-catalog-files","layout":{"type":"default"}} -->
                    <div class="wp-block-group hrd2-catalog-files">
                        <!-- wp:paragraph {"className":"hrd2-catalog-list-title"} -->
                        <p class="hrd2-catalog-list-title"><strong><?php echo 'detail-bank-prompt' === $anchor ? 'Topik Bank Prompt AI' : 'Panduan dan template'; ?></strong></p>
                        <!-- /wp:paragraph -->
                        <!-- wp:list {"className":"hrd2-detail-files"} -->
                        <ul class="wp-block-list hrd2-detail-files">
                            <?php foreach ( $category['items'] as $item ) : ?>
                                <?php
                                [ $label, $formats ] = $item;
                                $description = $item[2] ?? '';
                                ?>
                                <!-- wp:list-item -->
                                <li><strong><?php echo esc_html( $label ); ?></strong> <span class="hrd2-file-formats"><?php foreach ( (array) $formats as $format ) : ?><span class="hrd2-file-format hrd2-file-format--<?php echo esc_attr( strtolower( $format ) ); ?>"><?php echo esc_html( $format ); ?></span> <?php endforeach; ?></span><?php if ( $description ) : ?> <span class="hrd2-file-description"><?php echo esc_html( $description ); ?></span><?php endif; ?></li>
                                <!-- /wp:list-item -->
                            <?php endforeach; ?>
                        </ul>
                        <!-- /wp:list -->
                        <?php if ( 'detail-bank-prompt' === $anchor ) : ?>
                            <!-- wp:paragraph {"className":"hrd2-catalog-more"} -->
                            <p class="hrd2-catalog-more"><a href="#hrd2-prompt-index-title">Lihat indeks lengkap Bank Prompt AI</a></p>
                            <!-- /wp:paragraph -->
                        <?php endif; ?>
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </details>
            <!-- /wp:details -->
        <?php endforeach; ?>
    </div>
    <!-- /wp:group -->
</section>
<!-- /wp:group -->
