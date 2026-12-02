import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit({ attributes, setAttributes }) {
    const { productId } = attributes;
    const { records } = useEntityRecords('postType', 'digital_product', { per_page: -1, status: 'publish' });

    const options = [
        { label: __('Ikuti Konteks Produk Saat Ini', 'digitalproduk-core'), value: 0 },
        ...(records || []).map((item) => ({
            label: item.title?.rendered || `#${item.id}`,
            value: item.id,
        })),
    ];

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Sumber Produk', 'digitalproduk-core')}>
                    <SelectControl
                        label={__('Pilih Produk Digital', 'digitalproduk-core')}
                        value={productId}
                        options={options}
                        onChange={(val) => setAttributes({ productId: parseInt(val, 10) || 0 })}
                    />
                </PanelBody>
            </InspectorControls>
            <ServerSideRender block="digitalproduk/product-gallery" attributes={attributes} />
        </div>
    );
}
