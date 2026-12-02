<?php
/**
 * Title: Hero Storefront
 * Slug: digitalproduk/hero-storefront
 * Categories: digitalproduk-storefront
 */
?>
<!-- wp:group {"align":"full","style":{"color":{"gradient":"var(--wp--preset--gradient--hero-navy)"},"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}},"textColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-color has-text-color has-background" style="background:var(--wp--preset--gradient--hero-navy);padding-top:5rem;padding-bottom:5rem">
	<!-- wp:paragraph {"align":"center","className":"is-style-dp-badge","style":{"color":{"background":"rgba(0, 210, 255, 0.14)","text":"#00d2ff"}}} -->
	<p class="has-text-align-center is-style-dp-badge has-text-color has-background" style="color:#00d2ff;background-color:rgba(0, 210, 255, 0.14)">Aset Digital Siap Pakai</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1,"textAlign":"center","textColor":"surface","fontSize":"xx-large"} -->
	<h1 class="wp-block-heading has-text-align-center has-surface-color has-text-color has-xx-large-font-size">Temukan aset yang <span class="dp-gradient-text">masuk akal</span> untuk proyek &amp; bisnis Anda.</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#cbd5e1"},"spacing":{"margin":{"top":"1rem","bottom":"1.75rem"}}}} -->
	<p class="has-text-align-center has-text-color" style="color:#cbd5e1;margin-top:1rem;margin-bottom:1.75rem">Starterpack HRD, source code web app, template Figma, dan workspace Notion. Cek detail isinya lalu checkout otomatis dengan akses download instan.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"primary","textColor":"surface"} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-surface-color has-primary-background-color has-text-color has-background wp-element-button" href="#katalog">Jelajahi Katalog</a></div>
		<!-- /wp:button -->
		<!-- wp:button {"style":{"color":{"background":"rgba(255,255,255,0.1)","text":"#ffffff"},"border":{"width":"1px","color":"rgba(255,255,255,0.28)"}}} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="<?php echo esc_url( home_url( '/hrd/' ) ); ?>" style="border-color:rgba(255,255,255,0.28);border-width:1px;color:#ffffff;background-color:rgba(255,255,255,0.1)">Lihat HRD Starterpack</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
