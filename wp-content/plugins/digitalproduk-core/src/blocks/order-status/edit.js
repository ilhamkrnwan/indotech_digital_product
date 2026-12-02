import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit({ attributes, setAttributes }) {
    const { whatsAppNumber } = attributes;

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Pengaturan Halaman Sukses', 'digitalproduk-core')}>
                    <TextControl
                        label={__('Nomor WhatsApp Bantuan (62...)', 'digitalproduk-core')}
                        value={whatsAppNumber}
                        onChange={(val) => setAttributes({ whatsAppNumber: val })}
                    />
                </PanelBody>
            </InspectorControls>
            <ServerSideRender block="digitalproduk/order-status" attributes={attributes} />
        </div>
    );
}
