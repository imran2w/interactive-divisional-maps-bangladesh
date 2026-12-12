/**
 * Settings > Divisional Maps: colour pickers, presets and live preview.
 */
( function ( $ ) {
	'use strict';

	var data = window.idmBdAdmin || { presets: {} };
	var $form = $( '#idm-form' );
	var map = document.querySelector( '#idm-preview .idm-map' );

	if ( ! $form.length || ! map ) {
		return;
	}

	function division( key ) {
		return map.querySelector( '.idm-division[data-division="' + key + '"]' );
	}

	function setColor( input, value ) {
		var $input = $( input );
		if ( $input.hasClass( 'idm-division-color' ) ) {
			var el = division( $input.data( 'division' ) );
			if ( el ) {
				if ( value ) {
					el.style.setProperty( '--idm-fill', value );
				} else {
					el.style.removeProperty( '--idm-fill' );
				}
			}
			return;
		}
		map.style.setProperty( '--idm-' + $input.data( 'var' ), value || $input.data( 'default-color' ) );
	}

	$( '.idm-color-input' ).each( function () {
		var input = this;
		$( input ).wpColorPicker( {
			change: function ( event, ui ) {
				setColor( input, ui.color.toString() );
			},
			clear: function () {
				setColor( input, '' );
			},
		} );
	} );

	// Presets fill the colour fields and clear the per-division colours.
	$( '.idm-preset' ).on( 'click', function () {
		var preset = data.presets[ $( this ).data( 'preset' ) ];
		if ( ! preset ) {
			return;
		}
		$( '.idm-colors .idm-color-input' ).each( function () {
			var key = this.name.replace( /^.*\[([a-z_]+)\]$/, '$1' );
			if ( preset[ key ] ) {
				$( this ).wpColorPicker( 'color', preset[ key ] );
				setColor( this, preset[ key ] );
			}
		} );
		$( '.idm-division-color' ).each( function () {
			$( this ).val( '' ).closest( '.wp-picker-container' ).find( '.wp-color-result' ).css( 'background-color', '' );
			setColor( this, '' );
		} );
	} );

	function toggles() {
		var labels = $form.find( 'input[name$="[labels]"]:checked' ).val() || 'bn';
		map.classList.remove( 'idm-labels-bn', 'idm-labels-en', 'idm-labels-none' );
		map.classList.add( 'idm-labels-' + labels );
		map.classList.toggle( 'idm-no-pins', ! $form.find( 'input[name$="[pins]"]' ).prop( 'checked' ) );
		map.classList.toggle( 'idm-no-shadow', ! $form.find( 'input[name$="[shadow]"]' ).prop( 'checked' ) );
		if ( $form.find( 'input[name$="[tooltip]"]' ).prop( 'checked' ) ) {
			map.setAttribute( 'data-tooltip', '1' );
		} else {
			map.removeAttribute( 'data-tooltip' );
			var tip = map.querySelector( '.idm-tooltip' );
			if ( tip ) {
				tip.hidden = true;
			}
		}
	}
	$form.on( 'change', 'input[type="radio"], input[type="checkbox"]', toggles );
	toggles();

	$form.on( 'input', '.idm-tooltip-text', function () {
		var el = division( $( this ).data( 'division' ) );
		if ( el ) {
			el.setAttribute( 'data-text', this.value );
		}
	} );

	// The preview's tooltip follows the checkbox; its links do not open.
	map.addEventListener( 'idm:division-click', function ( event ) {
		event.preventDefault();
	} );
}( jQuery ) );
