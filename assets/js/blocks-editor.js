/* ثبت بلوک‌های پویا در ویرایشگر؛ پیش‌نمایش همان خروجی PHP است و نیازی به build ندارد. */
( ( { blocks, element, blockEditor, serverSideRender, components } ) => {
	const el = element.createElement;
	const ServerSideRender = serverSideRender.default || serverSideRender.ServerSideRender || serverSideRender;

	[ 'istt/stats', 'istt/slider' ].forEach( ( name ) => {
		blocks.registerBlockType( name, {
			edit: ( { attributes } ) =>
				el(
					'div',
					blockEditor.useBlockProps( { className: 'istt-block-preview' } ),
					el(
						blockEditor.InspectorControls,
						null,
						el(
							components.PanelBody,
							{ title: 'منبع داده' },
							el( components.ExternalLink, { href: window.isttBlocks.settingsUrl }, 'ویرایش در تنظیمات سایت' )
						)
					),
					el( components.Disabled, null, el( ServerSideRender, { block: name, attributes } ) )
				),
			save: () => null,
		} );
	} );
} )( window.wp );
