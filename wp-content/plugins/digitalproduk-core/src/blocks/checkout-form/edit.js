import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit({ attributes, setAttributes }) {
    const { productId, lockProduct, heading, subheading, whatsAppNumber } = attributes;
    const { records } = useEntityRecords('postType', 'digital_product', { per_page: -1, status: 'publish' });

    const options = [
        { label: __('Tidak ada default (pembeli memilih)', 'digitalproduk-core'), value: 0 },
        ...(records || []).map((item) => ({
            label: item.title?.rendered || `#${item.id}`,
            value: item.id,
        })),
    ];

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Pengaturan Checkout', 'digitalproduk-core')}>
                    <SelectControl
                        label={__('Produk Default / Terikat', 'digitalproduk-core')}
                        value={productId}
                        options={options}
                        onChange={(val) => setAttributes({ productId: parseInt(val, 10) || 0 })}
                    />
                    <ToggleControl
                        label={__('Kunci Produk (Sembunyikan Dropdown)', 'digitalproduk-core')}
                        checked={lockProduct}
                        onChange={(val) => setAttributes({ lockProduct: val })}
                        help={__('Aktifkan untuk Landing Page iklan agar pembeli fokus ke satu produk.', 'digitalproduk-core')}
                    />
                    <TextControl
                        label={__('Judul', 'digitalproduk-core')}
                        value={heading}
                        onChange={(val) => setAttributes({ heading: val })}
                    />
                    <TextControl
                        label={__('Subjudul', 'digitalproduk-core')}
                        value={subheading}
                        onChange={(val) => setAttributes({ subheading: val })}
                    />
                    <TextControl
                        label={__('Nomor WhatsApp Bantuan (62...)', 'digitalproduk-core')}
                        value={whatsAppNumber}
                        onChange={(val) => setAttributes({ whatsAppNumber: val })}
                    />
                </PanelBody>
            </InspectorControls>

            <ServerSideRender block="digitalproduk/checkout-form" attributes={attributes} />
        </div>
    );
}
