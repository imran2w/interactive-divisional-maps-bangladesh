/**
 * "Bangladesh Map" block (no build step). PHP draws the map; the editor
 * shows the same output. Empty values follow Settings > Divisional Maps.
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;
	var ServerSideRender = wp.serverSideRender;
	var data = window.idmBdBlock || { divisions: {}, presets: {}, settingsUrl: '' };
	var keys = Object.keys( data.divisions );

	var asSettings = { value: '', label: __( 'As in settings', 'interactive-divisional-maps-bangladesh' ) };

	function choices( map ) {
		return [ asSettings ].concat(
			Object.keys( map ).map( function ( key ) {
				return { value: key, label: map[ key ] };
			} )
		);
	}

	function select( label, value, options, onChange, help ) {
		return el( c.SelectControl, {
			label: label,
			value: value,
			options: options,
			onChange: onChange,
			help: help,
			__nextHasNoMarginBottom: true,
			__next40pxDefaultSize: true,
		} );
	}

	var showHide = choices( {
		yes: __( 'Show', 'interactive-divisional-maps-bangladesh' ),
		no: __( 'Hide', 'interactive-divisional-maps-bangladesh' ),
	} );
	var yesNo = choices( {
		yes: __( 'Yes', 'interactive-divisional-maps-bangladesh' ),
		no: __( 'No', 'interactive-divisional-maps-bangladesh' ),
	} );

	function stack( children ) {
		return el( 'div', { style: { display: 'grid', gap: '16px' } }, children );
	}

	wp.blocks.registerBlockType( 'interactive-divisional-maps-bd/map', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;

			function setIn( name, key, value ) {
				var next = Object.assign( {}, a[ name ] );
				if ( value ) {
					next[ key ] = value;
				} else {
					delete next[ key ];
				}
				var change = {};
				change[ name ] = next;
				set( change );
			}

			var colorLabels = {
				landColor: __( 'Land', 'interactive-divisional-maps-bangladesh' ),
				hoverColor: __( 'Pointed at', 'interactive-divisional-maps-bangladesh' ),
				activeColor: __( 'Highlighted', 'interactive-divisional-maps-bangladesh' ),
				riverColor: __( 'Rivers', 'interactive-divisional-maps-bangladesh' ),
				borderColor: __( 'Borders', 'interactive-divisional-maps-bangladesh' ),
				labelColor: __( 'Names', 'interactive-divisional-maps-bangladesh' ),
				pinColor: __( 'Pins', 'interactive-divisional-maps-bangladesh' ),
			};

			var inspector = el(
				be.InspectorControls,
				null,
				el(
					c.PanelBody,
					{ title: __( 'Links', 'interactive-divisional-maps-bangladesh' ) },
					stack(
						keys.map( function ( key ) {
							return el(
								'div',
								{ key: key },
								el( 'div', { style: { marginBottom: '4px', fontWeight: 500 } }, data.divisions[ key ] ),
								el( be.URLInput, {
									value: ( a.links && a.links[ key ] ) || '',
									onChange: function ( url ) {
										setIn( 'links', key, url );
									},
									label: null,
									placeholder: __( 'As in settings', 'interactive-divisional-maps-bangladesh' ),
									className: 'idm-url-input',
									__nextHasNoMarginBottom: true,
								} )
							);
						} ).concat( [
							select( __( 'Open links in a new tab', 'interactive-divisional-maps-bangladesh' ), a.newTab, yesNo, function ( v ) {
								set( { newTab: v } );
							}, null ),
						] )
					)
				),
				el(
					c.PanelBody,
					{ title: __( 'Highlight', 'interactive-divisional-maps-bangladesh' ), initialOpen: false },
					stack( [
						select(
							__( 'Always highlight', 'interactive-divisional-maps-bangladesh' ),
							a.active,
							[ { value: '', label: __( 'None', 'interactive-divisional-maps-bangladesh' ) } ].concat(
								keys.map( function ( key ) {
									return { value: key, label: data.divisions[ key ] };
								} )
							),
							function ( v ) {
								set( { active: v } );
							},
							null
						),
						select(
							__( 'Highlight the current page', 'interactive-divisional-maps-bangladesh' ),
							a.autoActive,
							yesNo,
							function ( v ) {
								set( { autoActive: v } );
							},
							__( 'Marks the division whose link is the page being viewed.', 'interactive-divisional-maps-bangladesh' )
						),
					] )
				),
				el(
					c.PanelBody,
					{ title: __( 'Display', 'interactive-divisional-maps-bangladesh' ), initialOpen: false },
					stack( [
						select( __( 'Division names', 'interactive-divisional-maps-bangladesh' ), a.labels, choices( {
							bn: __( 'Bangla', 'interactive-divisional-maps-bangladesh' ),
							en: __( 'English', 'interactive-divisional-maps-bangladesh' ),
							none: __( 'None', 'interactive-divisional-maps-bangladesh' ),
						} ), function ( v ) {
							set( { labels: v } );
						}, null ),
						select( __( 'Pins', 'interactive-divisional-maps-bangladesh' ), a.pins, showHide, function ( v ) {
							set( { pins: v } );
						}, null ),
						select( __( 'Shadows', 'interactive-divisional-maps-bangladesh' ), a.shadow, showHide, function ( v ) {
							set( { shadow: v } );
						}, null ),
						select( __( 'Tooltip', 'interactive-divisional-maps-bangladesh' ), a.tooltip, showHide, function ( v ) {
							set( { tooltip: v } );
						}, null ),
						el( c.RangeControl, {
							label: __( 'Largest width (px)', 'interactive-divisional-maps-bangladesh' ),
							help: __( '0 follows the settings.', 'interactive-divisional-maps-bangladesh' ),
							value: a.maxWidth || 0,
							min: 0,
							max: 1200,
							step: 10,
							onChange: function ( v ) {
								set( { maxWidth: v || 0 } );
							},
							__nextHasNoMarginBottom: true,
							__next40pxDefaultSize: true,
						} ),
					] )
				)
			);

			var colors = el(
				be.InspectorControls,
				{ group: 'styles' },
				el(
					c.PanelBody,
					{ title: __( 'Colour preset', 'interactive-divisional-maps-bangladesh' ) },
					select( __( 'Start from', 'interactive-divisional-maps-bangladesh' ), a.preset, choices( data.presets ), function ( v ) {
						set( { preset: v } );
					}, __( 'Colours you pick below win over the preset.', 'interactive-divisional-maps-bangladesh' ) )
				),
				el( be.PanelColorSettings, {
					title: __( 'Map colours', 'interactive-divisional-maps-bangladesh' ),
					initialOpen: false,
					colorSettings: Object.keys( colorLabels ).map( function ( name ) {
						return {
							label: colorLabels[ name ],
							value: a[ name ] || undefined,
							onChange: function ( value ) {
								var change = {};
								change[ name ] = value || '';
								set( change );
							},
						};
					} ),
				} ),
				el( be.PanelColorSettings, {
					title: __( 'Division colours', 'interactive-divisional-maps-bangladesh' ),
					initialOpen: false,
					colorSettings: keys.map( function ( key ) {
						return {
							label: data.divisions[ key ],
							value: ( a.divisionColors && a.divisionColors[ key ] ) || undefined,
							onChange: function ( value ) {
								setIn( 'divisionColors', key, value || '' );
							},
						};
					} ),
				} )
			);

			return el(
				'div',
				be.useBlockProps( {
					// Links in the preview must not leave the editor.
					onClickCapture: function ( event ) {
						if ( event.target.closest && event.target.closest( 'a' ) ) {
							event.preventDefault();
						}
					},
				} ),
				inspector,
				colors,
				el( ServerSideRender, {
					block: 'interactive-divisional-maps-bd/map',
					attributes: a,
					skipBlockSupportAttributes: true,
				} ),
				data.settingsUrl && props.isSelected ? el(
					'p',
					{ style: { fontSize: '12px', opacity: 0.7, margin: '8px 0 0' } },
					el( 'a', { href: data.settingsUrl, target: '_blank', rel: 'noopener noreferrer' },
						__( 'Default links and colours: Settings > Divisional Maps', 'interactive-divisional-maps-bangladesh' ) + ' ↗'
					)
				) : null
			);
		},
		save: function () {
			return null;
		},
	} );
}( window.wp ) );
