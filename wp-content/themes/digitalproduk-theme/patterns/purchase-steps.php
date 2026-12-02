<?php
/**
 * Title: Alur Pembelian (3 Langkah)
 * Slug: digitalproduk/purchase-steps
 * Categories: digitalproduk-storefront
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"surface","style":{"border":{"top":{"color":"#e2e8f0","width":"1px"},"bottom":{"color":"#e2e8f0","width":"1px"}},"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div id="cara-kerja" class="wp-block-group alignfull has-surface-background-color has-background" style="border-top-color:#e2e8f0;border-top-width:1px;border-bottom-color:#e2e8f0;border-bottom-width:1px;padding-top:4rem;padding-bottom:4rem">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">Dari Katalog Sampai File</h2>
	<!-- /wp:heading -->
	<!-- wp:paragraph {"align":"center","textColor":"secondary-text","style":{"spacing":{"margin":{"bottom":"2rem"}}}} -->
	<p class="has-text-align-center has-secondary-text-color has-text-color" style="margin-bottom:2rem">Tiga tahap ringkas sebelum Anda mulai memakai aset digital.</p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"1.5rem","left":"1.5rem"}}}} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"className":"is-style-dp-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"}}}} -->
		<div class="wp-block-column is-style-dp-card" style="padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
			<!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontWeight":"700"}}} -->
			<p class="has-primary-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-weight:700">01</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size">Pilih Produk</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary-text","fontSize":"small"} -->
			<p class="has-secondary-text-color has-text-color has-small-font-size">Buka detail produk dan periksa format berkas serta fitur yang disertakan.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"is-style-dp-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"}}}} -->
		<div class="wp-block-column is-style-dp-card" style="padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
			<!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontWeight":"700"}}} -->
			<p class="has-primary-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-weight:700">02</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size">Bayar Otomatis</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary-text","fontSize":"small"} -->
			<p class="has-secondary-text-color has-text-color has-small-font-size">Pilih QRIS atau Virtual Account melalui popup Midtrans Snap tanpa konfirmasi manual.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"className":"is-style-dp-card","style":{"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"}}}} -->
		<div class="wp-block-column is-style-dp-card" style="padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
			<!-- wp:paragraph {"textColor":"primary","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--mono)","fontWeight":"700"}}} -->
			<p class="has-primary-color has-text-color" style="font-family:var(--wp--preset--font-family--mono);font-weight:700">03</p>
			<!-- /wp:paragraph -->
			<!-- wp:heading {"level":3,"fontSize":"large"} -->
			<h3 class="wp-block-heading has-large-font-size">Unduh File</h3>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"secondary-text","fontSize":"small"} -->
			<p class="has-secondary-text-color has-text-color has-small-font-size">Begitu pembayaran terverifikasi, halaman pesanan langsung menampilkan tautan unduhan.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
	<?php
	$order_page = is_front_page() ? get_page_by_path( 'thank-you' ) : null;
	if ( $order_page && 'publish' === $order_page->post_status ) :
		?>
		<!-- wp:html -->
		<p class="dp-home-order-link">Sudah melakukan pembayaran? <a href="<?php echo esc_url( get_permalink( $order_page ) ); ?>">Cek pesanan</a></p>
		<!-- /wp:html -->
	<?php endif; ?>
</div>
<!-- /wp:group -->
