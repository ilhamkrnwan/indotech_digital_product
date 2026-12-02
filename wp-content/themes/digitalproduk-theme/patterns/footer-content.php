<?php
/**
 * Title: Konten Footer Storefront
 * Slug: digitalproduk/footer-content
 * Inserter: no
 */
$archive_url = get_post_type_archive_link( 'digital_product' ) ?: home_url( '/produk/' );
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"2rem","left":"2.5rem"}}}} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"width":"42%"} -->
	<div class="wp-block-column" style="flex-basis:42%">
		<!-- wp:pattern {"slug":"digitalproduk/site-brand"} /-->
		<!-- wp:paragraph {"textColor":"secondary-text","fontSize":"small"} -->
		<p class="has-secondary-text-color has-text-color has-small-font-size">Katalog aset digital, starterpack operasional bisnis, source code, dan template siap pakai dari Indotechnology.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"28%"} -->
	<div class="wp-block-column" style="flex-basis:28%">
		<!-- wp:heading {"level":4,"fontSize":"medium"} -->
		<h4 class="wp-block-heading has-medium-font-size">Jelajahi</h4>
		<!-- /wp:heading -->
		<!-- wp:list {"style":{"spacing":{"padding":{"left":"1rem"}}},"fontSize":"small"} -->
		<ul style="padding-left:1rem" class="has-small-font-size">
			<!-- wp:list-item -->
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><a href="<?php echo esc_url( $archive_url ); ?>">Semua Produk</a></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><a href="<?php echo esc_url( home_url( '/hrd/' ) ); ?>">HRD Starterpack</a></li>
			<!-- /wp:list-item -->
			<!-- wp:list-item -->
			<li><a href="<?php echo esc_url( home_url( '/checkout/' ) ); ?>">Checkout</a></li>
			<!-- /wp:list-item -->
		</ul>
		<!-- /wp:list -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"width":"30%"} -->
	<div class="wp-block-column" style="flex-basis:30%">
		<!-- wp:heading {"level":4,"fontSize":"medium"} -->
		<h4 class="wp-block-heading has-medium-font-size">Pembayaran Resmi</h4>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"textColor":"secondary-text","fontSize":"small"} -->
		<p class="has-secondary-text-color has-text-color has-small-font-size">Verifikasi otomatis via Midtrans Snap (QRIS, BCA, Mandiri, BNI, BRI).</p>
		<!-- /wp:paragraph -->
		<!-- wp:html -->
		<div class="dp-footer-badges">
			<span class="dp-footer-badge">QRIS</span>
			<span class="dp-footer-badge">BCA VA</span>
			<span class="dp-footer-badge">Mandiri</span>
			<span class="dp-footer-badge">BNI</span>
			<span class="dp-footer-badge">BRI</span>
		</div>
		<!-- /wp:html -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
