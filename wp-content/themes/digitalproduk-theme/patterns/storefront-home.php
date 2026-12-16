<?php
/**
 * Title: Beranda Produk Digital
 * Slug: digitalproduk/storefront-home
 * Categories: digitalproduk-storefront
 */

$catalog_url = get_post_type_archive_link( 'digital_product' );
$hrd_product = get_page_by_path( 'hrd-starterpack', OBJECT, 'digital_product' );
$hrd_url     = $hrd_product && 'publish' === $hrd_product->post_status ? digitalproduk_theme_hrd_landing_url() : '';
$hero_previews = [
    'source' => [ 'front', '/assets/images/products/fullstack-laravel-vue-marketplace/slide-1.svg', 'Source Code', 'Web & Fullstack', '#kategori' ],
    'figma'  => [ 'upper', '/assets/images/products/saas-dashboard-ui-kit-figma-pro/slide-1.svg', 'UI Kit Figma', 'Design System', '#kategori' ],
    'notion' => [ 'lower', '/assets/images/products/ultimate-freelance-os-notion/slide-1.svg', 'Notion & Bisnis', 'Sistem Kerja', '#kategori' ],
];
$category_defaults = [
    'source-code' => [
        'description' => 'Starter kit aplikasi web untuk memulai pengembangan proyek.',
        'media'       => '/assets/images/products/fullstack-laravel-vue-marketplace/slide-1.svg',
    ],
    'ui-ux-figma' => [
        'description' => 'Aset Figma untuk menyusun tampilan antarmuka dan dashboard.',
        'media'       => '/assets/images/products/saas-dashboard-ui-kit-figma-pro/slide-1.svg',
    ],
    'template-notion' => [
        'description' => 'Workspace Notion untuk mengatur proyek dan pekerjaan lepas.',
        'media'       => '/assets/images/products/ultimate-freelance-os-notion/slide-1.svg',
    ],
    'e-book' => [
        'description' => 'Panduan digital tentang pengembangan web, agensi, dan otomasi kerja.',
        'media'       => '/assets/images/products/panduan-membangun-agensi-web-modern/slide-1.svg',
    ],
    'template-hrd' => [
        'description' => 'Dokumen kerja HRD untuk rekrutmen, administrasi, KPI, dan penggajian.',
        'media'       => '/assets/images/hrd/previews/cover.webp',
    ],
];
$category_terms = taxonomy_exists( 'product_category' ) ? get_terms( [
    'taxonomy'   => 'product_category',
    'hide_empty' => false,
] ) : [];
$categories = [];
if ( ! is_wp_error( $category_terms ) ) {
    foreach ( $category_terms as $term ) {
        $url = get_term_link( $term );
        if ( ! is_wp_error( $url ) ) {
            $desc = wp_strip_all_tags( $term->description );
            if ( ! $desc && isset( $category_defaults[ $term->slug ] ) ) {
                $desc = $category_defaults[ $term->slug ]['description'];
            }
            $categories[ $term->slug ] = [
                'name'        => $term->name,
                'url'         => $url,
                'description' => $desc,
                'count'       => (int) $term->count,
                'media'       => $category_defaults[ $term->slug ]['media'] ?? '',
            ];
        }
    }
}
uksort( $categories, static function( $a, $b ) use ( $category_defaults ) {
    $order = array_keys( $category_defaults );
    $ia = array_search( $a, $order, true );
    $ib = array_search( $b, $order, true );
    return ( false === $ia ? 99 : $ia ) <=> ( false === $ib ? 99 : $ib );
} );
$has_categories = count( $categories ) > 1;
?>
<!-- wp:group {"tagName":"section","className":"editorial-hero dp-home-hero","layout":{"type":"default"}} -->
<section class="wp-block-group editorial-hero dp-home-hero">
    <!-- wp:group {"className":"editorial-shell dp-home-hero-layout","layout":{"type":"default"}} -->
    <div class="wp-block-group editorial-shell dp-home-hero-layout">
        <!-- wp:group {"className":"hero-copy dp-home-hero-copy","layout":{"type":"default"}} -->
        <div class="wp-block-group hero-copy dp-home-hero-copy">
            <!-- wp:heading {"level":1} -->
            <h1 class="wp-block-heading">
                <span class="hero-line"><span class="dp-home-hero-phrase">Aset digital <span class="hero-signal" aria-hidden="true"><i></i><i></i><i></i></span></span> <span class="dp-home-hero-phrase">untuk</span></span>
                <span class="hero-line"><span class="dp-home-hero-phrase">proyek dan kerja tim <span class="editorial-avatars dp-home-hero-glyphs" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m8 8-4 4 4 4m8-8 4 4-4 4m-2-10-4 12"/></svg>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="14" rx="2"/><path d="M4 10h16m-9 0v9"/></svg>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6 4h8l4 4v12H6zM14 4v5h4M9 13h6m-6 3h5"/></svg>
                </span></span> <span class="dp-home-hero-phrase">sehari-hari.</span></span>
            </h1>
            <!-- /wp:heading -->

            <!-- wp:paragraph -->
            <p>Pilih source code, UI kit Figma, template Notion, panduan digital, atau dokumen kerja. Buka detail produk untuk memeriksa isi, format file, dan status pembelian.</p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons -->
            <div class="wp-block-buttons">
                <!-- wp:button {"className":"dp-home-primary"} -->
                <div class="wp-block-button dp-home-primary"><a class="wp-block-button__link wp-element-button" href="#katalog">Jelajahi katalog</a></div>
                <!-- /wp:button -->
                <!-- wp:button {"className":"dp-home-secondary"} -->
                <div class="wp-block-button dp-home-secondary"><a class="wp-block-button__link wp-element-button" href="<?php echo $has_categories ? '#kategori' : '#cara-kerja'; ?>"><?php echo $has_categories ? 'Lihat kategori' : 'Cara pembelian'; ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->
        </div>
        <!-- /wp:group -->

        <!-- wp:html -->
        <div class="dp-home-hero-visual">
            <figure class="dp-home-preview">
                <?php foreach ( $hero_previews as $key => [$position, $image] ) : ?>
                    <img data-preview-card="<?php echo esc_attr( $key ); ?>" data-preview-position="<?php echo esc_attr( $position ); ?>" src="<?php echo esc_url( get_theme_file_uri( $image ) ); ?>" alt="" width="1200" height="800" decoding="async">
                <?php endforeach; ?>
                <figcaption class="screen-reader-text">Pratinjau aset digital Indotechnology.</figcaption>
            </figure>
            <ul class="dp-home-hero-labels" role="list" aria-label="Kategori produk digital">
                <?php foreach ( $hero_previews as $key => [, , $label, $alternate, $anchor] ) : ?>
                    <li>
                        <a class="editorial-has-swap" href="<?php echo esc_url( $anchor ); ?>" data-preview-target="<?php echo esc_attr( $key ); ?>">
                            <span class="editorial-swap"><span><?php echo esc_html( $label ); ?></span><span aria-hidden="true"><?php echo esc_html( $alternate ); ?></span></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <!-- /wp:html -->
    </div>
    <!-- /wp:group -->
</section>
<!-- /wp:group -->

<?php if ( $has_categories ) : ?>
    <!-- wp:html -->
    <section id="kategori" class="dp-home-categories" aria-labelledby="kategori-produk">
        <div class="editorial-shell dp-home-category-layout">
            <div class="dp-home-category-intro">
                <h2 id="kategori-produk">Jelajahi kategori</h2>
                <p>Pilih kategori sesuai pekerjaanmu, lalu periksa produk yang tersedia di dalamnya.</p>
            </div>
            <ul class="dp-home-category-list" role="list">
                <?php foreach ( $categories as $slug => $category ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $category['url'] ); ?>" data-home-category="<?php echo esc_attr( $slug ); ?>">
                            <span class="dp-home-category-copy">
                                <strong><?php echo esc_html( $category['name'] ); ?></strong>
                                <?php if ( $category['description'] ) : ?>
                                    <span><?php echo esc_html( $category['description'] ); ?></span>
                                <?php endif; ?>
                                <small class="dp-home-category-status"><?php echo $category['count'] > 0 ? esc_html( $category['count'] . ' produk tersedia' ) : 'Segera hadir'; ?></small>
                            </span>
                            <?php if ( $category['media'] ) : ?>
                                <?php $is_hrd_media = str_ends_with( $category['media'], '.webp' ); ?>
                                <span class="dp-home-category-media" aria-hidden="true">
                                    <img src="<?php echo esc_url( get_theme_file_uri( $category['media'] ) ); ?>" alt="" width="<?php echo $is_hrd_media ? '1080' : '1200'; ?>" height="<?php echo $is_hrd_media ? '1080' : '800'; ?>" loading="lazy" decoding="async">
                                </span>
                            <?php endif; ?>
                            <span class="dp-home-category-arrow" aria-hidden="true"></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>
    <!-- /wp:html -->
<?php endif; ?>

<!-- wp:group {"tagName":"section","anchor":"katalog","className":"dp-home-catalog dp-catalog-view","layout":{"type":"default"}} -->
<section id="katalog" class="wp-block-group dp-home-catalog dp-catalog-view">
    <!-- wp:group {"className":"editorial-shell","layout":{"type":"default"}} -->
    <div class="wp-block-group editorial-shell">
        <!-- wp:heading {"className":"dp-home-catalog-title"} -->
        <h2 class="wp-block-heading dp-home-catalog-title">Katalog produk</h2>
        <!-- /wp:heading -->
        <!-- wp:html -->
        <p class="screen-reader-text dp-home-results" role="status"></p>
        <!-- /wp:html -->
        <!-- wp:digitalproduk/product-grid {"columns":3,"postsPerPage":6,"showFilter":true,"prioritizeReady":true} /-->
        <?php if ( $catalog_url ) : ?>
            <!-- wp:html -->
            <div class="dp-home-catalog-more">
                <a href="<?php echo esc_url( $catalog_url ); ?>">Lihat semua produk</a>
            </div>
            <!-- /wp:html -->
        <?php endif; ?>
    </div>
    <!-- /wp:group -->
</section>
<!-- /wp:group -->
