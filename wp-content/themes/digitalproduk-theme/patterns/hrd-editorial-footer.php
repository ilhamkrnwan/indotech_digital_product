<?php
/**
 * Title: Footer Editorial HRD
 * Slug: digitalproduk/hrd-editorial-footer
 * Categories: digitalproduk-landing
 * Inserter: no
 */
$checkout_url = add_query_arg( [ 'product' => 'hrd-starterpack', 'locked' => '1' ], home_url( '/checkout/' ) );
$order_url    = home_url( '/thank-you/' );
$catalog_url = get_post_type_archive_link( 'digital_product' );
?>
<!-- wp:group {"layout":{"type":"default"},"className":"dp-hrd-footer editorial-footer"} -->
<div class="wp-block-group dp-hrd-footer editorial-footer">
<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell"} -->
<div class="wp-block-group editorial-shell">
<!-- wp:group {"layout":{"type":"default"},"className":"footer-lead"} -->
<div class="wp-block-group footer-lead">
<!-- wp:group {"layout":{"type":"default"},"className":"footer-brand"} -->
<div class="wp-block-group footer-brand">
<!-- wp:paragraph -->
<p><a href="#top">Indotechnology</a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-footer-arrow"} -->
<div class="wp-block-button dp-footer-arrow"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>">Checkout HRD Starterpack</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-order"} -->
<div class="wp-block-group footer-order">
<!-- wp:paragraph {"className":"footer-order-message"} -->
<p class="footer-order-message">Mulai rapikan dokumen HRD timmu hari ini.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-order-action"} -->
<div class="wp-block-group footer-order-action">
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-footer-cta"} -->
<div class="wp-block-button dp-footer-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>">Lihat checkout</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:group {"layout":{"type":"default"},"className":"editorial-avatars"} -->
<div class="wp-block-group editorial-avatars">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/index-hrd-operations-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-manager-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/grid-hrd-generalist-lineart.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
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
<p>Bundel dokumen HRD dan E-book 2027 oleh Indotechnology.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-nav-links"} -->
<div class="wp-block-group footer-nav-links">
<!-- wp:paragraph -->
<p><strong>HRD Starterpack</strong></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"footer-link-list"} -->
<ul class="wp-block-list footer-link-list"><!-- wp:list-item -->
<li><a href="#isi-paket">Isi paket</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="#penawaran">Harga paket</a></li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $order_url ); ?>">Cek pesanan</a></li>
<!-- /wp:list-item -->
<?php if ( $catalog_url ) : ?>
<!-- wp:list-item -->
<li><a href="<?php echo esc_url( $catalog_url ); ?>">Semua produk</a></li>
<!-- /wp:list-item -->
<?php endif; ?>
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-payments"} -->
<div class="wp-block-group footer-payments">
<!-- wp:paragraph -->
<p><strong>Pembayaran via Midtrans</strong></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Pilih QRIS atau Virtual Account di Midtrans.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"},"className":"footer-signature"} -->
<div class="wp-block-group footer-signature">
<!-- wp:paragraph {"className":"footer-wordmark"} -->
<p class="footer-wordmark">HRD Kit.</p>
<!-- /wp:paragraph -->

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
</div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"footer-copyright"} -->
<p class="footer-copyright">&copy; Indotechnology</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
