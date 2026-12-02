import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, RangeControl, TextControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit({ attributes, setAttributes }) {
    const { columns, postsPerPage, categorySlug, showFilter, showSearch, useMainQuery } = attributes;

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Pengaturan Katalog', 'digitalproduk-core')}>
                    <RangeControl
                        label={__('Jumlah Kolom', 'digitalproduk-core')}
                        value={columns}
                        onChange={(val) => setAttributes({ columns: val })}
                        min={1}
                        max={4}
                    />
                    <RangeControl
                        label={__('Jumlah Produk Maksimal', 'digitalproduk-core')}
                        value={postsPerPage}
                        onChange={(val) => setAttributes({ postsPerPage: val })}
                        min={1}
                        max={24}
                    />
                    <TextControl
                        label={__('Filter Slug Kategori (Opsional)', 'digitalproduk-core')}
                        value={categorySlug}
                        onChange={(val) => setAttributes({ categorySlug: val })}
                        help={__('Kosongkan untuk menampilkan semua kategori.', 'digitalproduk-core')}
                    />
                    <ToggleControl
                        label={__('Tampilkan Filter Kategori', 'digitalproduk-core')}
                        checked={showFilter}
                        onChange={(val) => setAttributes({ showFilter: val })}
                    />
                    <ToggleControl
                        label={__('Tampilkan Kotak Pencarian', 'digitalproduk-core')}
                        checked={showSearch}
                        onChange={(val) => setAttributes({ showSearch: val })}
                    />
                    <ToggleControl
                        label={__('Gunakan Main Query Arsip WP', 'digitalproduk-core')}
                        checked={useMainQuery}
                        onChange={(val) => setAttributes({ useMainQuery: val })}
                        help={__('Aktifkan hanya di template arsip/taksonomi.', 'digitalproduk-core')}
                    />
                </PanelBody>
            </InspectorControls>

            <ServerSideRender block="digitalproduk/product-grid" attributes={attributes} />
        </div>
    );
}
