import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl, TextareaControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit({ attributes, setAttributes }) {
    const { heading, subheading, modulesJson } = attributes;

    return (
        <div {...useBlockProps()}>
            <InspectorControls>
                <PanelBody title={__('Pengaturan Daftar Modul', 'digitalproduk-core')}>
                    <TextControl
                        label={__('Judul Bagian', 'digitalproduk-core')}
                        value={heading}
                        onChange={(val) => setAttributes({ heading: val })}
                    />
                    <TextControl
                        label={__('Subjudul', 'digitalproduk-core')}
                        value={subheading}
                        onChange={(val) => setAttributes({ subheading: val })}
                    />
                    <TextareaControl
                        label={__('Data Modul JSON (Opsional)', 'digitalproduk-core')}
                        value={modulesJson}
                        onChange={(val) => setAttributes({ modulesJson: val })}
                        help={__('Kosongkan untuk memakai daftar modul standar HRD Starterpack.', 'digitalproduk-core')}
                        rows={6}
                    />
                </PanelBody>
            </InspectorControls>

            <ServerSideRender block="digitalproduk/module-tabs" attributes={attributes} />
        </div>
    );
}
