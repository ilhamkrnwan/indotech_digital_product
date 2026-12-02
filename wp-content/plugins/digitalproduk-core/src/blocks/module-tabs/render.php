<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$default_modules = [
    [
        'id'      => 'rekrutmen',
        'title'   => 'Rekrutmen & Onboarding',
        'meta'    => 'Folder 01 • DOCX & XLSX',
        'summary' => 'Standarkan proses seleksi kandidat hingga hari pertama karyawan masuk.',
        'format'  => 'Word & Excel',
        'files'   => [
            [ 'name' => 'Template Job Description (30+ Posisi)', 'ext' => '.docx' ],
            [ 'name' => 'Form Screening CV & Pipeline Pelamar', 'ext' => '.xlsx' ],
            [ 'name' => 'Scorecard & Pertanyaan Interview Terstruktur', 'ext' => '.docx' ],
            [ 'name' => 'Offering Letter Resmi (Karyawan & Magang)', 'ext' => '.docx' ],
            [ 'name' => 'Checklist Onboarding Hari 1 sampai Bulan 3', 'ext' => '.xlsx' ],
            [ 'name' => 'Form Evaluasi Masa Percobaan (Probation)', 'ext' => '.docx' ],
        ],
    ],
    [
        'id'      => 'legal',
        'title'   => 'Kontrak & Legal HR',
        'meta'    => 'Folder 02 • Siap Edit',
        'summary' => 'Draft surat perjanjian kerja dan dokumen kedisiplinan yang rapi untuk disesuaikan aturan internal.',
        'format'  => 'Microsoft Word',
        'files'   => [
            [ 'name' => 'Perjanjian Kerja Waktu Tertentu (PKWT)', 'ext' => '.docx' ],
            [ 'name' => 'Perjanjian Kerja Waktu Tidak Tertentu (PKWTT)', 'ext' => '.docx' ],
            [ 'name' => 'Kontrak Kerja Freelance & Project-Based', 'ext' => '.docx' ],
            [ 'name' => 'Perjanjian Kerahasiaan Karyawan (NDA)', 'ext' => '.docx' ],
            [ 'name' => 'Template Surat Peringatan (SP 1, SP 2, SP 3)', 'ext' => '.docx' ],
            [ 'name' => 'Surat Keterangan Kerja (Paklaring) & Mutasi', 'ext' => '.docx' ],
        ],
    ],
    [
        'id'      => 'sop',
        'title'   => 'SOP & Peraturan Perusahaan',
        'meta'    => 'Folder 03 • Panduan Kerja',
        'summary' => 'Acuan tata tertib, izin, cuti, lembur, hingga prosedur pengunduran diri.',
        'format'  => 'Word & Google Docs',
        'files'   => [
            [ 'name' => 'Template Peraturan Perusahaan & Tata Tertib', 'ext' => '.docx' ],
            [ 'name' => 'SOP Pengajuan Cuti, Izin & Reimbursement', 'ext' => '.docx' ],
            [ 'name' => 'SOP Work From Home / Hybrid Working', 'ext' => '.docx' ],
            [ 'name' => 'Checklist Exit Interview & Serah Terima Aset', 'ext' => '.docx' ],
            [ 'name' => 'Form Berita Acara Pelanggaran Disiplin', 'ext' => '.docx' ],
            [ 'name' => 'Buku Saku Karyawan Baru (Employee Handbook)', 'ext' => '.docx' ],
        ],
    ],
    [
        'id'      => 'payroll',
        'title'   => 'Payroll, Absensi & KPI',
        'meta'    => 'Folder 04 • Rumus Otomatis',
        'summary' => 'Spreadsheet dengan formula otomatis untuk rekap kehadiran, gaji, lembur, dan penilaian kinerja.',
        'format'  => 'Excel & Sheets',
        'files'   => [
            [ 'name' => 'Kalkulator Payroll & Slip Gaji Otomatis', 'ext' => '.xlsx' ],
            [ 'name' => 'Tracker Absensi, Keterlambatan & Sisa Cuti', 'ext' => '.xlsx' ],
            [ 'name' => 'Template Perhitungan Lembur & Potongan', 'ext' => '.xlsx' ],
            [ 'name' => 'Form Penilaian KPI per Divisi', 'ext' => '.xlsx' ],
            [ 'name' => 'Template Evaluasi Kinerja Tahunan (360)', 'ext' => '.xlsx' ],
            [ 'name' => 'Database Karyawan & Masa Kontrak', 'ext' => '.xlsx' ],
        ],
    ],
];

$modules = $default_modules;
if ( ! empty( $attributes['modulesJson'] ) ) {
    $decoded = json_decode( (string) $attributes['modulesJson'], true );
    if ( is_array( $decoded ) && ! empty( $decoded ) ) {
        $modules = $decoded;
    }
}

$heading    = $attributes['heading'] ?? 'Isi Folder HRD Starterpack';
$subheading = $attributes['subheading'] ?? '';
$uid        = wp_unique_id( 'dp-mod-' );

$wrapper_attributes = get_block_wrapper_attributes( [ 'class' => 'dp-module-tabs' ] );
?>
<div <?php echo $wrapper_attributes; ?>>
    <div class="dp-modules-header">
        <h2><?php echo esc_html( $heading ); ?></h2>
        <?php if ( $subheading ) : ?>
            <p><?php echo esc_html( $subheading ); ?></p>
        <?php endif; ?>
    </div>

    <div class="dp-modules-shell">
        <div class="dp-tablist" role="tablist" aria-label="<?php echo esc_attr( $heading ); ?>">
            <?php foreach ( $modules as $idx => $mod ) :
                $tab_id   = $uid . '-tab-' . $idx;
                $panel_id = $uid . '-panel-' . $idx;
                $active   = $idx === 0;
                ?>
                <button type="button"
                        role="tab"
                        id="<?php echo esc_attr( $tab_id ); ?>"
                        aria-controls="<?php echo esc_attr( $panel_id ); ?>"
                        aria-selected="<?php echo $active ? 'true' : 'false'; ?>"
                        tabindex="<?php echo $active ? '0' : '-1'; ?>"
                        class="dp-tab-btn <?php echo $active ? 'is-active' : ''; ?>">
                    <span class="dp-tab-title"><?php echo esc_html( $mod['title'] ?? '' ); ?></span>
                    <span class="dp-tab-meta"><?php echo esc_html( $mod['meta'] ?? '' ); ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="dp-panels">
            <?php foreach ( $modules as $idx => $mod ) :
                $tab_id   = $uid . '-tab-' . $idx;
                $panel_id = $uid . '-panel-' . $idx;
                $active   = $idx === 0;
                ?>
                <div role="tabpanel"
                     id="<?php echo esc_attr( $panel_id ); ?>"
                     aria-labelledby="<?php echo esc_attr( $tab_id ); ?>"
                     class="dp-panel <?php echo $active ? 'is-active' : ''; ?>"
                     <?php echo $active ? '' : 'hidden'; ?>>
                    <div class="dp-panel-head">
                        <div>
                            <h3><?php echo esc_html( $mod['title'] ?? '' ); ?></h3>
                            <p><?php echo esc_html( $mod['summary'] ?? '' ); ?></p>
                        </div>
                        <?php if ( ! empty( $mod['format'] ) ) : ?>
                            <span class="dp-panel-format"><?php echo esc_html( $mod['format'] ); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ( ! empty( $mod['files'] ) && is_array( $mod['files'] ) ) : ?>
                        <ul class="dp-file-list">
                            <?php foreach ( $mod['files'] as $file ) : ?>
                                <li>
                                    <span><?php echo esc_html( $file['name'] ?? '' ); ?></span>
                                    <?php if ( ! empty( $file['ext'] ) ) : ?>
                                        <span class="dp-file-ext"><?php echo esc_html( $file['ext'] ); ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
