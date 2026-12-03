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
		<summary aria-label="Cari produk digital" aria-expanded="false">
			<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 4 4"/></svg>
			<span>Cari produk</span>
		</summary>
		<div class="dp-navbar-search-modal" role="dialog" aria-modal="true" aria-labelledby="dp-navbar-search-title">
			<div class="dp-navbar-search-dialog">
				<div class="dp-navbar-search-head">
					<p id="dp-navbar-search-title" class="dp-navbar-search-title">Cari produk digital</p>
					<button type="button" class="dp-navbar-search-close" aria-label="Tutup pencarian">
						<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
					</button>
				</div>
				<form role="search" aria-label="Semua produk digital" method="get" action="<?php echo esc_url( $catalog_url ); ?>">
					<label class="screen-reader-text" for="dp-navbar-search-input">Cari produk digital</label>
					<input id="dp-navbar-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="Cari template, kode, atau topik..." required>
					<button type="submit">Cari</button>
				</form>
				<div class="dp-navbar-search-hints" aria-label="Kata kunci populer">
					<span>Populer:</span>
					<a href="<?php echo esc_url( add_query_arg( 's', 'HRD', $catalog_url ) ); ?>">HRD</a>
					<a href="<?php echo esc_url( add_query_arg( 's', 'Source Code', $catalog_url ) ); ?>">Source Code</a>
					<a href="<?php echo esc_url( add_query_arg( 's', 'Figma', $catalog_url ) ); ?>">Figma</a>
					<a href="<?php echo esc_url( add_query_arg( 's', 'Notion', $catalog_url ) ); ?>">Notion</a>
				</div>
			</div>
		</div>
	</details>
	<!-- /wp:html -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
