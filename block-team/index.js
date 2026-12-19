const { registerBlockType } = wp.blocks;
const { RichText, MediaUpload } = wp.blockEditor;
const { Button, TextControl } = wp.components;

registerBlockType('ab/team', {
    attributes: {
        members: { type: 'array', default: [] }
    },
    edit: ({ attributes, setAttributes }) => {
        const addMember = () => setAttributes({ members: [...attributes.members, { name:'', role:'', image:'' }] });
        const updateMember = (index, key, value) => {
            const members = [...attributes.members];
            members[index][key] = value;
            setAttributes({ members });
        };

        return (
            <div className="ab-team">
                {(attributes.members || []).map((member, index) => (
                    <div key={index} className="ab-team-member">
                        <MediaUpload
                            onSelect={media => updateMember(index, 'image', media.url)}
                            allowedTypes={['image']}
                            render={({ open }) => (
                                <Button onClick={open}>
                                    {member.image ? <img src={member.image} /> : 'Upload Image'}
                                </Button>
                            )}
                        />
                        <RichText
                            tagName="h4"
                            placeholder="Member Name"
                            value={member.name}
                            onChange={value => updateMember(index, 'name', value)}
                        />
                        <TextControl
                            placeholder="Role"
                            value={member.role}
                            onChange={value => updateMember(index, 'role', value)}
                        />
                    </div>
                ))}
                <Button isPrimary onClick={addMember}>Add Member</Button>
            </div>
        );
    },
    save: ({ attributes }) => (
        <div className="ab-team">
            {(attributes.members || []).map((member, index) => (
                <div key={index} className="ab-team-member">
                    {member.image && <img src={member.image} alt={member.name} />}
                    <h4>{member.name}</h4>
                    <p>{member.role}</p>
                </div>
            ))}
        </div>
    )
});
