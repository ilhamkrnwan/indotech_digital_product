<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$target_id = ! empty( $attributes['productId'] )
    ? absint( $attributes['productId'] )
    : ( ! empty( $block->context['postId'] ) ? absint( $block->context['postId'] ) : get_the_ID() );

$slides = ( $target_id && get_post_type( $target_id ) === 'digital_product' )
    ? digitalproduk_get_product_slides( $target_id )
    : [];

$wrapper_attributes = get_block_wrapper_attributes( [ 'class' => 'dp-gallery-block' ] );
?>
<div <?php echo $wrapper_attributes; ?>>
    <?php if ( ! empty( $slides ) ) : ?>
        <div class="dp-gallery-main-frame">
            <img src="<?php echo esc_url( $slides[0]['url'] ); ?>"
                 alt="<?php echo esc_attr( $slides[0]['title'] ); ?>"
                 class="dp-gallery-main-img" />
        </div>

        <?php if ( count( $slides ) > 1 ) : ?>
            <div class="dp-gallery-thumbs">
                <?php foreach ( $slides as $index => $slide ) : ?>
                    <button type="button"
                            class="dp-gallery-thumb <?php echo $index === 0 ? 'is-active' : ''; ?>"
                            data-preview="<?php echo esc_url( $slide['url'] ); ?>"
                            data-title="<?php echo esc_attr( $slide['title'] ); ?>"
                            aria-label="<?php echo esc_attr( sprintf( __( 'Tampilkan slide %d', 'digitalproduk-core' ), $index + 1 ) ); ?>">
                        <img src="<?php echo esc_url( $slide['url'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>" />
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else : ?>
        <div class="dp-gallery-placeholder">
            <?php esc_html_e( 'Pilih Produk Digital pada panel pengaturan blok untuk menampilkan galeri preview.', 'digitalproduk-core' ); ?>
        </div>
    <?php endif; ?>
</div>
