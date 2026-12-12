/**
 * Interactive Divisional Maps Bangladesh: tooltip and events.
 *
 * The map works without this file: divisions are ordinary links.
 *
 * Events (dispatched on the map element, they bubble):
 * - "idm:division-hover" detail { division, name, url } when a division is
 *   pointed at or focused.
 * - "idm:division-click" detail { division, name, url, originalEvent }; it is
 *   cancelable: call event.preventDefault() to stop the link from opening.
 */
( function () {
	'use strict';

	function detail( division ) {
		return {
			division: division.getAttribute( 'data-division' ),
			name: division.getAttribute( 'data-name' ) || '',
			url: division.getAttribute( 'href' ) || '',
		};
	}

	function setup( map ) {
		if ( map.getAttribute( 'data-idm-ready' ) ) {
			return;
		}
		map.setAttribute( 'data-idm-ready', '1' );

		var tip = null;
		var current = null;

		function show( division, x, y ) {
			if ( ! map.getAttribute( 'data-tooltip' ) ) {
				if ( tip ) {
					tip.hidden = true;
				}
				return;
			}
			if ( ! tip ) {
				tip = document.createElement( 'div' );
				tip.className = 'idm-tooltip';
				tip.setAttribute( 'aria-hidden', 'true' );
				map.appendChild( tip );
			}
			if ( division !== current || ! tip.firstChild ) {
				tip.textContent = '';
				var name = document.createElement( 'strong' );
				name.textContent = division.getAttribute( 'data-name' ) || '';
				tip.appendChild( name );
				var text = division.getAttribute( 'data-text' );
				if ( text ) {
					var span = document.createElement( 'span' );
					span.textContent = text;
					tip.appendChild( span );
				}
			}
			var box = map.getBoundingClientRect();
			var left = Math.max( 60, Math.min( box.width - 60, x - box.left ) );
			tip.style.left = left + 'px';
			tip.style.top = Math.max( 0, y - box.top ) + 'px';
			tip.hidden = false;
		}

		function hide() {
			current = null;
			if ( tip ) {
				tip.hidden = true;
			}
		}

		function enter( division ) {
			if ( division !== current ) {
				map.dispatchEvent( new CustomEvent( 'idm:division-hover', { bubbles: true, detail: detail( division ) } ) );
			}
		}

		map.addEventListener( 'pointermove', function ( event ) {
			var division = event.target.closest && event.target.closest( '.idm-division' );
			if ( ! division || ! map.contains( division ) ) {
				hide();
				return;
			}
			enter( division );
			show( division, event.clientX, event.clientY );
			current = division;
		} );
		map.addEventListener( 'pointerleave', hide );

		map.addEventListener( 'focusin', function ( event ) {
			var division = event.target.closest && event.target.closest( '.idm-division' );
			if ( ! division ) {
				return;
			}
			var box = division.getBoundingClientRect();
			enter( division );
			show( division, box.left + box.width / 2, box.top + box.height / 2 );
			current = division;
		} );
		map.addEventListener( 'focusout', hide );

		map.addEventListener( 'click', function ( event ) {
			var division = event.target.closest && event.target.closest( '.idm-division' );
			if ( ! division ) {
				return;
			}
			var info = detail( division );
			info.originalEvent = event;
			var custom = new CustomEvent( 'idm:division-click', { bubbles: true, cancelable: true, detail: info } );
			if ( ! map.dispatchEvent( custom ) ) {
				event.preventDefault();
			}
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( 'Escape' === event.key ) {
				hide();
			}
		} );
	}

	function init() {
		document.querySelectorAll( '.idm-map' ).forEach( setup );
	}

	window.idmBdMap = { init: init };

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
