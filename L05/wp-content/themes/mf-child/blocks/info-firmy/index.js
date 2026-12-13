( function ( blocks, element, blockEditor, components, ServerSideRender ) {
    var el = element.createElement;
    blocks.registerBlockType( 'mf-child/info-firmy', {
        edit: function ( props ) {
            var blockProps = blockEditor.useBlockProps();
            return el( 'div', blockProps,
                el( blockEditor.InspectorControls, {},
                    el( components.PanelBody, { title: 'Ustawienia bloku', initialOpen: true },
                        el( components.ToggleControl, {
                            label: 'Pokaż przykładowy numer telefonu',
                            checked: !! props.attributes.pokazTelefon,
                            onChange: function ( val ) { props.setAttributes( { pokazTelefon: val } ); }
                        } )
                    )
                ),
                el( ServerSideRender, { block: 'mf-child/info-firmy', attributes: props.attributes } )
            );
        },
        save: function () { return null; }
    } );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor,
     window.wp.components, window.wp.serverSideRender );
