<?php
/**
 * Plugin Name:       Awesome Blocks
 * Plugin URI:        https://devnahian.com/awesome-blocks
 * Description:       Adds professional CTA, Team, Blog, Testimonial, and Price Gutenberg blocks with a custom category.
 * Version:           1.0
 * Author:            Abdullah Nahian
 * Author URI:        https://devnahian.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       awesome-blocks
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Tested up to:      6.8
 
 */

if (!defined('ABSPATH')) exit;

/**
 * Register custom block category
 */
function ab_register_block_category($categories) {
    return array_merge(
        $categories,
        [
            [
                'slug'  => 'awesome-blocks',
                'title' => __('Awesome Blocks', 'awesome-blocks'),
                'icon'  => 'smiley',
            ],
        ]
    );
}
add_filter('block_categories_all', 'ab_register_block_category', 10, 2);

/**
 * Register all blocks
 */
function ab_register_blocks() {

    $inline_script = <<<EOT
(function(wp){
    const { registerBlockType } = wp.blocks;
    const { RichText, URLInputButton, MediaUpload } = wp.blockEditor;
    const { Button, TextControl } = wp.components;

    // CTA Block
    registerBlockType('ab/cta', {
        title: 'Call to Action',
        icon: 'megaphone',
        category: 'awesome-blocks',
        attributes: {
            heading: { type: 'string' },
            description: { type: 'string' },
            buttonText: { type: 'string' },
            url: { type: 'string' }
        },
        edit: function({ attributes, setAttributes }) {
            return wp.element.createElement('div', { className: 'ab-cta' },
                wp.element.createElement(RichText, { tagName:'h2', placeholder:'CTA Heading', value:attributes.heading, onChange: value => setAttributes({heading:value}) }),
                wp.element.createElement(RichText, { tagName:'p', placeholder:'CTA Description', value:attributes.description, onChange: value => setAttributes({description:value}) }),
                wp.element.createElement(URLInputButton, { url:attributes.url, onChange: url => setAttributes({url}) }),
                wp.element.createElement('button', { className:'ab-cta-btn' }, attributes.buttonText || 'Click Here')
            );
        },
        save: function({ attributes }) {
            return wp.element.createElement('div', { className: 'ab-cta' },
                wp.element.createElement('h2', null, attributes.heading),
                wp.element.createElement('p', null, attributes.description),
                wp.element.createElement('a', { href: attributes.url, className: 'ab-cta-btn' }, attributes.buttonText || 'Click Here')
            );
        }
    });

    // Team Block
    registerBlockType('ab/team', {
        title: 'Team Block',
        icon: 'groups',
        category: 'awesome-blocks',
        attributes: { members: { type:'array', default: [] } },
        edit: function({ attributes, setAttributes }) {
            const addMember = () => setAttributes({ members:[...(attributes.members||[]), {name:'', role:'', image:''}] });
            const updateMember = (index, key, value) => { const members = [...attributes.members]; members[index][key]=value; setAttributes({members}); };

            return wp.element.createElement('div',{className:'ab-team'},
                (attributes.members||[]).map((member,index) =>
                    wp.element.createElement('div',{key:index,className:'ab-team-member'},
                        wp.element.createElement(MediaUpload,{onSelect: media=>updateMember(index,'image',media.url),allowedTypes:['image'],render: ({open})=>wp.element.createElement(Button,{onClick:open}, member.image? wp.element.createElement('img',{src:member.image}) : 'Upload Image')}),
                        wp.element.createElement(RichText,{tagName:'h4', placeholder:'Member Name', value:member.name, onChange:value=>updateMember(index,'name',value)}),
                        wp.element.createElement(TextControl,{placeholder:'Role', value:member.role, onChange:value=>updateMember(index,'role',value)})
                    )
                ),
                wp.element.createElement(Button,{isPrimary:true,onClick:addMember},'Add Member')
            );
        },
        save: function({ attributes }) {
            return wp.element.createElement('div',{className:'ab-team'},
                (attributes.members||[]).map((member,index)=>
                    wp.element.createElement('div',{key:index,className:'ab-team-member'},
                        member.image && wp.element.createElement('img',{src:member.image,alt:member.name}),
                        wp.element.createElement('h4',null,member.name),
                        wp.element.createElement('p',null,member.role)
                    )
                )
            );
        }
    });

    // Blog Block
    registerBlockType('ab/blog', {
        title:'Blog Block',
        icon:'admin-post',
        category:'awesome-blocks',
        attributes:{ postsCount:{ type:'number', default:3 } },
        edit: function({ attributes, setAttributes }){
            return wp.element.createElement('div',{className:'ab-blog'},
                wp.element.createElement(TextControl,{label:'Number of posts', value:attributes.postsCount, onChange: value=>setAttributes({postsCount:parseInt(value)})}),
                wp.element.createElement('p',null,'This block will show '+attributes.postsCount+' latest blog posts.')
            );
        },
        save: function({ attributes }) {
            return wp.element.createElement('div',{className:'ab-blog'}, 'Latest ' + attributes.postsCount + ' posts will appear here.');
        }
    });

    // Testimonial Block
    registerBlockType('ab/testimonial',{
        title:'Testimonial Block',
        icon:'format-quote',
        category:'awesome-blocks',
        attributes:{ testimonials:{type:'array',default:[]} },
        edit:function({ attributes, setAttributes }){
            const addTestimonial = () => setAttributes({ testimonials:[...attributes.testimonials,{name:'',content:''}] });
            const updateTestimonial = (i,key,value) => { const arr=[...attributes.testimonials]; arr[i][key]=value; setAttributes({testimonials:arr}); };
            return wp.element.createElement('div',{className:'ab-testimonial'},
                (attributes.testimonials||[]).map((t,i)=>wp.element.createElement('div',{key:i,className:'ab-testimonial-item'},
                    wp.element.createElement(TextControl,{placeholder:'Name', value:t.name, onChange:value=>updateTestimonial(i,'name',value)}),
                    wp.element.createElement(TextControl,{placeholder:'Content', value:t.content, onChange:value=>updateTestimonial(i,'content',value)})
                )),
                wp.element.createElement(Button,{isPrimary:true,onClick:addTestimonial},'Add Testimonial')
            );
        },
        save:function({ attributes }){
            return wp.element.createElement('div',{className:'ab-testimonial'},
                (attributes.testimonials||[]).map((t,i)=>wp.element.createElement('div',{key:i,className:'ab-testimonial-item'},
                    wp.element.createElement('strong',null,t.name),
                    wp.element.createElement('p',null,t.content)
                ))
            );
        }
    });

    // Price Block
    registerBlockType('ab/price',{
        title:'Price Block',
        icon:'money-alt',
        category:'awesome-blocks',
        attributes:{ plans:{type:'array',default:[]} },
        edit:function({ attributes, setAttributes }){
            const addPlan = () => setAttributes({ plans:[...attributes.plans,{name:'',price:'',features:''}] });
            const updatePlan = (i,key,value) => { const arr=[...attributes.plans]; arr[i][key]=value; setAttributes({plans:arr}); };
            return wp.element.createElement('div',{className:'ab-price'},
                (attributes.plans||[]).map((p,i)=>wp.element.createElement('div',{key:i,className:'ab-price-item'},
                    wp.element.createElement(TextControl,{placeholder:'Plan Name', value:p.name,onChange:value=>updatePlan(i,'name',value)}),
                    wp.element.createElement(TextControl,{placeholder:'Price', value:p.price,onChange:value=>updatePlan(i,'price',value)}),
                    wp.element.createElement(TextControl,{placeholder:'Features (comma separated)', value:p.features,onChange:value=>updatePlan(i,'features',value)})
                )),
                wp.element.createElement(Button,{isPrimary:true,onClick:addPlan},'Add Plan')
            );
        },
        save:function({ attributes }){
            return wp.element.createElement('div',{className:'ab-price'},
                (attributes.plans||[]).map((p,i)=>wp.element.createElement('div',{key:i,className:'ab-price-item'},
                    wp.element.createElement('h4',null,p.name),
                    wp.element.createElement('p',null,p.price),
                    wp.element.createElement('p',null,p.features)
                ))
            );
        }
    });

})(window.wp);
EOT;

    // Register inline script
    wp_register_script('ab-inline-blocks','',['wp-blocks','wp-element','wp-block-editor','wp-components'],filemtime(__FILE__));
    wp_add_inline_script('ab-inline-blocks',$inline_script);

    // Register blocks for editor
    $blocks = ['ab/cta','ab/team','ab/blog','ab/testimonial','ab/price'];
    foreach($blocks as $block){
        register_block_type($block,['editor_script'=>'ab-inline-blocks','style'=>'ab-inline-style']);
    }

    // Inline CSS
    $inline_style = "
        .ab-cta { text-align:center; padding:30px; background:#f7f7f7; border-radius:8px; }
        .ab-cta h2 { font-size:28px; margin-bottom:10px; }
        .ab-cta p { font-size:16px; margin-bottom:20px; }
        .ab-cta-btn { padding:10px 20px; background:#0073aa; color:#fff; border:none; border-radius:5px; text-decoration:none; }
        .ab-cta-btn:hover { background:#005177; }
        .ab-team { display:flex; gap:20px; flex-wrap:wrap; }
        .ab-team-member { text-align:center; width:150px; }
        .ab-team-member img { width:100%; border-radius:50%; margin-bottom:10px; }
        .ab-team-member h4 { margin:0; font-size:16px; }
        .ab-team-member p { font-size:14px; color:#666; }
        .ab-testimonial { background:#f9f9f9; padding:20px; border-radius:8px; }
        .ab-testimonial-item { margin-bottom:15px; }
        .ab-price { display:flex; gap:20px; flex-wrap:wrap; }
        .ab-price-item { border:1px solid #ccc; padding:15px; border-radius:8px; width:200px; text-align:center; }
    ";
    wp_register_style('ab-inline-style',false);
    wp_add_inline_style('ab-inline-style',$inline_style);
}
add_action('init','ab_register_blocks');
