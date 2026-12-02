<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$target_id = absint( $attributes['productId'] ?? 0 );
if ( ! $target_id && ! empty( $attributes['productSlug'] ) ) {
    $target = get_page_by_path( sanitize_title( $attributes['productSlug'] ), OBJECT, 'digital_product' );
    $target_id = $target && 'publish' === $target->post_status ? $target->ID : 0;
} elseif ( ! $target_id ) {
    $target_id = absint( $block->context['postId'] ?? get_the_ID() );
}

$product = ( $target_id && get_post_type( $target_id ) === 'digital_product' )
    ? digitalproduk_get_product_data( $target_id )
    : null;

$cta_label   = $attributes['ctaLabel'] ?? 'Beli Sekarang';
$cta_action  = $attributes['ctaAction'] ?? 'checkout-locked';
$scroll_to   = $attributes['scrollTarget'] ?? '#checkout-form';
$show_wa     = ! empty( $attributes['showWhatsApp'] );
$wa_number   = preg_replace( '/[^0-9]/', '', (string) ( $attributes['whatsAppNumber'] ?? '6281234567890' ) );
$show_badge  = ! empty( $attributes['showBadge'] );
$badge_text    = $attributes['badgeText'] ?? 'Download Instan';
$link_category = ! isset( $attributes['linkCategory'] ) || ! empty( $attributes['linkCategory'] );

$wrapper_attributes = get_block_wrapper_attributes( [ 'class' => 'dp-buy-card' ] );

if ( ! $product ) :
    ?>
    <div <?php echo $wrapper_attributes; ?>>
        <div class="dp-buy-empty">
            <?php esc_html_e( 'Pilih Produk Digital pada pengaturan blok Kartu Beli.', 'digitalproduk-core' ); ?>
        </div>
    </div>
    <?php
    return;
endif;

if ( $cta_action === 'scroll' ) {
    $cta_href = $scroll_to;
} elseif ( $cta_action === 'checkout' ) {
    $cta_href = add_query_arg( [ 'product_id' => $product['id'] ], home_url( '/checkout/' ) );
} else {
    $cta_href = add_query_arg( [ 'product_id' => $product['id'], 'locked' => '1' ], home_url( '/checkout/' ) );
}

if ( ( $attributes['presentation'] ?? '' ) === 'editorial' ) :
    $editorial_title = trim( $attributes['editorialTitle'] ?? '' ) ?: html_entity_decode( $product['title'], ENT_QUOTES, 'UTF-8' );
    ?>
    <div <?php echo $wrapper_attributes; ?>>
        <div class="offer-card-header">
            <h3><?php echo esc_html( $editorial_title ); ?></h3>
            <?php if ( $show_badge ) : ?><span><?php echo esc_html( $badge_text ); ?></span><?php endif; ?>
        </div>
        <?php if ( $product['orig_fmt'] ) : ?>
            <div class="offer-comparison">
                <div><span><?php esc_html_e( 'Harga normal', 'digitalproduk-core' ); ?></span><del class="offer-previous-price"><?php echo esc_html( $product['orig_fmt'] ); ?><span class="offer-price-strike" aria-hidden="true"></span></del></div>
            </div>
        <?php endif; ?>
        <div class="offer-price-action">
            <div><p><?php esc_html_e( 'Harga paket', 'digitalproduk-core' ); ?></p><p class="offer-current-price"><?php echo esc_html( $product['price_fmt'] ); ?></p></div>
            <a class="editorial-button" href="<?php echo esc_url( $cta_href ); ?>"><?php echo esc_html( $cta_label ); ?></a>
        </div>
    </div>
    <?php return; ?>
<?php endif;
?>
<div <?php echo $wrapper_attributes; ?>>
    <div class="dp-buy-top">
        <?php if ( $link_category ) : ?>
            <a href="<?php echo esc_url( $product['category_url'] ); ?>" class="dp-buy-cat">
                <?php echo esc_html( $product['category_name'] ); ?>
            </a>
        <?php else : ?>
            <span class="dp-buy-cat"><?php echo esc_html( $product['category_name'] ); ?></span>
        <?php endif; ?>
        <?php if ( $show_badge ) : ?>
            <span class="dp-buy-badge">
                <span class="dp-buy-dot" aria-hidden="true"></span>
                <span><?php echo esc_html( $badge_text ); ?></span>
            </span>
        <?php endif; ?>
    </div>

    <h2 class="dp-buy-title"><?php echo esc_html( $product['title'] ); ?></h2>

    <div class="dp-buy-price-row">
        <span class="dp-buy-sale"><?php echo esc_html( $product['price_fmt'] ); ?></span>
        <?php if ( $product['orig_fmt'] ) : ?>
            <span class="dp-buy-orig"><?php echo esc_html( $product['orig_fmt'] ); ?></span>
        <?php endif; ?>
    </div>

    <a href="<?php echo esc_url( $cta_href ); ?>"
       class="dp-buy-cta"
       data-dp-track="InitiateCheckout"
       data-dp-id="<?php echo esc_attr( $product['id'] ); ?>"
       data-dp-name="<?php echo esc_attr( $product['title'] ); ?>"
       data-dp-value="<?php echo esc_attr( $product['sale_price'] ); ?>">
        <span><?php echo esc_html( $cta_label ); ?></span>
        <?php echo digitalproduk_get_icon( 'arrow-right', '', 16 ); ?>
    </a>

    <?php if ( $show_wa && $wa_number ) : ?>
        <div class="dp-buy-wa">
            <a href="<?php echo esc_url( 'https://wa.me/' . $wa_number . '?text=' . rawurlencode( 'Halo Indotechnology, saya ingin tanya produk: ' . html_entity_decode( $product['title'], ENT_QUOTES, 'UTF-8' ) ) ); ?>" target="_blank" rel="noopener">
                <?php echo digitalproduk_get_icon( 'message-circle', '', 14 ); ?>
                <span><?php esc_html_e( 'Tanya via WhatsApp', 'digitalproduk-core' ); ?></span>
            </a>
        </div>
    <?php endif; ?>

    <ul class="dp-buy-features">
        <li>
            <span class="dp-check-ico"><?php echo digitalproduk_get_icon( 'check', '', 15 ); ?></span>
            <span>Format: <strong><?php echo esc_html( $product['file_format'] ); ?></strong></span>
        </li>
        <?php foreach ( $product['features'] as $feat ) : ?>
            <li>
                <span class="dp-check-ico"><?php echo digitalproduk_get_icon( 'check', '', 15 ); ?></span>
                <span><?php echo esc_html( $feat ); ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
