<?php
/**
 * Custom Post Type, Taxonomy, Meta Registration & Admin Meta Boxes
 *
 * @package DigitalProdukCore
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class DP_Core_Product_CPT {

    public function __construct() {
        add_action( 'init', [ $this, 'register_cpt_and_taxonomy' ], 5 );
        add_action( 'init', [ $this, 'register_product_meta' ], 10 );
        add_action( 'add_meta_boxes', [ $this, 'add_product_meta_boxes' ] );
        add_action( 'save_post_digital_product', [ $this, 'save_product_meta_boxes' ] );
    }

    public function register_cpt_and_taxonomy() {
        $labels = [
            'name'               => _x( 'Produk Digital', 'post type general name', 'digitalproduk-core' ),
            'singular_name'      => _x( 'Produk Digital', 'post type singular name', 'digitalproduk-core' ),
            'menu_name'          => _x( 'Produk Digital', 'admin menu', 'digitalproduk-core' ),
            'add_new'            => _x( 'Tambah Produk Baru', 'digital_product', 'digitalproduk-core' ),
            'add_new_item'       => __( 'Tambah Produk Digital Baru', 'digitalproduk-core' ),
            'edit_item'          => __( 'Edit Produk Digital', 'digitalproduk-core' ),
            'new_item'           => __( 'Produk Digital Baru', 'digitalproduk-core' ),
            'all_items'          => __( 'Semua Produk Digital', 'digitalproduk-core' ),
            'view_item'          => __( 'Lihat Produk Digital', 'digitalproduk-core' ),
            'search_items'       => __( 'Cari Produk Digital', 'digitalproduk-core' ),
            'not_found'          => __( 'Tidak ada produk ditemukan', 'digitalproduk-core' ),
            'not_found_in_trash' => __( 'Tidak ada produk di tong sampah', 'digitalproduk-core' ),
        ];

        register_post_type( 'digital_product', [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'produk' ],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-cart',
            'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ],
            'show_in_rest'       => true,
        ] );

        $tax_labels = [
            'name'              => _x( 'Kategori Produk', 'taxonomy general name', 'digitalproduk-core' ),
            'singular_name'     => _x( 'Kategori Produk', 'taxonomy singular name', 'digitalproduk-core' ),
            'search_items'      => __( 'Cari Kategori', 'digitalproduk-core' ),
            'all_items'         => __( 'Semua Kategori', 'digitalproduk-core' ),
            'edit_item'         => __( 'Edit Kategori', 'digitalproduk-core' ),
            'update_item'       => __( 'Update Kategori', 'digitalproduk-core' ),
            'add_new_item'      => __( 'Tambah Kategori Baru', 'digitalproduk-core' ),
            'new_item_name'     => __( 'Nama Kategori Baru', 'digitalproduk-core' ),
            'menu_name'         => __( 'Kategori', 'digitalproduk-core' ),
        ];

        register_taxonomy( 'product_category', [ 'digital_product' ], [
            'hierarchical'      => true,
            'labels'            => $tax_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => [ 'slug' => 'kategori-produk' ],
            'show_in_rest'      => true,
        ] );
    }

    public function register_product_meta() {
        $meta_fields = [
            '_price'       => [ 'type' => 'integer', 'default' => 0 ],
            '_sale_price'  => [ 'type' => 'integer', 'default' => 0 ],
            '_checkout_price'       => [ 'type' => 'integer', 'default' => 0 ],
            '_checkout_bonus_value' => [ 'type' => 'integer', 'default' => 0 ],
            '_download_url'=> [ 'type' => 'string', 'default' => '' ],
            '_file_format' => [ 'type' => 'string', 'default' => 'ZIP Archive / Google Drive' ],
            '_access_note' => [ 'type' => 'string', 'default' => '' ],
            '_features'    => [ 'type' => 'string', 'default' => '' ],
        ];

        foreach ( $meta_fields as $key => $schema ) {
            register_post_meta( 'digital_product', $key, [
                'type'          => $schema['type'],
                'single'        => true,
                'default'       => $schema['default'],
                'show_in_rest'  => ! in_array( $key, [ '_download_url', '_checkout_price', '_checkout_bonus_value' ], true ),
                'auth_callback' => function() {
                    return current_user_can( 'edit_posts' );
                },
            ] );
        }
    }

    public function add_product_meta_boxes() {
        add_meta_box(
            'digitalproduk_pricing_box',
            'Harga & Fitur Produk Digital',
            [ $this, 'render_pricing_meta_box' ],
            'digital_product',
            'normal',
            'high'
        );

        add_meta_box(
            'digitalproduk_delivery_box',
            'Pengiriman File Digital (Akses Download)',
            [ $this, 'render_delivery_meta_box' ],
            'digital_product',
            'normal',
            'high'
        );
    }

    public function render_pricing_meta_box( $post ) {
        wp_nonce_field( 'digitalproduk_product_meta_action', 'digitalproduk_product_meta_nonce' );
        $price      = get_post_meta( $post->ID, '_price', true );
        $sale_price = get_post_meta( $post->ID, '_sale_price', true );
        $features   = get_post_meta( $post->ID, '_features', true );
        ?>
        <table class="form-table" style="margin-top: 0;">
            <tr>
                <th scope="row"><label for="dp_price">Harga Normal (Rp)</label></th>
                <td>
                    <input type="number" min="0" step="1000" name="_price" id="dp_price" value="<?php echo esc_attr( $price ); ?>" class="regular-text" placeholder="299000" />
                    <p class="description">Harga coret / reguler dalam Rupiah tanpa titik.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="dp_sale_price">Harga Jual / Promo (Rp)</label></th>
                <td>
                    <input type="number" min="0" step="1000" name="_sale_price" id="dp_sale_price" value="<?php echo esc_attr( $sale_price ); ?>" class="regular-text" placeholder="149000" />
                    <p class="description">Harga promo di katalog. Kosongkan jika sama dengan harga normal.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="dp_checkout_price">Harga Checkout Harian (Rp)</label></th>
                <td>
                    <input type="number" min="0" step="1" name="_checkout_price" id="dp_checkout_price" value="<?php echo esc_attr( get_post_meta( $post->ID, '_checkout_price', true ) ); ?>" class="regular-text" />
                    <p class="description">Aktif jika lebih rendah dari harga katalog. Periode promo diperbarui setiap tengah malam WIB.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="dp_checkout_bonus_value">Nilai Bonus Checkout (Rp)</label></th>
                <td>
                    <input type="number" min="0" step="1" name="_checkout_bonus_value" id="dp_checkout_bonus_value" value="<?php echo esc_attr( get_post_meta( $post->ID, '_checkout_bonus_value', true ) ); ?>" class="regular-text" />
                    <p class="description">Nilai bonus yang disertakan gratis dalam paket ketika promo checkout aktif.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="dp_features">Daftar Fitur / Benefit (1 per baris)</label></th>
                <td>
                    <textarea name="_features" id="dp_features" rows="4" class="large-text" placeholder="100+ Template SOP & Kebijakan HR&#10;Kalkulator Payroll & PPh 21 Otomatis&#10;Update materi gratis"><?php echo esc_textarea( is_array( $features ) ? implode( "\n", $features ) : $features ); ?></textarea>
                    <p class="description">Ditampilkan pada Product Buy Card dan ringkasan Checkout.</p>
                </td>
            </tr>
        </table>
        <?php
    }

    public function render_delivery_meta_box( $post ) {
        $download_url = get_post_meta( $post->ID, '_download_url', true );
        $file_format  = get_post_meta( $post->ID, '_file_format', true ) ?: 'ZIP Archive / Google Drive';
        $access_note  = get_post_meta( $post->ID, '_access_note', true );
        ?>
        <table class="form-table" style="margin-top: 0;">
            <tr>
                <th scope="row"><label for="digitalproduk_download_url">Link File Download (.zip / Google Drive)</label></th>
                <td>
                    <input type="url" name="_download_url" id="digitalproduk_download_url" value="<?php echo esc_attr( $download_url ); ?>" class="large-text" placeholder="https://drive.google.com/file/d/... atau https://domain.com/file.zip" />
                    <p class="description">Link share Google Drive akan otomatis dikonversi menjadi Direct Download Link melalui endpoint aman <code>?action=dpm_download</code>.</p>
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="digitalproduk_file_format">Format / Tipe File</label></th>
                <td>
                    <input type="text" name="_file_format" id="digitalproduk_file_format" value="<?php echo esc_attr( $file_format ); ?>" class="regular-text" placeholder="ZIP / DOCX & XLSX / Notion Link" />
                </td>
            </tr>
            <tr>
                <th scope="row"><label for="digitalproduk_access_note">Catatan Tambahan untuk Pembeli (Opsional)</label></th>
                <td>
                    <textarea name="_access_note" id="digitalproduk_access_note" rows="3" class="large-text" placeholder="Contoh: Ekstrak ZIP menggunakan WinRAR / 7-Zip terbaru."><?php echo esc_textarea( $access_note ); ?></textarea>
                </td>
            </tr>
        </table>
        <?php
    }

    public function save_product_meta_boxes( $post_id ) {
        if ( ! isset( $_POST['digitalproduk_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['digitalproduk_product_meta_nonce'] ) ), 'digitalproduk_product_meta_action' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        if ( isset( $_POST['_price'] ) ) {
            update_post_meta( $post_id, '_price', absint( wp_unslash( $_POST['_price'] ) ) );
        }
        if ( isset( $_POST['_sale_price'] ) ) {
            update_post_meta( $post_id, '_sale_price', absint( wp_unslash( $_POST['_sale_price'] ) ) );
        }
        foreach ( [ '_checkout_price', '_checkout_bonus_value' ] as $field ) {
            $value = $_POST[ $field ] ?? null;
            if ( is_string( $value ) && ( '' === $value || ctype_digit( $value ) ) ) {
                update_post_meta( $post_id, $field, (int) $value );
            }
        }
        if ( isset( $_POST['_features'] ) ) {
            update_post_meta( $post_id, '_features', sanitize_textarea_field( wp_unslash( $_POST['_features'] ) ) );
        }
        if ( isset( $_POST['_download_url'] ) ) {
            update_post_meta( $post_id, '_download_url', esc_url_raw( trim( wp_unslash( $_POST['_download_url'] ) ) ) );
        }
        if ( isset( $_POST['_file_format'] ) ) {
            update_post_meta( $post_id, '_file_format', sanitize_text_field( wp_unslash( $_POST['_file_format'] ) ) );
        }
        if ( isset( $_POST['_access_note'] ) ) {
            update_post_meta( $post_id, '_access_note', sanitize_textarea_field( wp_unslash( $_POST['_access_note'] ) ) );
        }
    }
}
