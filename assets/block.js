/* Related Categories block: settings panel and a server-made preview. Editor only. */
( function ( wp ) {
	'use strict';
	var el = wp.element.createElement, __ = wp.i18n.__, c = wp.components, be = wp.blockEditor;
	var SSR = wp.serverSideRender && ( wp.serverSideRender.ServerSideRender || wp.serverSideRender.default || wp.serverSideRender );

	wp.blocks.registerBlockType( 'alg-wc/related-categories', {
		edit: function ( props ) {
			var a = props.attributes, set = props.setAttributes;
			var number = function ( key, label ) {
				return el( c.TextControl, {
					label: label, type: 'number', min: 0, value: a[ key ] || '', __nextHasNoMarginBottom: true, __next40pxDefaultSize: true,
					onChange: function ( v ) { var o = {}; o[ key ] = parseInt( v, 10 ) || 0; set( o ); }
				} );
			};
			return el( 'div', be.useBlockProps(),
				el( be.InspectorControls, {},
					el( c.PanelBody, { title: __( 'Related Categories', 'related-categories-for-woocommerce' ) },
						el( 'p', {}, __( 'Leave a field empty to use WPFactory > Related Categories.', 'related-categories-for-woocommerce' ) ),
						el( c.TextControl, { label: __( 'Heading', 'related-categories-for-woocommerce' ), value: a.title, __nextHasNoMarginBottom: true, __next40pxDefaultSize: true, onChange: function ( v ) { set( { title: v } ); } } ),
						el( c.SelectControl, {
							label: __( 'Look', 'related-categories-for-woocommerce' ), value: a.layout, __nextHasNoMarginBottom: true, __next40pxDefaultSize: true,
							options: [
								{ value: '', label: __( 'As in the settings', 'related-categories-for-woocommerce' ) },
								{ value: 'grid', label: __( 'Image grid', 'related-categories-for-woocommerce' ) },
								{ value: 'list', label: __( 'List', 'related-categories-for-woocommerce' ) },
								{ value: 'pills', label: __( 'Pills', 'related-categories-for-woocommerce' ) }
							],
							onChange: function ( v ) { set( { layout: v } ); }
						} ),
						number( 'limit', __( 'How many categories', 'related-categories-for-woocommerce' ) ),
						number( 'columns', __( 'Columns (image grid)', 'related-categories-for-woocommerce' ) )
					)
				),
				el( c.Disabled, {}, el( SSR, {
					block: 'alg-wc/related-categories', attributes: a,
					EmptyResponsePlaceholder: function () {
						return el( c.Placeholder, { icon: 'category', label: __( 'Related Categories', 'related-categories-for-woocommerce' ) },
							__( 'Shows related categories on product and category pages. Your shop has no categories with products yet.', 'related-categories-for-woocommerce' ) );
					}
				} ) )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
