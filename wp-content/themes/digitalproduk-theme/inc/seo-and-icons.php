<?php
/**
 * Site icons, SEO meta tags, structured data, and sitemap/robots hardening.
 *
 * @package DigitalProduk
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the asset URI with a cache-busting `rev` query argument when the file exists.
 */
function digitalproduk_theme_versioned_asset_uri( string $relative_path ): string {
	$path = get_theme_file_path( $relative_path );
	$uri  = get_theme_file_uri( $relative_path );

	if ( file_exists( $path ) ) {
		return add_query_arg( 'rev', (string) filemtime( $path ), $uri );
	}

	return $uri;
}

/**
 * Outputs favicon, Apple touch icon, web app manifest, and theme color tags.
 */
function digitalproduk_theme_render_site_icons(): void {
	$ico_url      = digitalproduk_theme_versioned_asset_uri( '/assets/icons/favicon.ico' );
	$png_32_url   = digitalproduk_theme_versioned_asset_uri( '/assets/icons/favicon-32x32.png' );
	$png_16_url   = digitalproduk_theme_versioned_asset_uri( '/assets/icons/favicon-16x16.png' );
	$apple_url    = digitalproduk_theme_versioned_asset_uri( '/assets/icons/apple-touch-icon.png' );
	$manifest_url = digitalproduk_theme_versioned_asset_uri( '/assets/icons/site.webmanifest' );

	echo '<link rel="icon" href="' . esc_url( $ico_url ) . '" sizes="any">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $png_32_url ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="16x16" href="' . esc_url( $png_16_url ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" sizes="180x180" href="' . esc_url( $apple_url ) . '">' . "\n";
	echo '<link rel="manifest" href="' . esc_url( $manifest_url ) . '">' . "\n";
	echo '<meta name="theme-color" content="#0b1727">' . "\n";
}
add_action( 'wp_head', 'digitalproduk_theme_render_site_icons', 2 );
add_action( 'admin_head', 'digitalproduk_theme_render_site_icons', 2 );
add_action( 'login_head', 'digitalproduk_theme_render_site_icons', 2 );

add_filter( 'get_site_icon_url', function( string $url, int $size ): string {
	if ( '' !== $url ) {
		return $url;
	}

	$file = $size > 0 && $size <= 192 ? '/assets/icons/icon-192.png' : '/assets/icons/icon-512.png';
	return digitalproduk_theme_versioned_asset_uri( $file );
}, 10, 2 );

add_filter( 'language_attributes', function( string $output ): string {
	if ( is_admin() ) {
		return $output;
	}

	$replaced = preg_replace( '/\blang=(["\'])en(?:-[A-Za-z]+)?\1/i', 'lang="id-ID"', $output, 1 );
	return is_string( $replaced ) ? $replaced : $output;
} );

/**
 * Resolves the SEO context (title, description, URL, OG type, OG image) for the current request.
 *
 * @return array<string, mixed>
 */
function digitalproduk_theme_seo_context(): array {
	$is_front = is_front_page();
	$is_hrd   = function_exists( 'digitalproduk_theme_is_hrd_landing' ) && digitalproduk_theme_is_hrd_landing();
	$option   = function_exists( 'digitalproduk_theme_hrd_marketing_option' ) ? digitalproduk_theme_hrd_marketing_option() : '';

	$brand_name = 'Indotechnology';
	$default_og = digitalproduk_theme_versioned_asset_uri( '/assets/images/og-indotechnology.jpg' );
	$hrd_og     = digitalproduk_theme_versioned_asset_uri( '/assets/images/og-hrd-starterpack.jpg' );

	if ( $is_hrd ) {
		$title       = 'HRD Starterpack 2027 — Panduan, SOP, KPI & Template HR Siap Pakai | Indotechnology';
		$description = 'Paket lengkap HRD Starterpack 2027: Panduan HRD PDF, contoh kontrak kerja PKWT/PKWTT, Master SOP HRD & GA, Scorecard KPI Excel otomatis, dan Bank Prompt AI. Akses Google Drive, sekali bayar Rp75.000.';
		$url         = is_singular() ? (string) get_permalink() : home_url( '/hrd-2/' );
		return [
			'title'       => $title,
			'description' => $description,
			'url'         => $url,
			'og_type'     => 'product',
			'image'       => $hrd_og,
			'image_alt'   => 'HRD Starterpack 2027 oleh Indotechnology — panduan, SOP, KPI Excel, dan template kerja HRD',
			'brand'       => $brand_name,
			'is_hrd'      => true,
			'hrd_option'  => $option,
		];
	}

	if ( $is_front ) {
		return [
			'title'       => 'Indotechnology — Produk Digital, Panduan & Template Kerja Siap Pakai',
			'description' => 'Koleksi produk digital Indotechnology: panduan praktis, template Excel & Word, SOP perusahaan, dan toolkit siap pakai untuk tim HR, operasional, dan bisnis.',
			'url'         => home_url( '/' ),
			'og_type'     => 'website',
			'image'       => $default_og,
			'image_alt'   => 'Indotechnology — Build, Innovate, Grow',
			'brand'       => $brand_name,
			'is_hrd'      => false,
			'hrd_option'  => '',
		];
	}

	if ( is_singular() ) {
		$post      = get_queried_object();
		$post_name = $post instanceof WP_Post ? $post->post_name : '';
		$raw_title = wp_strip_all_tags( get_the_title() );

		if ( 'digital_product' === ( $post->post_type ?? '' ) ) {
			$og_type = 'product';
		} else {
			$og_type = 'website';
		}

		$excerpt = $post instanceof WP_Post && has_excerpt( $post ) ? wp_strip_all_tags( get_the_excerpt( $post ) ) : '';
		if ( '' === $excerpt ) {
			if ( 'checkout' === $post_name ) {
				$excerpt = 'Halaman checkout pembayaran produk digital Indotechnology.';
			} elseif ( 'thank-you' === $post_name ) {
				$excerpt = 'Halaman konfirmasi pesanan dan akses produk digital Indotechnology.';
			} else {
				$excerpt = 'Panduan, template kerja, dan perangkat lunak produktivitas siap pakai dari Indotechnology.';
			}
		}

		return [
			'title'       => $raw_title . ' | ' . $brand_name,
			'description' => wp_trim_words( $excerpt, 28, '...' ),
			'url'         => (string) get_permalink( $post ),
			'og_type'     => $og_type,
			'image'       => $default_og,
			'image_alt'   => $raw_title . ' — ' . $brand_name,
			'brand'       => $brand_name,
			'is_hrd'      => false,
			'hrd_option'  => '',
		];
	}

	$archive_title = is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : $brand_name;
	global $wp;
	$current_url = isset( $wp->request ) ? home_url( user_trailingslashit( $wp->request ) ) : home_url( '/' );

	return [
		'title'       => $archive_title . ' | ' . $brand_name,
		'description' => 'Panduan, template kerja, dan produk digital siap pakai dari Indotechnology.',
		'url'         => $current_url,
		'og_type'     => 'website',
		'image'       => $default_og,
		'image_alt'   => 'Indotechnology — Produk Digital',
		'brand'       => $brand_name,
		'is_hrd'      => false,
		'hrd_option'  => '',
	];
}

add_filter( 'pre_get_document_title', function( string $title ): string {
	if ( is_front_page() ) {
		return 'Indotechnology — Produk Digital, Panduan & Template Kerja Siap Pakai';
	}

	if ( function_exists( 'digitalproduk_theme_is_hrd_landing' ) && digitalproduk_theme_is_hrd_landing() ) {
		return 'HRD Starterpack 2027 — Panduan, SOP, KPI & Template HR Siap Pakai | Indotechnology';
	}

	return $title;
} );

add_filter( 'document_title_parts', function( array $parts ): array {
	$parts['site'] = 'Indotechnology';
	return $parts;
} );

/**
 * Emits description, canonical (for non-singular routes), Open Graph, and Twitter tags.
 */
add_action( 'wp_head', function(): void {
	if ( is_search() || is_404() ) {
		return;
	}

	$seo = digitalproduk_theme_seo_context();

	echo '<meta name="description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";

	if ( ! is_singular() && ! empty( $seo['url'] ) ) {
		echo '<link rel="canonical" href="' . esc_url( $seo['url'] ) . '">' . "\n";
	}

	echo '<meta property="og:locale" content="id_ID">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $seo['og_type'] ) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $seo['brand'] ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $seo['url'] ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $seo['image'] ) . '">' . "\n";
	echo '<meta property="og:image:width" content="1200">' . "\n";
	echo '<meta property="og:image:height" content="630">' . "\n";
	echo '<meta property="og:image:alt" content="' . esc_attr( $seo['image_alt'] ) . '">' . "\n";

	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $seo['title'] ) . '">' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $seo['image'] ) . '">' . "\n";
}, 1 );

/**
 * Emits structured data JSON-LD graph (Organization, WebSite, WebPage, plus Product & FAQPage on HRD landings).
 */
add_action( 'wp_head', function(): void {
	if ( is_search() || is_404() || is_page( [ 'checkout', 'thank-you' ] ) ) {
		return;
	}

	$seo      = digitalproduk_theme_seo_context();
	$site_url = home_url( '/' );
	$org_id   = $site_url . '#organization';
	$web_id   = $site_url . '#website';
	$page_url = $seo['url'];
	$page_id  = $page_url . '#webpage';
	$logo_url = digitalproduk_theme_versioned_asset_uri( '/assets/icons/icon-512.png' );
	$lynk_url = function_exists( 'digitalproduk_theme_hrd_lynk_product_url' )
		? digitalproduk_theme_hrd_lynk_product_url()
		: 'https://lynk.id/indotech-berkah-abadi/wg40k31ng6j1';

	$graph = [
		[
			'@type'  => 'Organization',
			'@id'    => $org_id,
			'name'   => 'Indotechnology',
			'url'    => $site_url,
			'logo'   => [
				'@type'  => 'ImageObject',
				'url'    => $logo_url,
				'width'  => 512,
				'height' => 512,
			],
			'sameAs' => [
				function_exists( 'digitalproduk_theme_hrd_lynk_profile_url' )
					? digitalproduk_theme_hrd_lynk_profile_url()
					: 'https://lynk.id/indotech-berkah-abadi',
			],
		],
		[
			'@type'      => 'WebSite',
			'@id'        => $web_id,
			'url'        => $site_url,
			'name'       => 'Indotechnology',
			'inLanguage' => 'id-ID',
			'publisher'  => [ '@id' => $org_id ],
		],
		[
			'@type'       => 'WebPage',
			'@id'         => $page_id,
			'url'         => $page_url,
			'name'        => $seo['title'],
			'description' => $seo['description'],
			'inLanguage'  => 'id-ID',
			'isPartOf'    => [ '@id' => $web_id ],
			'about'       => [ '@id' => $org_id ],
		],
	];

	if ( ! empty( $seo['is_hrd'] ) ) {
		$graph[] = [
			'@type'       => 'Product',
			'@id'         => $page_url . '#product',
			'name'        => 'HRD Starterpack 2027',
			'description' => $seo['description'],
			'image'       => [ $seo['image'] ],
			'brand'       => [
				'@type' => 'Brand',
				'name'  => 'Indotechnology',
			],
			'offers'      => [
				'@type'         => 'Offer',
				'url'           => $lynk_url,
				'priceCurrency' => 'IDR',
				'price'         => '75000',
				'availability'  => 'https://schema.org/InStock',
				'seller'        => [ '@id' => $org_id ],
			],
		];

		if ( 'opsi-2' === ( $seo['hrd_option'] ?? '' ) ) {
			$graph[] = [
				'@type'      => 'FAQPage',
				'@id'        => $page_url . '#faq',
				'mainEntity' => [
					[
						'@type'          => 'Question',
						'name'           => 'Apa yang saya dapat dalam satu pembelian?',
						'acceptedAnswer' => [
							'@type' => 'Answer',
							'text'  => 'Anda mendapat seluruh materi yang tercantum di daftar isi paket, termasuk panduan PDF, template Word dan Excel, Bank Prompt AI, serta pustaka bonus.',
						],
					],
					[
						'@type'          => 'Question',
						'name'           => 'Apakah template KPI Excel bisa diedit?',
						'acceptedAnswer' => [
							'@type' => 'Answer',
							'text'  => 'Bisa. Anda dapat mengubah indikator, target, bobot, dan realisasi. Buat salinan file untuk setiap tim atau periode evaluasi.',
						],
					],
					[
						'@type'          => 'Question',
						'name'           => 'Apakah ada lembar untuk memantau KPI setiap bulan?',
						'acceptedAnswer' => [
							'@type' => 'Answer',
							'text'  => 'Ada. Lembar Monitoring menyediakan kolom Januari sampai Desember dan ruang untuk catatan tindak lanjut.',
						],
					],
					[
						'@type'          => 'Question',
						'name'           => 'Bagaimana cara membeli dan mengakses paketnya?',
						'acceptedAnswer' => [
							'@type' => 'Answer',
							'text'  => 'Buka halaman produk di Lynk.id dan ikuti petunjuk pembelian. Setelah pembayaran, ikuti tautan akses paket pada detail pesanan atau email dari Lynk.id.',
						],
					],
				],
			];
		}
	}

	$payload = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	echo '<script type="application/ld+json">' . wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 3 );

add_filter( 'wp_robots', function( array $robots ): array {
	if ( is_page( [ 'checkout', 'thank-you', 'sample-page' ] ) || is_search() || is_404() ) {
		unset( $robots['index'], $robots['follow'], $robots['max-image-preview'], $robots['max-snippet'], $robots['max-video-preview'] );
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		return $robots;
	}

	$robots['max-snippet']       = '-1';
	$robots['max-video-preview'] = '-1';
	$robots['max-image-preview'] = 'large';
	return $robots;
}, 20 );

add_filter( 'wp_sitemaps_add_provider', function( $provider, string $name ) {
	if ( 'users' === $name ) {
		return false;
	}

	return $provider;
}, 10, 2 );

add_filter( 'wp_sitemaps_posts_query_args', function( array $args, string $post_type ): array {
	if ( 'page' !== $post_type ) {
		return $args;
	}

	$excluded_ids = [];
	foreach ( [ 'checkout', 'thank-you', 'sample-page' ] as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page instanceof WP_Post ) {
			$excluded_ids[] = (int) $page->ID;
		}
	}

	if ( ! empty( $excluded_ids ) ) {
		$existing             = isset( $args['post__not_in'] ) && is_array( $args['post__not_in'] ) ? $args['post__not_in'] : [];
		$args['post__not_in'] = array_values( array_unique( array_merge( $existing, $excluded_ids ) ) );
	}

	return $args;
}, 10, 2 );

add_filter( 'robots_txt', function( string $output, bool $public ): string {
	if ( ! $public ) {
		return $output;
	}

	$additions = '';
	if ( false === stripos( $output, 'Disallow: /checkout/' ) ) {
		$additions .= "Disallow: /checkout/\n";
	}
	if ( false === stripos( $output, 'Disallow: /thank-you/' ) ) {
		$additions .= "Disallow: /thank-you/\n";
	}

	if ( '' === $additions ) {
		return $output;
	}

	if ( preg_match( '/Disallow:\s*\/wp-admin\/\R?/i', $output ) ) {
		return (string) preg_replace( '/(Disallow:\s*\/wp-admin\/\R?)/i', '$1' . $additions, $output, 1 );
	}

	return rtrim( $output ) . "\n" . $additions;
}, 10, 2 );
