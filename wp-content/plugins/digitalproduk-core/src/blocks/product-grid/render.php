<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$max_preview_posts = 24;
$columns        = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$posts_per_page = max( 1, min( $max_preview_posts, (int) ( $attributes['postsPerPage'] ?? 12 ) ) );
$category_slug  = sanitize_title( (string) ( $attributes['categorySlug'] ?? '' ) );
$show_filter    = ! empty( $attributes['showFilter'] );
$show_search    = ! empty( $attributes['showSearch'] );
$use_main_query = ! empty( $attributes['useMainQuery'] ) && ! is_admin();
$prioritize_ready = ! $use_main_query && ! empty( $attributes['prioritizeReady'] );

$search_query = get_search_query( false );

$categories = get_terms( [
    'taxonomy'   => 'product_category',
    'hide_empty' => true,
] );

if ( $use_main_query ) {
    global $wp_query;
    $query = $wp_query;
} else {
    $query_args = [
        'post_type'      => 'digital_product',
        'posts_per_page' => $prioritize_ready ? $max_preview_posts : $posts_per_page,
        'post_status'    => 'publish',
        'no_found_rows'  => true,
    ];

    if ( $category_slug ) {
        $query_args['tax_query'] = [
            [
                'taxonomy' => 'product_category',
                'field'    => 'slug',
                'terms'    => $category_slug,
            ],
        ];
    }

    $query = new WP_Query( $query_args );
}

$current_term_slug = is_tax( 'product_category' ) ? get_queried_object()->slug : '';
$show_category_filter = $show_filter && is_array( $categories ) && $categories
    && ( $current_term_slug || count( $categories ) > 1 );
$archive_url       = get_post_type_archive_link( 'digital_product' );
$gateway_ready     = class_exists( 'DPM_Midtrans_Client' )
    && class_exists( 'DPM_Midtrans_Orders' )
    && (bool) DPM_Midtrans_Client::get_server_key();
$hrd_page = get_page_by_path( 'hrd', OBJECT, 'page' );
$hrd_url  = $hrd_page && 'publish' === $hrd_page->post_status ? get_permalink( $hrd_page ) : '';
$products = [];
$preview_only = [];

foreach ( $query->posts as $product_post ) {
    $product = digitalproduk_get_product_data( $product_post );
    if ( ! $product ) {
        continue;
    }

    $product['ready'] = $gateway_ready
        && $product['checkout_price'] > 0
        && DPM_Midtrans_Orders::has_fulfillment( $product['id'] );
    $product['is_hrd'] = 'hrd-starterpack' === $product['slug'];
    $product['detail_url'] = $product['is_hrd'] && $hrd_url ? $hrd_url : $product['permalink'];
    $product['cover'] = apply_filters( 'digitalproduk_catalog_product_cover', $product['cover'], $product );

    if ( $prioritize_ready && ! $product['ready'] ) {
        $preview_only[] = $product;
        continue;
    }

    $products[] = $product;
    if ( $prioritize_ready && count( $products ) >= $posts_per_page ) {
        break;
    }
}
if ( $prioritize_ready ) {
    $products = array_slice( array_merge( $products, $preview_only ), 0, $posts_per_page );
}
$preview_categories = array_fill_keys( array_column( $products, 'category_slug' ), true );

$wrapper_attributes = get_block_wrapper_attributes( [
    'class'           => 'dp-product-grid-block',
    'style'           => '--dp-cols:' . $columns . ';',
    'data-main-query' => $use_main_query ? '1' : '0',
] );
?>
<div <?php echo $wrapper_attributes; ?>>
    <?php if ( $use_main_query && is_search() && '' !== $search_query ) : ?>
        <p class="dp-catalog-search-caption">
            <?php echo esc_html( sprintf( __( 'Hasil pencarian untuk “%s”', 'digitalproduk-core' ), $search_query ) ); ?>
            <a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Hapus pencarian', 'digitalproduk-core' ); ?></a>
        </p>
    <?php endif; ?>
    <?php if ( $show_search || $show_category_filter ) : ?>
        <div class="dp-catalog-controls">
            <?php if ( $show_search ) : ?>
                <form method="get" action="<?php echo esc_url( $archive_url ); ?>" class="dp-search-form" role="search">
                    <input type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="<?php esc_attr_e( 'Cari produk atau template...', 'digitalproduk-core' ); ?>" aria-label="<?php esc_attr_e( 'Cari produk digital', 'digitalproduk-core' ); ?>" />
                    <button type="submit"><?php esc_html_e( 'Cari', 'digitalproduk-core' ); ?></button>
                </form>
            <?php endif; ?>

            <?php if ( $show_category_filter ) : ?>
                <div class="dp-filter-list" role="group" aria-label="<?php esc_attr_e( 'Filter Kategori', 'digitalproduk-core' ); ?>">
                    <?php if ( $use_main_query ) : ?>
                        <a href="<?php echo esc_url( $archive_url ); ?>" class="dp-filter-btn <?php echo empty( $current_term_slug ) ? 'is-active' : ''; ?>">
                            <?php esc_html_e( 'Semua', 'digitalproduk-core' ); ?>
                        </a>
                        <?php foreach ( $categories as $cat ) : ?>
                            <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="dp-filter-btn <?php echo ( $current_term_slug === $cat->slug ) ? 'is-active' : ''; ?>">
                                <span><?php echo esc_html( $cat->name ); ?></span>
                                <span>(<?php echo (int) $cat->count; ?>)</span>
                            </a>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <button type="button" class="dp-filter-btn is-active" data-filter="all" aria-pressed="true">
                            <?php esc_html_e( 'Semua', 'digitalproduk-core' ); ?>
                        </button>
                        <?php foreach ( $categories as $cat ) : ?>
                            <?php if ( $prioritize_ready && ! isset( $preview_categories[ $cat->slug ] ) ) : ?>
                                <?php $category_url = get_term_link( $cat ); ?>
                                <?php if ( ! is_wp_error( $category_url ) ) : ?>
                                    <a class="dp-filter-btn" href="<?php echo esc_url( $category_url ); ?>"><?php echo esc_html( $cat->name ); ?></a>
                                <?php endif; ?>
                            <?php else : ?>
                                <button type="button" class="dp-filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>" aria-pressed="false">
                                    <?php echo esc_html( $cat->name ); ?>
                                </button>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ( $products ) : ?>
        <div class="dp-products-grid">
            <?php
            foreach ( $products as $product ) :
                $checkout_url = add_query_arg( [
                    'product_id' => $product['id'],
                    'locked'     => '1',
                ], home_url( '/checkout/' ) );
                ?>
                <article class="dp-product-card" data-category="<?php echo esc_attr( $product['category_slug'] ); ?>">
                    <a href="<?php echo esc_url( $product['detail_url'] ); ?>" class="dp-card-thumb" aria-label="<?php echo esc_attr( $product['title'] ); ?>">
                        <?php if ( $product['cover'] ) : ?>
                            <img src="<?php echo esc_url( $product['cover'] ); ?>" alt="<?php echo esc_attr( $product['title'] ); ?>" loading="lazy" />
                        <?php else : ?>
                            <div class="dp-card-thumb-fallback"><?php echo esc_html( $product['category_name'] ); ?></div>
                        <?php endif; ?>
                    </a>
                    <div class="dp-card-body">
                        <a href="<?php echo esc_url( $product['category_url'] ); ?>" class="dp-card-category">
                            <?php echo esc_html( $product['category_name'] ); ?>
                        </a>
                        <h3 class="dp-card-title">
                            <a href="<?php echo esc_url( $product['detail_url'] ); ?>"><?php echo esc_html( $product['title'] ); ?></a>
                        </h3>
                        <p class="dp-card-excerpt"><?php echo esc_html( $product['excerpt'] ); ?></p>
                        <div class="dp-card-footer">
                            <?php if ( $product['ready'] ) : ?>
                                <div class="dp-card-price-wrap">
                                    <?php if ( $product['orig_fmt'] ) : ?>
                                        <span class="dp-price-orig"><?php echo esc_html( $product['orig_fmt'] ); ?></span>
                                    <?php endif; ?>
                                    <span class="dp-price-sale"><?php echo esc_html( $product['price_fmt'] ); ?></span>
                                </div>
                            <?php else : ?>
                                <p class="dp-card-status"><?php esc_html_e( 'Belum bisa dibeli', 'digitalproduk-core' ); ?></p>
                            <?php endif; ?>
                            <div class="dp-card-actions">
                                <a href="<?php echo esc_url( $product['detail_url'] ); ?>" class="dp-btn dp-btn-secondary">
                                    <?php echo esc_html( $product['is_hrd'] ? __( 'Lihat isi paket', 'digitalproduk-core' ) : __( 'Detail', 'digitalproduk-core' ) ); ?>
                                </a>
                                <?php if ( $product['ready'] ) : ?>
                                    <a href="<?php echo esc_url( $checkout_url ); ?>"
                                       class="dp-btn dp-btn-primary"
                                       data-dp-track="InitiateCheckout"
                                       data-dp-id="<?php echo esc_attr( $product['id'] ); ?>"
                                       data-dp-name="<?php echo esc_attr( $product['title'] ); ?>"
                                       data-dp-value="<?php echo esc_attr( $product['checkout_price'] ); ?>">
                                        <?php esc_html_e( 'Beli', 'digitalproduk-core' ); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ( $use_main_query ) : ?>
            <div class="dp-pagination">
                <?php
                the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => '&larr; Sebelumnya',
                    'next_text' => 'Selanjutnya &rarr;',
                ] );
                ?>
            </div>
        <?php endif; ?>

    <?php else : ?>
        <div class="dp-empty-state">
            <p><?php esc_html_e( 'Belum ada produk digital yang cocok.', 'digitalproduk-core' ); ?></p>
            <?php if ( $current_term_slug && $archive_url ) : ?>
                <a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Lihat katalog produk', 'digitalproduk-core' ); ?></a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
