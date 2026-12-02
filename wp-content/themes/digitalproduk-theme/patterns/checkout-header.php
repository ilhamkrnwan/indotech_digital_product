<?php
/**
 * Title: Header Checkout Digital Produk
 * Slug: digitalproduk/checkout-header
 * Categories: digitalproduk-landing
 * Inserter: no
 */
?>
<!-- wp:group {"className":"dp-hrd-header","layout":{"type":"default"}} -->
<div class="wp-block-group dp-hrd-header">
<!-- wp:group {"className":"editorial-shell dp-hrd-header-row dp-checkout-header-row","layout":{"type":"default"}} -->
<div class="wp-block-group editorial-shell dp-hrd-header-row dp-checkout-header-row">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"dp-hrd-logo"} -->
<figure class="wp-block-image size-full dp-hrd-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/logo-indotechnology-2026.png' ) ); ?>" alt="Indotechnology"/></a></figure>
<!-- /wp:image -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-header-cta"} -->
<div class="wp-block-button dp-header-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/thank-you/' ) ); ?>">Cek pesanan</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
