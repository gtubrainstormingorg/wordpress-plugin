( function ( blocks, element, blockEditor, components, serverSideRender ) {
	var el = element.createElement;
	var InspectorControls = blockEditor.InspectorControls;
	var useBlockProps = blockEditor.useBlockProps;
	var TextControl = components.TextControl;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var PanelBody = components.PanelBody;
	var Placeholder = components.Placeholder;
	var Button = components.Button;

	var ICON = el(
		'svg',
		{ width: 24, height: 24, viewBox: '0 0 711 711', xmlns: 'http://www.w3.org/2000/svg' },
		el( 'path', {
			d: 'M355.396,54.885c165.857,0 300.511,134.654 300.511,300.511c-0,165.857 -134.654,300.511 -300.511,300.511c-165.857,-0 -300.511,-134.654 -300.511,-300.511c0,-165.857 134.654,-300.511 300.511,-300.511Zm-0,46.232c-140.34,0 -254.279,113.939 -254.279,254.279c0,140.34 113.939,254.279 254.279,254.279c140.34,-0 254.279,-113.939 254.279,-254.279c-0,-140.34 -113.939,-254.279 -254.279,-254.279Z',
			fill: '#2970ff',
		} ),
		el( 'circle', { cx: '355.396', cy: '355.396', r: '208.046', fill: '#84adff' } )
	);

	var URL_PATTERN = /^https?:\/\/[^/]+\/(c\/)?share\/[a-zA-Z0-9_-]+$/;

	blocks.registerBlockType( 'howdygo/demo', {
		icon: ICON,

		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = useBlockProps();

			var sidebar = el(
				InspectorControls,
				{},
				el(
					PanelBody,
					{ title: 'Demo Settings' },
					el( TextControl, {
						label: 'Share URL',
						value: attributes.url,
						onChange: function ( val ) {
							setAttributes( { url: val } );
						},
						placeholder: 'https://app.howdygo.com/share/...',
					} ),
					el( ToggleControl, {
						label: 'Show launch screen',
						checked: attributes.launchScreen,
						onChange: function ( val ) {
							setAttributes( { launchScreen: val } );
						},
					} ),
					attributes.launchScreen &&
						el( TextControl, {
							label: 'Launch button text',
							value: attributes.launchButtonText,
							onChange: function ( val ) {
								setAttributes( { launchButtonText: val } );
							},
						} ),
					attributes.launchScreen &&
						el( SelectControl, {
							label: 'Mobile strategy',
							value: attributes.mobileStrategy,
							options: [
								{ label: 'Open in new tab', value: 'newTab' },
								{ label: 'Embed inline', value: 'inline' },
							],
							onChange: function ( val ) {
								setAttributes( { mobileStrategy: val } );
							},
						} )
				)
			);

			if ( ! attributes.url ) {
				return el(
					'div',
					blockProps,
					sidebar,
					el(
						Placeholder,
						{
							icon: ICON,
							label: 'HowdyGo Demo',
							instructions:
								'Paste your HowdyGo share URL to embed an interactive demo.',
						},
						el( 'form', {
							onSubmit: function ( e ) {
								e.preventDefault();
								var input = e.target.querySelector( 'input' );
								if ( input && URL_PATTERN.test( input.value.trim() ) ) {
									setAttributes( { url: input.value.trim() } );
								}
							},
							style: { display: 'flex', gap: '8px', width: '100%' },
						},
							el( 'input', {
								type: 'url',
								placeholder: 'https://app.howdygo.com/share/...',
								style: { flex: 1 },
								className: 'components-text-control__input',
							} ),
							el( Button, { variant: 'primary', type: 'submit' }, 'Embed' )
						)
					)
				);
			}

			if ( ! URL_PATTERN.test( attributes.url ) ) {
				return el(
					'div',
					blockProps,
					sidebar,
					el(
						Placeholder,
						{
							icon: ICON,
							label: 'HowdyGo Demo',
							instructions: 'The URL entered is not a valid HowdyGo share URL.',
						},
						el( Button, {
							variant: 'secondary',
							onClick: function () {
								setAttributes( { url: '' } );
							},
						}, 'Reset' )
					)
				);
			}

			return el(
				'div',
				blockProps,
				sidebar,
				el( serverSideRender, {
					block: 'howdygo/demo',
					attributes: attributes,
					EmptyResponsePlaceholder: function () {
						return el( Placeholder, {
							icon: ICON,
							label: 'HowdyGo Demo',
							instructions: 'Unable to load demo preview.',
						} );
					},
				} )
			);
		},

		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.serverSideRender
);
