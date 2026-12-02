<?php
/**
 * Title: Konten Header Storefront
 * Slug: digitalproduk/header-content
 * Inserter: no
 */
$catalog_url = get_post_type_archive_link( 'digital_product' ) ?: home_url( '/produk/' );
?>
<!-- wp:group {"align":"wide","className":"dp-storefront-header-row","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} -->
<div class="wp-block-group alignwide dp-storefront-header-row">
	<!-- wp:pattern {"slug":"digitalproduk/site-brand"} /-->

	<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"}} -->
		<!-- wp:navigation-link {"label":"Beranda","url":"<?php echo esc_url( home_url( '/' ) ); ?>"} /-->
		<!-- wp:navigation-link {"label":"Katalog Produk","url":<?php echo wp_json_encode( $catalog_url ); ?>} /-->
		<!-- wp:navigation-link {"label":"Kategori","url":<?php echo wp_json_encode( home_url( '/#kategori' ) ); ?>} /-->
		<!-- wp:navigation-link {"label":"Cara Beli","url":<?php echo wp_json_encode( home_url( '/#cara-kerja' ) ); ?>} /-->
		<!-- wp:navigation-link {"label":"FAQ","url":<?php echo wp_json_encode( home_url( '/#faq' ) ); ?>} /-->
	<!-- /wp:navigation -->

	<!-- wp:group {"className":"dp-storefront-header-actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group dp-storefront-header-actions">
	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"right"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"canvas","textColor":"contrast","style":{"border":{"width":"1px","color":"#e2e8f0"},"spacing":{"padding":{"top":"0.5rem","bottom":"0.5rem","left":"1rem","right":"1rem"}}}} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-contrast-color has-canvas-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/checkout/' ) ); ?>" style="border-color:#e2e8f0;border-width:1px;padding-top:0.5rem;padding-right:1rem;padding-bottom:0.5rem;padding-left:1rem">Checkout</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:html -->
	<details class="dp-navbar-search">
		<summary aria-label="Cari produk digital">
			<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
			<span>Cari produk</span>
		</summary>
		<form role="search" aria-label="Semua produk digital" method="get" action="<?php echo esc_url( $catalog_url ); ?>">
			<label class="screen-reader-text" for="dp-navbar-search-input">Cari produk digital</label>
			<input id="dp-navbar-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="Nama produk atau kata kunci" required>
			<button type="submit">Cari</button>
		</form>
	</details>
	<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
