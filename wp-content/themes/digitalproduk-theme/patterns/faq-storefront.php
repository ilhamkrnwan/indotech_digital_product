<?php
/**
 * Title: FAQ Storefront
 * Slug: digitalproduk/faq-storefront
 * Categories: digitalproduk-storefront
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"layout":{"type":"constrained"}} -->
<div id="faq" class="wp-block-group alignfull" style="padding-top:4rem;padding-bottom:4rem">
	<!-- wp:group {"className":"dp-faq-intro","layout":{"type":"constrained"}} -->
	<div class="wp-block-group dp-faq-intro">
		<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">Pertanyaan sebelum membeli</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"secondary-text","style":{"spacing":{"margin":{"bottom":"2rem"}}}} -->
		<p class="has-text-align-center has-secondary-text-color has-text-color" style="margin-bottom:2rem">Cek cara pembayaran dan akses file sebelum memilih produk.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:details -->
		<details class="wp-block-details"><summary>Bagaimana cara mengakses file setelah pembayaran?</summary><!-- wp:paragraph -->
		<p>Buka tautan halaman pesanan dari checkout. Tombol unduh tersedia setelah pembayaran terverifikasi dan file siap.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>Apakah produk boleh digunakan untuk proyek klien?</summary><!-- wp:paragraph -->
		<p>Periksa lisensi pada halaman detail produk sebelum membeli. Ketentuan penggunaan mengikuti lisensi tiap produk.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>Metode pembayaran apa saja yang tersedia?</summary><!-- wp:paragraph -->
		<p>Checkout menyediakan QRIS dan Virtual Account. Pilihan metode yang muncul dapat diperiksa di halaman pembayaran Midtrans.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<?php if ( is_front_page() ) : ?>
			<?php
			$storefront_questions = [
				'Bagaimana mengetahui produk yang sudah bisa dibeli?' => 'Periksa tombol pada halaman detail produk. Produk yang siap dibeli menampilkan pilihan untuk melanjutkan ke checkout.',
				'Apa yang dilakukan jika pembayaran masih menunggu konfirmasi?' => 'Buka tautan pesanan dari checkout dan periksa kembali statusnya. Tombol unduh muncul setelah pembayaran terverifikasi dan file siap.',
				'Bagaimana membuka kembali halaman pesanan?' => 'Gunakan tautan pesanan dari checkout. Jika membukanya lewat halaman Cek pesanan, masukkan nomor pesanan dan kode akses yang ada di tautan.',
			];
			foreach ( $storefront_questions as $question => $answer ) :
				?>
				<!-- wp:details -->
				<details class="wp-block-details"><summary><?php echo esc_html( $question ); ?></summary><!-- wp:paragraph -->
				<p><?php echo esc_html( $answer ); ?></p>
				<!-- /wp:paragraph --></details>
				<!-- /wp:details -->
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
