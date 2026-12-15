<?php
/**
 * Title: Header Editorial HRD
 * Slug: digitalproduk/hrd-editorial-header
 * Categories: digitalproduk-landing
 * Inserter: no
 */
$checkout_url  = digitalproduk_theme_hrd_lynk_product_url();
$order_url     = home_url( '/thank-you/' );
$is_opsi_1     = digitalproduk_theme_is_hrd_opsi_1();
$is_marketing  = '' !== digitalproduk_theme_hrd_marketing_option();
$is_opsi_2     = 'opsi-2' === digitalproduk_theme_hrd_marketing_option();
$preview_label = $is_marketing ? 'Pratinjau' : 'Contoh dokumen';
$offer_label   = $is_marketing ? 'Penawaran' : 'Harga';
?>
<!-- wp:group {"layout":{"type":"default"},"className":"dp-hrd-header"} -->
<div class="wp-block-group dp-hrd-header">
<!-- wp:group {"layout":{"type":"default"},"className":"editorial-shell dp-hrd-header-row"} -->
<div class="wp-block-group editorial-shell dp-hrd-header-row">
<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"dp-hrd-logo"} -->
<figure class="wp-block-image size-full dp-hrd-logo"><a href="#top"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/images/hrd/logo-indotechnology.png' ) ); ?>" alt="Indotechnology"/></a></figure>
<!-- /wp:image -->

<?php if ( ! $is_opsi_2 ) : ?>
<!-- wp:navigation {"className":"dp-hrd-navigation","overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"}} -->
<?php if ( $is_opsi_1 ) : ?>
<!-- wp:navigation-link {"label":"Isi Paket","url":"#isi-paket","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Pratinjau","url":"#pratinjau","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Penawaran","url":"#penawaran","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"FAQ","url":"#faq","kind":"custom","isTopLevelLink":true} /-->
<?php else : ?>
<!-- wp:navigation-link {"label":"Isi paket","url":"#isi-paket","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( $preview_label ); ?>,"url":"#contoh-dokumen","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( $offer_label ); ?>,"url":"#penawaran","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Kenapa HRD Kit","url":"#bukti","kind":"custom","isTopLevelLink":true} /-->
<?php if ( $is_marketing ) : ?>
<!-- wp:navigation-link {"label":"FAQ","url":"#faq-hrd","kind":"custom","isTopLevelLink":true} /-->
<?php endif; ?>
<!-- wp:navigation-link {"label":"Cek pesanan lama","url":<?php echo wp_json_encode( $order_url ); ?>,"kind":"custom","isTopLevelLink":true} /-->
<?php endif; ?>
<!-- /wp:navigation -->
<?php endif; ?>

<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"dp-header-cta"} -->
<div class="wp-block-button dp-header-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $checkout_url ); ?>"><?php echo esc_html( $is_marketing ? 'Beli HRD Starterpack' : 'Beli sekarang' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
