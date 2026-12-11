<?php
/**
 * Public title index of Bank Prompt HRD Expert Profesional.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$chapters = [
    'Strategi HR dan perencanaan tenaga kerja' => [
        'Merencanakan kebutuhan tenaga kerja',
        'Menyusun struktur organisasi dan uraian jabatan',
        'Menyusun strategi dan prioritas HR',
        'Menganalisis kesenjangan kapabilitas',
        'Menyusun rencana skenario tenaga kerja',
    ],
    'Rekrutmen dan seleksi' => [
        'Membuat permintaan tenaga kerja dan iklan lowongan',
        'Membuat alat seleksi dan wawancara',
        'Menyiapkan komunikasi kandidat dan penawaran',
        'Menyusun scorecard jabatan',
        'Membuat paket wawancara panel',
        'Meninjau pengalaman kandidat',
    ],
    'Onboarding dan administrasi personalia' => [
        'Menyusun onboarding karyawan',
        'Membuat SOP administrasi personalia dan HRIS',
        'Membuat peta proses layanan HR',
        'Membuat checklist audit berkas karyawan',
        'Membuat FAQ kebijakan HR',
    ],
    'Kehadiran, payroll, kompensasi, dan benefit' => [
        'Mengelola absensi, cuti, shift, dan lembur',
        'Membuat kontrol pemeriksaan payroll',
        'Meninjau struktur upah dan benefit',
        'Menganalisis penyebab selisih payroll',
        'Menyusun komunikasi perubahan kompensasi',
        'Meninjau kesetaraan dan konsistensi imbalan',
    ],
    'Kinerja, talent, dan pengembangan karier' => [
        'Menyusun KPI dan evaluasi kinerja',
        'Menyusun jalur karier, suksesi, dan rencana pengembangan',
        'Menyusun panduan percakapan kinerja',
        'Menyusun rencana perbaikan kinerja',
        'Menyusun kalibrasi kinerja',
        'Membuat rencana suksesi berbasis posisi kritis',
        'Menyusun program mentoring',
    ],
    'Pelatihan dan pengembangan' => [
        'Menyusun TNA dan program pelatihan',
        'Menilai efektivitas pelatihan',
        'Membuat desain kurikulum pelatihan',
        'Membuat matriks kompetensi dan asesmen',
        'Menghitung rencana evaluasi biaya dan manfaat pelatihan',
    ],
    'Hubungan kerja dan pengalaman karyawan' => [
        'Menangani pengaduan dan dokumentasi hubungan kerja',
        'Menyusun survei karyawan, kesejahteraan, atau materi K3',
        'Menyusun pertanyaan wawancara investigasi',
        'Membuat analisis akar masalah turnover',
        'Menyusun rencana tindak lanjut survei',
        'Membuat panduan fleksibilitas dan akomodasi kerja',
    ],
    'Kepatuhan, kebijakan, dan risiko' => [
        'Membuat register kepatuhan HR',
        'Menyusun analisis dampak kebijakan',
        'Membandingkan versi kebijakan',
        'Membuat register risiko proses HR',
    ],
    'People analytics dan pelaporan' => [
        'Menyusun laporan analitik HR',
        'Membuat kamus data dan definisi metrik HR',
        'Menyusun dashboard HR untuk pimpinan',
        'Membuat evaluasi program HR',
    ],
    'General Affairs dan offboarding' => [
        'Membuat checklist offboarding',
        'Membuat SOP General Affairs',
        'Menyusun katalog layanan GA',
        'Membuat evaluasi vendor',
        'Menyusun rencana pemeliharaan fasilitas',
        'Membuat rencana kesiapsiagaan operasional',
    ],
    'Penerapan AI yang bertanggung jawab di HR' => [
        'Membuat rencana uji coba ChatGPT di departemen HR',
        'Menilai kelayakan use case AI HR',
        'Membuat prosedur pemeriksaan output AI',
        'Membangun perpustakaan prompt HR',
        'Menyusun komunikasi penggunaan AI kepada karyawan',
        'Membuat evaluasi mutu dan insiden AI',
    ],
];
?>
<article class="hrd2-bonus-card hrd2-bonus-card--index">
    <h3 id="hrd2-prompt-index-title"><?php esc_html_e( 'Jelajahi daftar prompt', 'digitalproduk-theme' ); ?></h3>
    <p>
        <?php
        printf(
            esc_html__( '%1$d topik, %2$d judul prompt. Buka topik untuk melihat isinya.', 'digitalproduk-theme' ),
            count( $chapters ),
            array_sum( array_map( 'count', $chapters ) )
        );
        ?>
    </p>
    <div class="hrd2-prompt-index">
        <?php foreach ( $chapters as $chapter => $topics ) : ?>
            <details class="hrd2-prompt-chapter" name="hrd-starterpack-prompt-index"<?php echo array_key_first( $chapters ) === $chapter ? ' open' : ''; ?>>
                <summary>
                    <span class="hrd2-prompt-topic-label"><?php echo esc_html( $chapter ); ?></span>
                    <span class="hrd2-prompt-topic-count">
                        <?php printf( esc_html__( '%d prompt', 'digitalproduk-theme' ), count( $topics ) ); ?>
                    </span>
                </summary>
                <ul>
                    <?php foreach ( $topics as $topic ) : ?>
                        <li><?php echo esc_html( $topic ); ?></li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endforeach; ?>
    </div>
</article>
