<?php
/**
 * Title: HRD Starterpack — Landing Editorial
 * Slug: digitalproduk/landing-hrd-starterpack
 * Categories: digitalproduk-landing
 * Block Types: core/post-content
 */
$checkout_url = add_query_arg( [ 'product' => 'hrd-starterpack', 'locked' => '1' ], home_url( '/checkout/' ) );
?>
<!-- wp:group {"layout":{"type":"default"},"className":"dp-hrd"} -->
<div class="wp-block-group dp-hrd">
<!-- wp:group {"layout":{"type":"default"},"tagName":"section","className":"editorial-hero","anchor":"top"} -->
<section id="top" class="wp-block-group editorial-hero">
<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell"} -->
<div class="wp-block-group editorial-shell">
<!-- wp:group {"layout":{"type":"default"},"className":"hero-copy"} -->
<div class="wp-block-group hero-copy">
<!-- wp:heading {"level":1,"className":"dp-hrd-title","anchor":"hrd-title"} -->
<h1 id="hrd-title" class="wp-block-heading dp-hrd-title">Satu paket untuk<br>kerja HRD harianmu.</h1>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"default"},"className":"editorial-avatars hero-avatars"} -->
<div class="wp-block-group editorial-avatars hero-avatars">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-operations-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-practitioner-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-generalist-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"hero-description"} -->
<p class="hero-description">E-book HRD 2027, bank prompt AI, dan 3.000+ template siap edit. Akses lewat satu folder Google Drive.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"hero-feature"} -->
<div class="wp-block-group hero-feature">
<!-- wp:group {"layout":{"type":"default"},"className":"hero-feature-frame"} -->
<div class="wp-block-group hero-feature-frame">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"hero-media"} -->
<figure class="wp-block-image size-full hero-media"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/hero-hrd-lineart.webp' ) ); ?>" alt="Ilustrasi praktisi HRD berjilbab membawa map dokumen di kantor"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"},"className":"hero-feature-action"} -->
<div class="wp-block-group hero-feature-action">
<!-- wp:paragraph -->
<p>HRD Starterpack<br>Word, Excel &amp; PDF</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-editorial-cta"} -->
<div class="wp-block-button dp-editorial-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>">Lihat checkout</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:list {"className":"hero-labels"} -->
<ul class="wp-block-list hero-labels"><!-- wp:list-item -->
<li>E-book 2027</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Bank Prompt AI</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Google Drive</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"tagName":"section","className":"editorial-index","anchor":"isi-paket"} -->
<section id="isi-paket" class="wp-block-group editorial-index">
<!-- wp:list {"className":"capability-rail"} -->
<ul class="wp-block-list capability-rail"><!-- wp:list-item -->
<li>E-book HRD 2027</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Bank Prompt AI</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Form SDM 01–48</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>13 Kamus KPI</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>SOP 18 Divisi</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell"} -->
<div class="wp-block-group editorial-shell">
<!-- wp:group {"layout":{"type":"default"},"className":"index-meta"} -->
<div class="wp-block-group index-meta">
<!-- wp:heading -->
<h2 class="wp-block-heading">Isi HRD Starterpack</h2>
<!-- /wp:heading -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-meta-right"} -->
<div class="wp-block-group index-meta-right">
<!-- wp:html -->
<ul class="index-tool-stack" aria-label="Kompatibel dengan Google Drive, Gemini, Claude, dan ChatGPT">
<li class="index-tool-chip" title="Google Drive">
<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/logos/google-drive.svg' ) ); ?>" alt="Google Drive" width="22" height="22" loading="lazy"/>
</li>
<li class="index-tool-chip" title="Gemini">
<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/logos/gemini.svg' ) ); ?>" alt="Gemini" width="22" height="22" loading="lazy"/>
</li>
<li class="index-tool-chip" title="Claude">
<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/logos/claude.svg' ) ); ?>" alt="Claude" width="22" height="22" loading="lazy"/>
</li>
<li class="index-tool-chip" title="ChatGPT">
<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/logos/chatgpt.svg' ) ); ?>" alt="ChatGPT" width="22" height="22" loading="lazy"/>
</li>
</ul>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>3 folder utama<br>di Google Drive</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-stage"} -->
<div class="wp-block-group index-stage">
<!-- wp:html -->
<p class="index-statement" id="dp-index-statement">Semua kebutuhan kerja HRD <span class="index-inline-signal" aria-hidden="true"><i></i><i></i><i></i></span> dari e-book 2027, panduan rekrutmen <span class="index-inline-badge index-inline-badge-lime">Prompt AI</span> Form SDM 01–48 <span class="index-inline-icon" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h7l4 4v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/><path d="M12 3v4h4"/><path d="M7.5 11.5h5M7.5 14.5h3.5"/></svg></span> hingga <span class="index-inline-badge index-inline-badge-cyan">3.000+ SOP &amp; KPI</span> siap edit di Word dan Excel.</p>
<!-- /wp:html -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"index-portrait index-portrait-crop"} -->
<figure class="wp-block-image size-full index-portrait index-portrait-crop"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-practitioner-lineart.webp' ) ); ?>" alt="Ilustrasi spesialis HRD berkacamata memegang buku catatan di kantor"/><figcaption class="wp-element-caption">Siap edit di Word &amp; Excel</figcaption></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-bottom"} -->
<div class="wp-block-group index-bottom">
<!-- wp:group {"layout":{"type":"default"},"className":"index-trust-col"} -->
<div class="wp-block-group index-trust-col">
<!-- wp:group {"layout":{"type":"default"},"className":"index-companion-wrap"} -->
<div class="wp-block-group index-companion-wrap">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"index-companion"} -->
<figure class="wp-block-image size-full index-companion"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-operations-lineart.webp' ) ); ?>" alt="Ilustrasi koordinator HRD menyortir folder dan dokumen kerja di meja kantor"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"index-companion-badge"} -->
<p class="index-companion-badge">3 Folder Utama · Google Drive</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-validation"} -->
<div class="wp-block-group index-validation">
<!-- wp:html -->
<div class="index-validation-mark" aria-hidden="true">
<svg viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3l9 3.8v7.2c0 6-3.8 10.8-9 13-5.2-2.2-9-7-9-13V6.8L16 3z"/><path d="M11.5 16.2l3 3 6-6.2"/></svg>
</div>
<!-- /wp:html -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-validation-copy"} -->
<div class="wp-block-group index-validation-copy">
<!-- wp:heading {"level":3,"className":"index-validation-title"} -->
<h3 class="wp-block-heading index-validation-title">Diriset tim HRD profesional berpengalaman</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"index-validation-text"} -->
<p class="index-validation-text">Seluruh template, SOP, dan form disusun dari praktik kerja tim HRD berpengalaman agar langsung siap edit tanpa susun dari nol.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:list {"className":"index-validation-pills"} -->
<ul class="wp-block-list index-validation-pills"><!-- wp:list-item -->
<li>Word, Excel &amp; PDF</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Sekali bayar</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-showcase"} -->
<div class="wp-block-group index-showcase">
<!-- wp:group {"layout":{"type":"default"},"className":"folder-showcase-head"} -->
<div class="wp-block-group folder-showcase-head">
<!-- wp:group {"layout":{"type":"default"},"className":"folder-showcase-lead"} -->
<div class="wp-block-group folder-showcase-lead">
<!-- wp:heading {"level":3,"className":"folder-showcase-title"} -->
<h3 class="wp-block-heading folder-showcase-title">Buka folder, cek isi siap pakainya.</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"folder-showcase-sub"} -->
<p class="folder-showcase-sub">Klik salah satu folder untuk masuk dan melihat file di dalamnya.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"folder-browser"} -->
<div class="wp-block-group folder-browser">
<!-- wp:html -->
<div class="folder-deck" id="dp-folder-deck" role="group" aria-label="Pilih folder produk HRD Starterpack">
<button type="button" class="folder-card folder-card-lime" data-folder-index="0" data-folder-name="01 E-book HRD">
<span class="folder-card-peek" aria-hidden="true"></span>
<span class="folder-card-head">
<span class="folder-card-num">01</span>
<span class="folder-card-ext">PDF · XLSX</span>
</span>
<span class="folder-card-graphic" aria-hidden="true">
<svg viewBox="0 0 64 40" fill="none"><rect x="2" y="6" width="26" height="30" rx="4" fill="currentColor" opacity="0.14"/><path d="M8 14h14M8 20h10M8 26h12" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><rect x="33" y="10" width="28" height="24" rx="4" fill="currentColor" opacity="0.22"/><path d="M39 27v-7M45 27v-11M51 27v-5" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg>
</span>
<strong class="folder-card-title">E-book HRD</strong>
<span class="folder-card-meta">Panduan rekrutmen &amp; onboarding · Buka folder</span>
</button>

<button type="button" class="folder-card folder-card-cyan" data-folder-index="1" data-folder-name="02 Prompt AI">
<span class="folder-card-peek" aria-hidden="true"></span>
<span class="folder-card-head">
<span class="folder-card-num">02</span>
<span class="folder-card-ext">DOCX · MD</span>
</span>
<span class="folder-card-graphic" aria-hidden="true">
<svg viewBox="0 0 64 40" fill="none"><rect x="3" y="6" width="58" height="13" rx="6.5" fill="currentColor" opacity="0.18"/><circle cx="11" cy="12.5" r="2.5" fill="currentColor"/><path d="M18 12.5h22" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/><rect x="10" y="23" width="44" height="12" rx="4" fill="currentColor" opacity="0.12"/><path d="M16 29h18M40 29h8" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"/></svg>
</span>
<strong class="folder-card-title">Prompt AI</strong>
<span class="folder-card-meta">Untuk job desc, wawancara &amp; KPI · Buka folder</span>
</button>

<button type="button" class="folder-card folder-card-paper" data-folder-index="2" data-folder-name="03 Form SDM">
<span class="folder-card-peek" aria-hidden="true"></span>
<span class="folder-card-head">
<span class="folder-card-num">03</span>
<span class="folder-card-ext">DOCX · VIDEO</span>
</span>
<span class="folder-card-graphic" aria-hidden="true">
<svg viewBox="0 0 64 40" fill="none"><rect x="3" y="7" width="32" height="26" rx="4" fill="currentColor" opacity="0.14"/><path d="M9 14h20M9 20h14M9 26h18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><rect x="39" y="10" width="22" height="20" rx="4" fill="currentColor" opacity="0.22"/><path d="M48 16l7 4-7 4v-8z" fill="currentColor"/></svg>
</span>
<strong class="folder-card-title">Form SDM</strong>
<span class="folder-card-meta">Form 01–48 · Buka folder</span>
</button>

<button type="button" class="folder-card folder-card-sky" data-folder-index="3" data-folder-name="04 SOP &amp; KPI">
<span class="folder-card-peek" aria-hidden="true"></span>
<span class="folder-card-head">
<span class="folder-card-num">04</span>
<span class="folder-card-ext">18 DIVISI</span>
</span>
<span class="folder-card-graphic" aria-hidden="true">
<svg viewBox="0 0 64 40" fill="none"><circle cx="11" cy="11" r="3" fill="currentColor"/><circle cx="21" cy="11" r="3" fill="currentColor" opacity="0.45"/><circle cx="31" cy="11" r="3" fill="currentColor"/><circle cx="11" cy="21" r="3" fill="currentColor" opacity="0.45"/><circle cx="21" cy="21" r="3" fill="currentColor"/><circle cx="31" cy="21" r="3" fill="currentColor" opacity="0.45"/><path d="M41 27a11 11 0 0 1 18-8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><circle cx="51" cy="26" r="3" fill="currentColor"/></svg>
</span>
<strong class="folder-card-title">SOP &amp; KPI</strong>
<span class="folder-card-meta">3.000+ file · Buka folder</span>
</button>
</div>
<!-- /wp:html -->

<!-- wp:group {"layout":{"type":"default"},"className":"folder-stage"} -->
<div class="wp-block-group folder-stage" id="dp-folder-stage" hidden>
<!-- wp:html -->
<div class="folder-toolbar">
<div class="folder-toolbar-left">
<button type="button" class="folder-back-btn" id="dp-folder-back">
<svg aria-hidden="true" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.5 15l-5-5 5-5"/></svg>
<span>Kembali</span>
</button>
<span class="folder-breadcrumb" id="dp-folder-breadcrumb">Google Drive / 01 E-book HRD</span>
</div>
<button type="button" class="folder-shuffle-btn" id="dp-folder-shuffle" aria-controls="dp-folder-items">
<svg class="folder-shuffle-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3h5v5"/><path d="M4 20L21 3"/><path d="M21 16v5h-5"/><path d="M15 15l6 6"/><path d="M4 4l5 5"/></svg>
<span>Acak isi</span>
</button>
</div>
<!-- /wp:html -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-panels"} -->
<div class="wp-block-group index-panels">
<!-- wp:group {"layout":{"type":"default"},"className":"index-detail","anchor":"paket-1"} -->
<div id="paket-1" class="wp-block-group index-detail">
<!-- wp:heading {"level":3,"className":"index-panel-title"} -->
<h3 class="wp-block-heading index-panel-title">E-book HRD</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"index-summary"} -->
<p class="index-summary">Panduan rekrutmen, onboarding, legal HR, dan SOP HRD/GA, lengkap dengan workbook Excel untuk menyusun remunerasi.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"index-pills"} -->
<ul class="wp-block-list index-pills"><!-- wp:list-item -->
<li>Hiring &amp; Legal</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>65 SOP HRD/GA</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Workbook Excel</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-detail","anchor":"paket-2"} -->
<div id="paket-2" class="wp-block-group index-detail">
<!-- wp:heading {"level":3,"className":"index-panel-title"} -->
<h3 class="wp-block-heading index-panel-title">Prompt AI</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"index-summary"} -->
<p class="index-summary">Gunakan prompt untuk menyusun deskripsi pekerjaan, pertanyaan wawancara, dan KPI. Tersedia dalam format PDF, DOCX, dan Markdown.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"index-pills"} -->
<ul class="wp-block-list index-pills"><!-- wp:list-item -->
<li>Prompt Expert</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Siap Edit Word</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Drafting Cepat</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-detail","anchor":"paket-3"} -->
<div id="paket-3" class="wp-block-group index-detail">
<!-- wp:heading {"level":3,"className":"index-panel-title"} -->
<h3 class="wp-block-heading index-panel-title">Form SDM</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"index-summary"} -->
<p class="index-summary">Form 01–48 plus Employee System dan video panduan untuk wawancara, probation, hingga grading gaji.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"index-pills"} -->
<ul class="wp-block-list index-pills"><!-- wp:list-item -->
<li>Form 01–48</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Salary Grading</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Video Tutorial</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"index-detail","anchor":"paket-4"} -->
<div id="paket-4" class="wp-block-group index-detail">
<!-- wp:heading {"level":3,"className":"index-panel-title"} -->
<h3 class="wp-block-heading index-panel-title">SOP &amp; KPI</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"index-summary"} -->
<p class="index-summary">3.000+ file siap edit: 13 kamus KPI jabatan, 259 SOP 18 divisi, dashboard, dan slide presentasi.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"index-pills"} -->
<ul class="wp-block-list index-pills"><!-- wp:list-item -->
<li>13 Kamus KPI</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>SOP 18 Divisi</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>3.000+ File</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="folder-items-grid" id="dp-folder-items" aria-live="polite"></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="folder-stage-foot">
<div class="folder-stage-avatars" aria-hidden="true">
<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-generalist-lineart.webp' ) ); ?>" alt="" width="36" height="36" loading="lazy"/>
<img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-manager-lineart.webp' ) ); ?>" alt="" width="36" height="36" loading="lazy"/>
</div>
<p class="folder-stage-note">Semua file sudah terkelompok rapi di Google Drive, tinggal edit nama perusahaan.</p>
<a class="folder-stage-cta" href="#penawaran">Lihat harga paket</a>
</div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"tagName":"section","className":"editorial-offer","anchor":"penawaran"} -->
<section id="penawaran" class="wp-block-group editorial-offer">
<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell"} -->
<div class="wp-block-group editorial-shell">
<!-- wp:group {"layout":{"type":"default"},"className":"offer-header"} -->
<div class="wp-block-group offer-header">
<!-- wp:heading -->
<h2 class="wp-block-heading">Berapa jam kerja HRD yang bisa dihemat?</h2>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-offer-arrow"} -->
<div class="wp-block-button dp-offer-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>">Lihat checkout</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"offer-grid"} -->
<div class="wp-block-group offer-grid">
<!-- wp:group {"layout":{"type":"default"},"className":"offer-files"} -->
<div class="wp-block-group offer-files">
<!-- wp:group {"layout":{"type":"default"},"className":"offer-portraits"} -->
<div class="wp-block-group offer-portraits">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-generalist-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-practitioner-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-manager-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-operations-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"offer-count"} -->
<p class="offer-count">3.100+</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"offer-files-caption"} -->
<p class="offer-files-caption">File HRD siap pakai dalam satu paket</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"offer-cards"} -->
<div class="wp-block-group offer-cards">
<!-- wp:digitalproduk/product-buy-card {"productSlug":"hrd-starterpack","presentation":"editorial","editorialTitle":"HRD Starterpack","className":"offer-price-card","ctaLabel":"Lihat checkout","showWhatsApp":false,"badgeText":"Sekali bayar"} /-->

<!-- wp:group {"layout":{"type":"default"},"className":"offer-bonus"} -->
<div class="wp-block-group offer-bonus">
<!-- wp:group {"layout":{"type":"default"},"className":"offer-bonus-detail"} -->
<div class="wp-block-group offer-bonus-detail">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Bonus paket</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Bank Prompt AI dan 3.000+ template HRD &amp; GA</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"offer-bonus-price"} -->
<p class="offer-bonus-price">Gratis</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"tagName":"section","className":"editorial-proof","anchor":"bukti"} -->
<section id="bukti" class="wp-block-group editorial-proof">
<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell"} -->
<div class="wp-block-group editorial-shell">
<!-- wp:group {"layout":{"type":"default"},"className":"proof-intro"} -->
<div class="wp-block-group proof-intro">
<!-- wp:html -->
<svg class="proof-icon" aria-hidden="true" focusable="false" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><rect x="11" y="21" width="26" height="20" rx="2"/><path d="M19 21v-7a7 7 0 0 1 14 0"/><circle cx="24" cy="31" r="2" fill="currentColor"/></svg>
<!-- /wp:html -->

<!-- wp:heading {"className":"dp-proof-title","anchor":"proof-title"} -->
<h2 id="proof-title" class="wp-block-heading dp-proof-title">Mulai dari dokumen yang sudah disiapkan. Sesuaikan untuk timmu, dari rekrutmen dan kontrak kerja hingga penggajian.</h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"proof-grid"} -->
<div class="wp-block-group proof-grid">
<!-- wp:group {"layout":{"type":"default"},"className":"proof-card proof-card-files"} -->
<div class="wp-block-group proof-card proof-card-files">
<!-- wp:html -->
<div class="proof-dots" aria-hidden="true"><span data-lit></span><span data-lit></span><span data-lit></span><span></span><span></span><span data-lit></span><span data-lit></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"proof-card-caption"} -->
<p class="proof-card-caption"><strong>3.100+</strong> <span>Template HRD<br>&amp; SOP siap pakai</span></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"proof-card proof-photo"} -->
<figure class="wp-block-image size-full proof-card proof-photo"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-generalist-lineart.webp' ) ); ?>" alt="Ilustrasi HR generalist berjilbab terakota meninjau dokumen di meja kerja"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"},"className":"proof-card proof-card-savings"} -->
<div class="wp-block-group proof-card proof-card-savings">
<!-- wp:paragraph -->
<p>Template rekrutmen, PKWT/PKWTT, dan slip gaji otomatis.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"},"className":"proof-savings-note"} -->
<div class="wp-block-group proof-savings-note">
<!-- wp:paragraph -->
<p>Dokumen siap edit</p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<div class="proof-bars" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span></div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"proof-card proof-photo"} -->
<figure class="wp-block-image size-full proof-card proof-photo"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-manager-lineart.webp' ) ); ?>" alt="Ilustrasi manajer operasional berkemeja krem membawa map di kantor"/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
