/**
 * KV Films: runs in <head> before first paint.
 *
 * Adds w-mod-js (the clone's "JavaScript is on" class) and w-mod-touch, and hides the
 * page until main.js starts the page-load animation (.kvf-loading, failsafe in main.css).
 * Visitors who prefer reduced motion get the page at once.
 */
( function () {
	var root = document.documentElement;
	root.classList.add( 'w-mod-js' );

	if ( 'ontouchstart' in window || ( window.DocumentTouch && document instanceof window.DocumentTouch ) ) {
		root.classList.add( 'w-mod-touch' );
	}

	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( ! reduce ) {
		root.classList.add( 'kvf-loading' );
	}
} )();
