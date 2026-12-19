const { registerBlockType } = wp.blocks;
const { RichText, URLInputButton } = wp.blockEditor;

registerBlockType('ab/cta', {
    attributes: {
        heading: { type: 'string' },
        description: { type: 'string' },
        buttonText: { type: 'string' },
        url: { type: 'string' }
    },
    edit: ({ attributes, setAttributes }) => (
        <div className="ab-cta">
            <RichText
                tagName="h2"
                placeholder="CTA Heading"
                value={attributes.heading}
                onChange={value => setAttributes({ heading: value })}
            />
            <RichText
                tagName="p"
                placeholder="CTA Description"
                value={attributes.description}
                onChange={value => setAttributes({ description: value })}
            />
            <URLInputButton
                url={attributes.url}
                onChange={url => setAttributes({ url })}
            />
            <button className="ab-cta-btn">{attributes.buttonText || 'Click Here'}</button>
        </div>
    ),
    save: ({ attributes }) => (
        <div className="ab-cta">
            <h2>{attributes.heading}</h2>
            <p>{attributes.description}</p>
            <a href={attributes.url} className="ab-cta-btn">
                {attributes.buttonText || 'Click Here'}
            </a>
        </div>
    )
});
