(function (wp) {
    'use strict';
    const h = wp.element.createElement;
    const { useBlockProps, InspectorControls } = wp.blockEditor;
    const { PanelBody, TextControl, TextareaControl, SelectControl } = wp.components;
    wp.blocks.registerBlockType('mkhezar/service-card', {
        edit({ attributes: a, setAttributes }) {
            const update = key => value => setAttributes({ [key]: value });
            const variant = a.variant === 'dark' ? 'dark' : 'light';
            const props = useBlockProps({ className: 'mk-card mk-card--' + variant });
            return h(wp.element.Fragment, null,
                h(InspectorControls, null,
                    h(PanelBody, { title: 'Card settings' },
                        h(TextControl, { label: 'Heading', value: a.heading, onChange: update('heading') }),
                        h(TextareaControl, { label: 'Description', value: a.description, onChange: update('description') }),
                        h(TextControl, { label: 'Link text', value: a.label, onChange: update('label') }),
                        h(TextControl, { label: 'Link URL', value: a.url, onChange: update('url'), type: 'url' }),
                        h(SelectControl, { label: 'Appearance', value: variant, options: [{ label: 'Light', value: 'light' }, { label: 'Dark', value: 'dark' }], onChange: update('variant') })
                    )
                ),
                h('div', props,
                    h('h3', null, a.heading),
                    h('p', null, a.description),
                    a.url && a.label ? h('span', { className: 'mk-card__link' }, a.label + ' →') : null
                )
            );
        },
        save() { return null; }
    });
})(window.wp);
