/**
 * KV Films: global behaviour ported from the Webflow clone, without jQuery.
 *
 * - Lenis smooth scroll, synced with GSAP ScrollTrigger; data-lenis-start/stop/toggle hooks.
 * - Button label character stagger ([data-button-animate-chars]).
 * - Text reveal on scroll ([data-text-reveal="true"]).
 * - Page load timeline (front-page loader or transition panel), then [page-load-*] reveals.
 * - Page transition on internal link clicks.
 *
 * Widgets extend the page-load timeline by listening for the "kvf:pageload" event
 * (event.detail.timeline). Everything is skipped when the visitor prefers reduced motion.
 *
 * Globals: gsap, ScrollTrigger, SplitText, Lenis (theme vendor files), kvfSettings (localized).
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var settings = window.kvfSettings || {};
	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var hasGsap = typeof window.gsap !== 'undefined';
	var kvf = ( window.kvf = window.kvf || {} );

	kvf.reduceMotion = reduceMotion;

	/**
	 * Remove the loading class so the page shows.
	 */
	function reveal() {
		root.classList.remove( 'kvf-loading' );
	}

	/**
	 * Elements matching a selector, as an array.
	 *
	 * @param {string}           selector CSS selector.
	 * @param {Element|Document} scope    Search root.
	 * @return {Element[]} Matches.
	 */
	function all( selector, scope ) {
		return Array.prototype.slice.call( ( scope || document ).querySelectorAll( selector ) );
	}

	/**
	 * Add a tween to a timeline only when its targets exist (avoids GSAP "target not found" warnings).
	 *
	 * @param {Object} tl       GSAP timeline.
	 * @param {string} method   'from', 'to' or 'set'.
	 * @param {string} selector Targets.
	 * @param {Object} vars     Tween vars.
	 * @param {*}      position Timeline position.
	 */
	function add( tl, method, selector, vars, position ) {
		var targets = all( selector );
		if ( targets.length ) {
			tl[ method ]( targets, vars, position );
		}
	}

	/* ---------- Button character stagger ---------- */

	function initButtonChars() {
		all( '[data-button-animate-chars]' ).forEach( function ( el ) {
			if ( el.dataset.kvfSplit ) {
				return;
			}
			var text = el.textContent;
			el.dataset.kvfSplit = '1';
			el.textContent = '';
			Array.prototype.forEach.call( text, function ( char, index ) {
				var span = document.createElement( 'span' );
				span.setAttribute( 'aria-hidden', 'true' );
				span.textContent = char;
				span.style.transitionDelay = index * 0.01 + 's';
				if ( char === ' ' ) {
					span.style.whiteSpace = 'pre';
				}
				el.appendChild( span );
			} );
		} );
	}

	/* ---------- Lenis ---------- */

	function initLenis() {
		if ( reduceMotion || typeof window.Lenis === 'undefined' ) {
			return null;
		}
		var lenis = new window.Lenis( {
			lerp: 0.1,
			wheelMultiplier: 1.2,
			gestureOrientation: 'vertical',
		} );

		if ( hasGsap && window.ScrollTrigger ) {
			lenis.on( 'scroll', window.ScrollTrigger.update );
			window.gsap.ticker.add( function ( time ) {
				lenis.raf( time * 1000 );
			} );
			window.gsap.ticker.lagSmoothing( 0 );
		} else {
			var raf = function ( time ) {
				lenis.raf( time );
				window.requestAnimationFrame( raf );
			};
			window.requestAnimationFrame( raf );
		}

		document.addEventListener( 'click', function ( event ) {
			var target = event.target.closest( '[data-lenis-start], [data-lenis-stop], [data-lenis-toggle]' );
			if ( ! target ) {
				return;
			}
			if ( target.hasAttribute( 'data-lenis-start' ) ) {
				lenis.start();
			} else if ( target.hasAttribute( 'data-lenis-stop' ) ) {
				lenis.stop();
			} else if ( target.classList.toggle( 'stop-scroll' ) ) {
				lenis.stop();
			} else {
				lenis.start();
			}
		} );

		return lenis;
	}

	/* ---------- Text reveal ---------- */

	function initTextReveal() {
		var items = all( "[data-text-reveal='true']" );
		if ( ! items.length ) {
			return;
		}
		if ( reduceMotion || ! hasGsap || ! window.SplitText || ! window.ScrollTrigger ) {
			items.forEach( function ( el ) {
				el.style.visibility = 'visible';
			} );
			return;
		}
		items.forEach( function ( el ) {
			var split = window.SplitText.create( el.children.length ? el.children : el, {
				type: 'lines, words',
				mask: 'lines',
				linesClass: 'line',
				wordsClass: 'word',
			} );
			window.gsap
				.timeline( {
					scrollTrigger: {
						trigger: el,
						start: 'top bottom',
						end: 'top 80%',
						toggleActions: 'none play none none',
					},
				} )
				.from( split.lines, {
					opacity: 0,
					yPercent: 110,
					delay: 0.05,
					duration: 0.6,
					stagger: { amount: 0.1 },
					ease: 'power4.out',
				} );
			window.gsap.set( el, { visibility: 'visible' } );
		} );
	}

	/* ---------- Page load ---------- */

	function themeColor( name, fallback ) {
		var value = window.getComputedStyle( document.body ).getPropertyValue( name ).trim();
		return value || fallback;
	}

	function pageLoad() {
		var gsap = window.gsap;
		var tl = gsap.timeline();
		var dark = themeColor( '--_color---swatch--black', '#0b0c10' );
		var light = themeColor( '--_color---swatch--white', '#f3f4f6' );
		var invert = document.body.classList.contains( 'u-theme-invert' );
		var loader = document.querySelector( '.loading_wrap' );
		var collapse = 'collapseStart';

		gsap.set( '.page_wrap', { autoAlpha: 1 } );
		add( tl, 'set', "[data-prevent-flicker='true']", { autoAlpha: 1 }, 0 );
		reveal();

		if ( loader && settings.loaderActive ) {
			var key = 'kvfPageLoaded';
			var seen = false;
			var collapseDuration = 1.2;
			try {
				seen = !! window.sessionStorage.getItem( key );
				window.sessionStorage.setItem( key, '1' );
			} catch ( e ) {}

			gsap.set( loader, { autoAlpha: 1 } );

			if ( seen ) {
				collapseDuration *= 0.7;
				gsap.set( '.loading_panel', { backgroundColor: light } );
				gsap.set( '.loading_logo_item', { color: dark } );
				tl.addLabel( collapse, 0.5 );
				tl.to( '.loading_logo_item', { opacity: 0, yPercent: -20, duration: 0.5, ease: 'power2.in' }, collapse );
				tl.to( '.loading_panel', { opacity: 0, duration: collapseDuration, ease: 'power2.out' }, collapse );
			} else {
				var logos = all( '.loading_logo_item' );
				var loop = 1.4;
				tl.to( '.loading_container', { opacity: 1, duration: 0.8, ease: 'power1.out' } );
				tl.addLabel( 'logoStart' );
				logos.forEach( function ( item, index ) {
					var at = 'logoStart+=' + ( index * loop ) / logos.length;
					tl.call( function () {
						logos.forEach( function ( other ) {
							other.classList.toggle( 'is-active', other === item );
						} );
					}, null, at );
				} );
				tl.addLabel( 'loopEnd', 'logoStart+=' + loop );
				tl.to( '.loading_panel', { backgroundColor: light, duration: 0.6, ease: 'power2.in' }, 'loopEnd' );
				tl.to( '.loading_logo_item', { color: dark, duration: 0.6, ease: 'power2.in' }, 'loopEnd' );
				tl.addLabel( collapse, 'loopEnd+=0.5' );
				tl.to( '.loading_logo_item', { opacity: 0, yPercent: -20, duration: 1, ease: 'power2.in' }, collapse );
				tl.to( '.loading_panel', { height: '0%', duration: collapseDuration, ease: 'power2.out' }, '<10%' );
			}

			tl.addLabel( 'loadingDone', collapse + '+=' + collapseDuration );
			tl.set( loader, { autoAlpha: 0, display: 'none' }, 'loadingDone' );
			add( tl, 'from', '[page-load-nav-content]', { opacity: 0, y: '-4em', duration: 1, ease: 'power2.out' }, 'loadingDone' );
		} else {
			gsap.set( '.transition_wrap', { autoAlpha: 1 } );
			tl.to( '.transition_panel', { backgroundColor: invert ? dark : light, duration: 0.8, ease: 'power2.in' } );
			tl.addLabel( collapse, '+=0.1' );
			tl.to( '.transition_panel', { opacity: 0, duration: 0.8, ease: 'power2.out' }, collapse );
			tl.set( '.transition_wrap', { autoAlpha: 0, display: 'none' }, collapse + '+=0.8' );
			add( tl, 'from', '[page-load-nav-content]', { opacity: 0, y: '-4em', duration: 1, ease: 'power2.out' }, collapse + '+=0.1' );
		}

		add( tl, 'from', '[page-load-bg-image]', { opacity: 0, scale: 1.2, duration: 2.4, ease: 'power2.out' }, '<10%' );
		add( tl, 'to', '[page-load-hero-banner]', { opacity: 1, duration: 1.2, ease: 'power3.out' }, '<10%' );
		add( tl, 'from', '[page-load-title]', { opacity: 0, y: '0.5em', duration: 0.8, ease: 'power2.out' }, '<10%' );
		add( tl, 'from', '[page-load-subtitle]', { opacity: 0, y: '0.5em', duration: 0.8, ease: 'power2.out' }, '<10%' );
		add( tl, 'from', '[page-load-tabs]', { opacity: 0, duration: 0.8, ease: 'power2.out' }, '<10%' );
		add( tl, 'from', '[page-load-line]', { scaleX: 0, transformOrigin: 'left center', duration: 0.8, ease: 'power2.out' }, '<10%' );
		add( tl, 'from', '[page-load-action]', { opacity: 0, y: '2.5em', duration: 1, ease: 'power2.out' }, '<20%' );
		add( tl, 'from', '[page-load-content]', { opacity: 0, duration: 0.8, ease: 'power2.out' }, '<20%' );

		kvf.pageLoadTimeline = tl;
		document.dispatchEvent( new window.CustomEvent( 'kvf:pageload', { detail: { timeline: tl } } ) );
	}

	/* ---------- Page transition ---------- */

	function isTransitionLink( link, event ) {
		if ( event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ) {
			return false;
		}
		if ( link.target && link.target !== '_self' ) {
			return false;
		}
		if ( link.hasAttribute( 'download' ) || link.classList.contains( 'excluded-class' ) || link.hasAttribute( 'data-transition-skip' ) ) {
			return false;
		}
		var href = link.getAttribute( 'href' ) || '';
		if ( ! href || href.charAt( 0 ) === '#' || href.indexOf( 'mailto:' ) === 0 || href.indexOf( 'tel:' ) === 0 ) {
			return false;
		}
		var url = new window.URL( link.href, window.location.href );
		if ( url.origin !== window.location.origin ) {
			return false;
		}
		if ( url.hash && url.pathname === window.location.pathname ) {
			return false;
		}
		return ! /\/wp-(admin|login)|\.(pdf|zip|jpe?g|png|mp4)$/i.test( url.pathname );
	}

	function initPageTransitions() {
		document.addEventListener( 'click', function ( event ) {
			var link = event.target.closest( 'a[href]' );
			if ( ! link || ! isTransitionLink( link, event ) ) {
				return;
			}
			event.preventDefault();
			var destination = link.href;
			window.gsap
				.timeline( {
					onComplete: function () {
						window.location.href = destination;
					},
				} )
				.set( '.transition_wrap', { display: 'flex', autoAlpha: 1 } )
				.fromTo( '.transition_panel', { opacity: 0 }, { opacity: 1, duration: 0.4, ease: 'power2.out' } );
		} );

		window.addEventListener( 'pageshow', function ( event ) {
			if ( event.persisted ) {
				window.location.reload();
			}
		} );
	}

	/* ---------- Boot ---------- */

	function boot() {
		initButtonChars();

		if ( ! hasGsap ) {
			root.classList.add( 'gsap-not-found' );
			reveal();
			return;
		}

		var plugins = [ window.ScrollTrigger, window.SplitText ].filter( Boolean );
		window.gsap.registerPlugin.apply( window.gsap, plugins );

		kvf.lenis = initLenis();
		initTextReveal();

		if ( reduceMotion ) {
			reveal();
			document.dispatchEvent( new window.CustomEvent( 'kvf:pageload', { detail: { timeline: null } } ) );
			return;
		}

		pageLoad();
		initPageTransitions();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
