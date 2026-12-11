<?php
/** Purchase channels for the HRD marketing variant. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<section id="platform-pembelian" class="dp-hrd editorial-platforms hrd2-platforms" aria-labelledby="hrd2-platforms-title">
    <div class="editorial-shell">
        <h2 id="hrd2-platforms-title">Kanal pembelian</h2>
        <ul class="platforms-grid" role="list">
            <li class="platform-card">
                <h3>Lynk.id</h3>
                <p>Halaman resmi produk untuk melakukan pembelian.</p>
                <div class="wp-block-buttons">
                    <div class="wp-block-button platform-link">
                        <a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( digitalproduk_theme_hrd_lynk_product_url() ); ?>">Buka halaman produk</a>
                    </div>
                </div>
            </li>
            <li class="platform-card">
                <h3>Shopee</h3>
                <p>Tautan yang tersedia membuka beranda Shopee.</p>
                <div class="wp-block-buttons">
                    <div class="wp-block-button platform-link">
                        <a class="wp-block-button__link wp-element-button" href="https://shopee.com/">Buka beranda Shopee</a>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</section>
