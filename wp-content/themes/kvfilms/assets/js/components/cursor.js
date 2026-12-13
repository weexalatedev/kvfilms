/**
 * KV Films: custom cursor (pages with the cursor setting on).
 *
 * Follows the pointer with easing (0.15). Elements with data-cursor-type, data-cursor-custom
 * or data-cursor-trigger show it and set its type (e.g. "read", "drag", "active").
 * Event delegation means elements added later (sliders, filters) work too.
 * Off for coarse pointers and reduced motion.
 */
( function () {
	'use strict';

	var fine = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( ! fine || reduce ) {
		return;
	}

	var SELECTOR = '[data-cursor-custom], [data-cursor-trigger], [data-cursor-type]';

	function init() {
		var cursor = document.querySelector( '.custom-cursor_wrap' );
		if ( ! cursor ) {
			return;
		}
		var wrap = cursor.closest( '[data-cursor-status]' );
		var mouseX = 0;
		var mouseY = 0;
		var x = 0;
		var y = 0;
		var speed = 0.15;

		document.addEventListener( 'mousemove', function ( event ) {
			mouseX = event.clientX;
			mouseY = event.clientY;
		} );

		( function loop() {
			x += ( mouseX - x ) * speed;
			y += ( mouseY - y ) * speed;
			cursor.style.transform = 'translate3d(' + x + 'px, ' + y + 'px, 0)';
			window.requestAnimationFrame( loop );
		} )();

		function trigger( node ) {
			var el = node && node.closest ? node.closest( SELECTOR ) : null;
			return el && el !== cursor && ! cursor.contains( el ) ? el : null;
		}

		document.addEventListener( 'mouseover', function ( event ) {
			var el = trigger( event.target );
			if ( ! el ) {
				return;
			}
			if ( wrap ) {
				wrap.setAttribute( 'data-cursor-status', 'true' );
			}
			var type = el.getAttribute( 'data-cursor-type' ) || el.getAttribute( 'data-cursor-custom' );
			if ( type && type.trim() ) {
				cursor.setAttribute( 'data-cursor-type', type.trim() );
			}
		} );

		document.addEventListener( 'mouseout', function ( event ) {
			var from = trigger( event.target );
			if ( ! from || from === trigger( event.relatedTarget ) ) {
				return;
			}
			if ( wrap ) {
				wrap.setAttribute( 'data-cursor-status', 'false' );
			}
			cursor.setAttribute( 'data-cursor-type', '' );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
