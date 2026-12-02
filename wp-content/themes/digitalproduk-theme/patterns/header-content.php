<?php
/**
 * Title: Konten Header Storefront
 * Slug: digitalproduk/header-content
 * Inserter: no
 */
$catalog_url = get_post_type_archive_link( 'digital_product' ) ?: home_url( '/produk/' );
?>
<!-- wp:group {"align":"wide","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:pattern {"slug":"digitalproduk/site-brand"} /-->

	<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"}} -->
		<!-- wp:navigation-link {"label":"Beranda","url":"<?php echo esc_url( home_url( '/' ) ); ?>"} /-->
		<!-- wp:navigation-link {"label":"Katalog Produk","url":<?php echo wp_json_encode( $catalog_url ); ?>} /-->
		<!-- wp:navigation-link {"label":"HRD Starterpack","url":"<?php echo esc_url( home_url( '/hrd/' ) ); ?>"} /-->
		<!-- wp:navigation-link {"label":"Cara Beli","url":<?php echo wp_json_encode( $catalog_url . '#cara-kerja' ); ?>} /-->
		<!-- wp:navigation-link {"label":"FAQ","url":<?php echo wp_json_encode( $catalog_url . '#faq' ); ?>} /-->
	<!-- /wp:navigation -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"canvas","textColor":"contrast","style":{"border":{"width":"1px","color":"#e2e8f0"},"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem","left":"1rem","right":"1rem"}}}} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-canvas-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/checkout/' ) ); ?>" style="border-color:#e2e8f0;border-width:1px;padding-top:0.5rem;padding-right:1rem;padding-bottom:0.5rem;padding-left:1rem">Checkout</a></div>
		<!-- /wp:button -->
		<!-- wp:button {"backgroundColor":"primary","textColor":"surface","style":{"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem","left":"1rem","right":"1rem"}}}} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-surface-color has-primary-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( $catalog_url ); ?>" style="padding-top:0.5rem;padding-right:1rem;padding-bottom:0.5rem;padding-left:1rem">Semua Produk</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
