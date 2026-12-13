/**
 * KV Films: navigation.
 *
 * - Mobile menu toggle on [data-navigation-status], item stagger, Escape to close,
 *   aria-expanded and label swap, focus moved in and returned, scroll locked while open.
 * - Header hides on scroll down and returns on scroll up (GSAP ScrollTrigger).
 */
( function () {
	'use strict';

	function init() {
		var nav = document.querySelector( '[data-navigation-status]' );
		if ( ! nav ) {
			return;
		}
		var toggles = Array.prototype.slice.call( document.querySelectorAll( '[data-navigation-toggle="toggle"]' ) );
		var closers = Array.prototype.slice.call( document.querySelectorAll( '[data-navigation-toggle="close"]' ) );
		var panel = nav.querySelector( '.nav_mobile_wrap' );
		var lastToggle = null;

		Array.prototype.forEach.call( nav.querySelectorAll( '[data-navigation-item]' ), function ( item, index ) {
			item.style.transitionDelay = index * 0.05 + 's';
		} );

		if ( panel ) {
			panel.inert = true;
		}

		function isOpen() {
			return nav.getAttribute( 'data-navigation-status' ) === 'active';
		}

		function setOpen( open ) {
			nav.setAttribute( 'data-navigation-status', open ? 'active' : 'not-active' );
			toggles.forEach( function ( btn ) {
				btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				var label = btn.getAttribute( open ? 'data-label-close' : 'data-label-open' );
				if ( label ) {
					btn.setAttribute( 'aria-label', label );
				}
			} );
			if ( panel ) {
				panel.inert = ! open;
			}

			var lenis = window.kvf && window.kvf.lenis;
			if ( lenis ) {
				if ( open ) {
					lenis.stop();
				} else {
					lenis.start();
				}
			}

			if ( open && panel ) {
				var first = panel.querySelector( 'a[href], button' );
				if ( first ) {
					window.setTimeout( function () {
						first.focus();
					}, 50 );
				}
			} else if ( ! open && lastToggle ) {
				lastToggle.focus();
			}
		}

		toggles.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				lastToggle = btn;
				setOpen( ! isOpen() );
			} );
		} );

		closers.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				setOpen( false );
			} );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && isOpen() ) {
				setOpen( false );
			}
		} );

		// Close the menu when the viewport grows past the tablet breakpoint.
		window.matchMedia( '(min-width: 992px)' ).addEventListener( 'change', function ( mq ) {
			if ( mq.matches && isOpen() ) {
				setOpen( false );
			}
		} );

		initScrollHide( isOpen );
	}

	function initScrollHide( isOpen ) {
		var gsap = window.gsap;
		var container = document.querySelector( '.nav_container' );
		if ( ! gsap || ! window.ScrollTrigger || ! container || ( window.kvf && window.kvf.reduceMotion ) ) {
			return;
		}
		var hide = gsap.timeline( { paused: true } ).to( container, {
			yPercent: -100,
			opacity: 0,
			duration: 0.3,
			ease: 'power2.in',
		} );

		window.ScrollTrigger.create( {
			start: 'top top',
			end: 'max',
			onUpdate: function ( self ) {
				if ( self.direction === 1 && ! isOpen() ) {
					hide.play();
				} else {
					hide.reverse();
				}
			},
		} );

		// Keyboard users: bring the bar back when focus enters it.
		container.addEventListener( 'focusin', function () {
			hide.reverse();
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
