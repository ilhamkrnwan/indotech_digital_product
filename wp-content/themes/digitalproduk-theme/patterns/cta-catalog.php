<?php
/**
 * Title: Banner CTA Katalog
 * Slug: digitalproduk/cta-catalog
 * Categories: digitalproduk-storefront
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0rem","bottom":"4.5rem"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:0rem;padding-bottom:4.5rem">
	<!-- wp:group {"align":"wide","style":{"color":{"gradient":"var(--wp--preset--gradient--hero-navy)"},"border":{"radius":"14px"},"spacing":{"padding":{"top":"2.75rem","bottom":"2.75rem","left":"2.5rem","right":"2.5rem"}}},"textColor":"surface","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
	<div class="wp-block-group alignwide has-surface-color has-text-color has-background" style="border-radius:14px;background:var(--wp--preset--gradient--hero-navy);padding-top:2.75rem;padding-right:2.5rem;padding-bottom:2.75rem;padding-left:2.5rem">
		<!-- wp:group {"layout":{"type":"constrained"}} -->
		<div class="wp-block-group">
			<!-- wp:heading {"textColor":"surface","fontSize":"x-large"} -->
			<h2 class="wp-block-heading has-surface-color has-text-color has-x-large-font-size">Butuh aset yang spesifik?</h2>
			<!-- /wp:heading -->
			<!-- wp:paragraph {"style":{"color":{"text":"#cbd5e1"}}} -->
			<p class="has-text-color" style="color:#cbd5e1">Lihat seluruh katalog dan filter berdasarkan kebutuhan proyek Anda.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"backgroundColor":"primary","textColor":"surface"} -->
			<div class="wp-block-button"><a class="wp-block-button__link has-surface-color has-primary-background-color has-text-color has-background wp-element-button" href="<?php echo esc_url( get_post_type_archive_link( 'digital_product' ) ?: home_url( '/produk/' ) ); ?>">Buka Semua Produk</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
