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
		<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">Sebelum Membeli</h2>
		<!-- /wp:heading -->
		<!-- wp:paragraph {"align":"center","textColor":"secondary-text","style":{"spacing":{"margin":{"bottom":"2rem"}}}} -->
		<p class="has-text-align-center has-secondary-text-color has-text-color" style="margin-bottom:2rem">Jawaban tentang isi paket, lisensi, pembayaran, dan akses file.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:details -->
		<details class="wp-block-details"><summary>Di mana saya menemukan file setelah pembayaran?</summary><!-- wp:paragraph -->
		<p>Setelah pembayaran terkonfirmasi oleh Midtrans, Anda otomatis diarahkan ke halaman pesanan yang menampilkan tombol Download File.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>Boleh dipakai untuk proyek klien atau internal perusahaan?</summary><!-- wp:paragraph -->
		<p>Boleh. Anda bebas menggunakannya untuk operasional perusahaan maupun proyek klien tanpa biaya royalti tambahan.</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<!-- wp:details -->
		<details class="wp-block-details"><summary>Metode pembayaran apa saja yang tersedia?</summary><!-- wp:paragraph -->
		<p>Mendukung QRIS (GoPay, OVO, ShopeePay, BCA, DANA) dan Virtual Account (BCA, Mandiri, BNI, BRI).</p>
		<!-- /wp:paragraph --></details>
		<!-- /wp:details -->

		<?php if ( is_front_page() ) : ?>
			<?php
			$storefront_questions = [
				'Bagaimana cara melihat isi paket sebelum membeli?' => 'Buka halaman detail dari kartu produk. Periksa deskripsi, pratinjau, dan komponen yang tercantum untuk mengetahui isi paket tersebut.',
				'Apakah semua produk bisa langsung dibeli?' => 'Produk yang tersedia untuk checkout menampilkan tombol Beli. Jika tombolnya belum tersedia, kamu masih bisa membuka halaman detail atau melihat isi paket.',
				'Bagaimana cara mengetahui format file dan cara mengaksesnya?' => 'Periksa keterangan format berkas di halaman detail produk. Aset digital tersedia lewat tautan unduhan instan atau Google Drive setelah pembayaran terverifikasi, sesuai jenis produknya (source code, Figma, Notion, PDF, Word, atau Excel).',
				'Apa yang dilakukan jika pembayaran masih menunggu konfirmasi?' => 'Buka tautan pesanan dari checkout, lalu perbarui status di halaman pesanan. Tautan unduhan tampil setelah pembayaran dikonfirmasi.',
				'Bagaimana cara membuka kembali halaman pesanan?' => 'Gunakan tautan yang diberikan saat checkout. Kamu juga bisa membuka Cek pesanan, lalu masukkan nomor pesanan dan kode akses yang tercantum di tautan tersebut.',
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
