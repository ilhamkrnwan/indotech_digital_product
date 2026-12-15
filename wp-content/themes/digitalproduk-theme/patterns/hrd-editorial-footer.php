<?php
/**
 * Title: Footer Editorial HRD
 * Slug: digitalproduk/hrd-editorial-footer
 * Categories: digitalproduk-landing
 * Inserter: no
 */
$is_storefront = ! digitalproduk_theme_is_hrd_landing();
$is_marketing  = '' !== digitalproduk_theme_hrd_marketing_option();
$catalog_url   = get_post_type_archive_link( 'digital_product' );
$order_url     = home_url( '/thank-you/' );
$footer_class  = 'dp-hrd-footer editorial-footer';
$action_url    = digitalproduk_theme_hrd_lynk_product_url();

$images        = [
    '/assets/images/hrd/index-hrd-operations-lineart.webp',
    '/assets/images/hrd/grid-hrd-manager-lineart.webp',
    '/assets/images/hrd/grid-hrd-generalist-lineart.webp',
];
if ( $is_marketing ) {
    $images = [
        '/assets/images/hrd/marketing/hrd-coordinator-720.webp',
        '/assets/images/hrd/marketing/hrd-operations-720.webp',
        '/assets/images/hrd/marketing/hrd-generalist-avatar.webp',
    ];
}
$footer_links = [
    'Isi paket' => '#isi-paket',
    'Harga paket' => '#penawaran',
    'Cek pesanan lama' => $order_url,
];
$footer_description = 'Bundel dokumen HRD dan E-book 2027 oleh Indotechnology.';
if ( $is_marketing ) {
    $is_opsi_1 = digitalproduk_theme_is_hrd_opsi_1();
    $footer_description = 'HRD Starterpack 2027 diterbitkan oleh Indotechnology.';
    unset( $footer_links['Cek pesanan lama'] );
    $footer_links['Pratinjau'] = $is_opsi_1 ? '#pratinjau' : '#contoh-dokumen';
    $footer_links['FAQ']      = $is_opsi_1 ? '#faq' : '#faq-hrd';
}
$footer_labels = [];
$home_section  = is_front_page() ? '' : home_url( '/' );

if ( $is_storefront ) {
    $footer_description = 'Katalog produk digital Indotechnology.';
    $footer_class .= ' dp-home-footer';
    $action_url = $catalog_url ?: home_url( '/produk/' );
    $images     = [
        '/assets/images/products/fullstack-laravel-vue-marketplace/slide-1.svg',
        '/assets/images/products/saas-dashboard-ui-kit-figma-pro/slide-1.svg',
        '/assets/images/products/ultimate-freelance-os-notion/slide-1.svg',
    ];
    $footer_links = [
        'Semua produk' => $action_url,
        'Kategori' => $home_section . '#kategori',
        'Cara pembelian' => $home_section . '#cara-kerja',
        'Cek pesanan' => $order_url,
        'Pertanyaan umum' => $home_section . '#faq',
    ];
    $hrd_url = digitalproduk_theme_hrd_landing_url();
    if ( $hrd_url ) {
        $footer_links['HRD Starterpack'] = $hrd_url;
    }
    $footer_labels = [
        [ 'label' => 'Source Code', 'alternate' => 'Web & Fullstack', 'url' => $action_url ],
        [ 'label' => 'UI Kit & Notion', 'alternate' => 'Desain & Sistem', 'url' => $action_url ],
        [ 'label' => 'E-book & Bisnis', 'alternate' => 'Dokumen Siap Edit', 'url' => $hrd_url ?: $action_url ],
    ];
} elseif ( $catalog_url ) {
    $footer_links['Semua produk'] = $catalog_url;
}
?>
<!-- wp:group {"layout":{"type":"default"},"className":<?php echo wp_json_encode( $footer_class ); ?>} -->
<div class="wp-block-group <?php echo esc_attr( $footer_class ); ?>">
<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell"} -->
<div class="wp-block-group editorial-shell">
<!-- wp:group {"layout":{"type":"default"},"className":"footer-lead"} -->
<div class="wp-block-group footer-lead">
<!-- wp:group {"layout":{"type":"default"},"className":"footer-brand"} -->
<div class="wp-block-group footer-brand">
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( $is_storefront ? home_url( '/' ) : '#top' ); ?>">Indotechnology</a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-footer-arrow"} -->
<div class="wp-block-button dp-footer-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $is_storefront ? $home_section . '#katalog' : $action_url ); ?>"><?php echo $is_storefront ? 'Ke katalog di beranda' : 'Beli HRD Starterpack di Lynk.id'; ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-order"} -->
<div class="wp-block-group footer-order">
<?php if ( ! $is_marketing ) : ?>
<!-- wp:paragraph {"className":"footer-order-message"} -->
<p class="footer-order-message"><?php echo $is_storefront ? 'Temukan aset digital untuk proyek berikutnya.' : 'Mulai rapikan dokumen HRD timmu hari ini.'; ?></p>
<!-- /wp:paragraph -->
<?php endif; ?>

<!-- wp:group {"layout":{"type":"default"},"className":"footer-order-action"} -->
<div class="wp-block-group footer-order-action">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-footer-cta"} -->
<div class="wp-block-button dp-footer-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $action_url ); ?>"><?php echo $is_storefront ? 'Jelajahi katalog' : 'Beli sekarang'; ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:group {"layout":{"type":"default"},"className":"editorial-avatars"} -->
<div class="wp-block-group editorial-avatars">
<?php foreach ( $images as $image ) : ?>
<?php $is_svg = str_ends_with( $image, '.svg' ); ?>
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( $image ) ); ?>" alt=""<?php echo $is_svg ? ' width="1200" height="800"' : ''; ?><?php echo $is_storefront ? ' loading="lazy" decoding="async"' : ''; ?>/></figure>
<!-- /wp:image -->
<?php endforeach; ?>
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-links"} -->
<div class="wp-block-group footer-links">
<!-- wp:paragraph -->
<p><?php echo esc_html( $footer_description ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-nav-links"} -->
<div class="wp-block-group footer-nav-links">
<!-- wp:paragraph -->
<p><strong><?php echo $is_storefront ? 'Jelajahi' : 'HRD Starterpack'; ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"footer-link-list"} -->
<ul class="wp-block-list footer-link-list">
<?php foreach ( $footer_links as $label => $url ) : ?>
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
<!-- /wp:list-item -->
<?php endforeach; ?>
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-payments"} -->
<div class="wp-block-group footer-payments">
<!-- wp:paragraph -->
<p><strong><?php echo $is_marketing ? 'Pesanan sebelumnya' : ( $is_storefront ? 'Pembayaran via Midtrans' : 'Pembelian via Lynk.id' ); ?></strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<?php if ( $is_marketing ) : ?>
<p><a href="<?php echo esc_url( $order_url ); ?>">Cek pesanan lama</a></p>
<?php else : ?>
<p><?php echo $is_storefront ? 'Pilih QRIS atau Virtual Account di Midtrans.' : 'Cek email dari Lynk.id untuk bukti pembayaran dan akses produk.'; ?></p>
<?php endif; ?>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-signature"} -->
<div class="wp-block-group footer-signature">
<!-- wp:paragraph {"className":"footer-wordmark"} -->
<p class="footer-wordmark"><?php echo $is_storefront ? 'Produk digital.' : 'HRD Kit.'; ?></p>
<!-- /wp:paragraph -->

<?php if ( $is_storefront && $footer_labels ) : ?>
<!-- wp:html -->
<ul class="footer-labels" role="list" aria-label="Kategori produk digital">
<?php foreach ( $footer_labels as $label ) : ?>
<li><a class="editorial-has-swap" href="<?php echo esc_url( $label['url'] ); ?>"><span class="editorial-swap"><span><?php echo esc_html( $label['label'] ); ?></span><span aria-hidden="true"><?php echo esc_html( $label['alternate'] ); ?></span></span></a></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html -->
<?php elseif ( ! $is_storefront && ! $is_marketing ) : ?>
<!-- wp:list {"className":"footer-labels"} -->
<ul class="wp-block-list footer-labels"><!-- wp:list-item -->
<li>E-book 2027</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Bank Prompt AI</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Google Drive</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<?php endif; ?>
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"footer-copyright"} -->
<p class="footer-copyright">&copy; Indotechnology<?php if ( ! $is_storefront ) : ?><br><a href="<?php echo esc_url( digitalproduk_theme_hrd_lynk_profile_url() ); ?>">lynk.id/indotech-berkah-abadi</a><?php endif; ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
