import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit({ attributes, setAttributes }) {
    const { productId, productSlug, presentation, editorialTitle, editorialBonusDescription, ctaLabel, ctaAction, scrollTarget, showWhatsApp, whatsAppNumber, showBadge, badgeText } = attributes;
    const { records } = useEntityRecords('postType', 'digital_product', { per_page: -1, status: 'publish' });

    const productOptions = [
        { label: __('Ikuti Konteks Produk Saat Ini', 'digitalproduk-core'), value: 0 },
        ...(records || []).map((item) => ({
            label: item.title?.rendered || `#${item.id}`,
            value: item.id,
        })),
    ];

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Produk & Tombol Beli', 'digitalproduk-core')}>
                    <SelectControl
                        label={__('Produk Digital Tertaut', 'digitalproduk-core')}
                        value={productId}
                        options={productOptions}
                        onChange={(val) => setAttributes({ productId: parseInt(val, 10) || 0 })}
                    />
                    <TextControl
                        label={__('Slug produk jika tidak memilih produk', 'digitalproduk-core')}
                        value={productSlug}
                        onChange={(value) => setAttributes({ productSlug: value })}
                    />
                    <SelectControl
                        label={__('Tampilan', 'digitalproduk-core')}
                        value={presentation}
                        options={[
                            { label: __('Kartu katalog', 'digitalproduk-core'), value: 'default' },
                            { label: __('Harga editorial', 'digitalproduk-core'), value: 'editorial' },
                        ]}
                        onChange={(value) => setAttributes({ presentation: value })}
                    />
                    {presentation === 'editorial' && (
                        <>
                            <TextControl
                                label={__('Judul kartu (opsional)', 'digitalproduk-core')}
                                value={editorialTitle}
                                onChange={(value) => setAttributes({ editorialTitle: value })}
                            />
                            <TextControl
                                label={__('Isi bonus checkout (opsional)', 'digitalproduk-core')}
                                value={editorialBonusDescription}
                                onChange={(value) => setAttributes({ editorialBonusDescription: value })}
                            />
                        </>
                    )}
                    <TextControl
                        label={__('Teks Tombol CTA', 'digitalproduk-core')}
                        value={ctaLabel}
                        onChange={(val) => setAttributes({ ctaLabel: val })}
                    />
                    <SelectControl
                        label={__('Aksi Tombol CTA', 'digitalproduk-core')}
                        value={ctaAction}
                        options={[
                            { label: __('Ke /checkout/ (Produk Terkunci untuk Iklan)', 'digitalproduk-core'), value: 'checkout-locked' },
                            { label: __('Ke /checkout/ (Bisa Ganti Produk)', 'digitalproduk-core'), value: 'checkout' },
                            { label: __('Scroll ke Form Checkout Embedded (#id)', 'digitalproduk-core'), value: 'scroll' },
                        ]}
                        onChange={(val) => setAttributes({ ctaAction: val })}
                    />
                    {ctaAction === 'scroll' && (
                        <TextControl
                            label={__('Target Anchor Scroll', 'digitalproduk-core')}
                            value={scrollTarget}
                            onChange={(val) => setAttributes({ scrollTarget: val })}
                        />
                    )}
                    <ToggleControl
                        label={__('Tampilkan Badge Status', 'digitalproduk-core')}
                        checked={showBadge}
                        onChange={(val) => setAttributes({ showBadge: val })}
                    />
                    {showBadge && (
                        <TextControl
                            label={__('Teks Badge', 'digitalproduk-core')}
                            value={badgeText}
                            onChange={(val) => setAttributes({ badgeText: val })}
                        />
                    )}
                    <ToggleControl
                        label={__('Tampilkan Link WhatsApp', 'digitalproduk-core')}
                        checked={showWhatsApp}
                        onChange={(val) => setAttributes({ showWhatsApp: val })}
                    />
                    {showWhatsApp && (
                        <TextControl
                            label={__('Nomor WhatsApp (62...)', 'digitalproduk-core')}
                            value={whatsAppNumber}
                            onChange={(val) => setAttributes({ whatsAppNumber: val })}
                        />
                    )}
                </PanelBody>
            </InspectorControls>
            <ServerSideRender block="digitalproduk/product-buy-card" attributes={attributes} />
        </div>
    );
}
