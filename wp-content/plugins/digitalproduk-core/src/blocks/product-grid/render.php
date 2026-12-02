<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$columns        = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$posts_per_page = max( 1, min( 24, (int) ( $attributes['postsPerPage'] ?? 12 ) ) );
$category_slug  = sanitize_title( (string) ( $attributes['categorySlug'] ?? '' ) );
$show_filter    = ! empty( $attributes['showFilter'] );
$show_search    = ! empty( $attributes['showSearch'] );
$use_main_query = ! empty( $attributes['useMainQuery'] ) && ! is_admin();

$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

$categories = get_terms( [
    'taxonomy'   => 'product_category',
    'hide_empty' => false,
] );

if ( $use_main_query ) {
    global $wp_query;
    $query = $wp_query;
} else {
    $query_args = [
        'post_type'      => 'digital_product',
        'posts_per_page' => $posts_per_page,
        'post_status'    => 'publish',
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
$archive_url       = get_post_type_archive_link( 'digital_product' );

$wrapper_attributes = get_block_wrapper_attributes( [
    'class'           => 'dp-product-grid-block',
    'style'           => '--dp-cols:' . $columns . ';',
    'data-main-query' => $use_main_query ? '1' : '0',
] );
?>
<div <?php echo $wrapper_attributes; ?>>
    <?php if ( $show_search || ( $show_filter && ! empty( $categories ) && ! is_wp_error( $categories ) ) ) : ?>
        <div class="dp-catalog-controls">
            <?php if ( $show_search ) : ?>
                <form method="get" action="<?php echo esc_url( $archive_url ); ?>" class="dp-search-form" role="search">
                    <input type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="<?php esc_attr_e( 'Cari produk atau template...', 'digitalproduk-core' ); ?>" aria-label="<?php esc_attr_e( 'Cari produk digital', 'digitalproduk-core' ); ?>" />
                    <button type="submit"><?php esc_html_e( 'Cari', 'digitalproduk-core' ); ?></button>
                </form>
            <?php endif; ?>

            <?php if ( $show_filter && ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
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
                            <button type="button" class="dp-filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>" aria-pressed="false">
                                <?php echo esc_html( $cat->name ); ?>
                            </button>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if ( $query->have_posts() ) : ?>
        <div class="dp-products-grid">
            <?php
            while ( $query->have_posts() ) :
                $query->the_post();
                $product = digitalproduk_get_product_data( get_the_ID() );
                if ( ! $product ) {
                    continue;
                }
                $checkout_url = add_query_arg( [
                    'product_id' => $product['id'],
                    'locked'     => '1',
                ], home_url( '/checkout/' ) );
                ?>
                <article class="dp-product-card" data-category="<?php echo esc_attr( $product['category_slug'] ); ?>">
                    <a href="<?php echo esc_url( $product['permalink'] ); ?>" class="dp-card-thumb" aria-label="<?php echo esc_attr( $product['title'] ); ?>">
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
                            <a href="<?php echo esc_url( $product['permalink'] ); ?>"><?php echo esc_html( $product['title'] ); ?></a>
                        </h3>
                        <p class="dp-card-excerpt"><?php echo esc_html( $product['excerpt'] ); ?></p>
                        <div class="dp-card-footer">
                            <div class="dp-card-price-wrap">
                                <?php if ( $product['orig_fmt'] ) : ?>
                                    <span class="dp-price-orig"><?php echo esc_html( $product['orig_fmt'] ); ?></span>
                                <?php endif; ?>
                                <span class="dp-price-sale"><?php echo esc_html( $product['price_fmt'] ); ?></span>
                            </div>
                            <div class="dp-card-actions">
                                <a href="<?php echo esc_url( $product['permalink'] ); ?>" class="dp-btn dp-btn-secondary">
                                    <?php esc_html_e( 'Detail', 'digitalproduk-core' ); ?>
                                </a>
                                <a href="<?php echo esc_url( $checkout_url ); ?>"
                                   class="dp-btn dp-btn-primary"
                                   data-dp-track="InitiateCheckout"
                                   data-dp-id="<?php echo esc_attr( $product['id'] ); ?>"
                                   data-dp-name="<?php echo esc_attr( $product['title'] ); ?>"
                                   data-dp-value="<?php echo esc_attr( $product['sale_price'] ); ?>">
                                    <?php esc_html_e( 'Beli', 'digitalproduk-core' ); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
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

        <?php
        if ( ! $use_main_query ) {
            wp_reset_postdata();
        }
        ?>
    <?php else : ?>
        <div class="dp-empty-state">
            <p><?php esc_html_e( 'Belum ada produk digital yang cocok.', 'digitalproduk-core' ); ?></p>
        </div>
    <?php endif; ?>
</div>
