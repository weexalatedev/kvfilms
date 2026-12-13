<?php
/**
 * Styles, scripts, fonts and preloads.
 *
 * Cascade order follows the clone: tokens, compiled Webflow CSS, then the inline
 * embeds (base, components, header, footer). Widget and template styles are
 * registered here and loaded only where they are used.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Version string for a theme asset: file time in development, theme version otherwise.
 *
 * @param string $path Path relative to the theme directory.
 * @return string
 */
function kvf_asset_version( $path ) {
	if ( KVF_DEV ) {
		$file = KVF_DIR . '/' . ltrim( $path, '/' );
		return file_exists( $file ) ? (string) filemtime( $file ) : KVF_VERSION;
	}
	return KVF_VERSION;
}

/**
 * Register a theme stylesheet with the [brand-slug]- handle prefix.
 *
 * @param string   $handle Handle without the prefix.
 * @param string   $path   Path relative to the theme directory.
 * @param string[] $deps   Prefixed dependency handles.
 */
function kvf_register_style( $handle, $path, $deps = array() ) {
	wp_register_style( 'kvfilms-' . $handle, KVF_URI . '/' . $path, $deps, kvf_asset_version( $path ) );
}

/**
 * Register a theme script, deferred in the footer.
 *
 * @param string   $handle Handle without the prefix.
 * @param string   $path   Path relative to the theme directory.
 * @param string[] $deps   Prefixed dependency handles.
 */
function kvf_register_script( $handle, $path, $deps = array() ) {
	wp_register_script(
		'kvfilms-' . $handle,
		KVF_URI . '/' . $path,
		$deps,
		kvf_asset_version( $path ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

/**
 * Widget and template styles, keyed by name. Widgets attach them with get_style_depends().
 *
 * @return array<string, string> Handle suffix => path.
 */
function kvf_widget_styles() {
	$styles = array();
	foreach ( glob( KVF_DIR . '/assets/css/widgets/*.css' ) as $file ) {
		$styles[ 'widget-' . basename( $file, '.css' ) ] = 'assets/css/widgets/' . basename( $file );
	}
	return $styles;
}

/**
 * Register and enqueue front-end assets.
 */
function kvf_enqueue_assets() {
	// Styles, in the clone's cascade order.
	kvf_register_style( 'tokens', 'assets/css/tokens.css' );
	kvf_register_style( 'webflow', 'assets/css/webflow/webflow.css', array( 'kvfilms-tokens' ) );
	kvf_register_style( 'base', 'assets/css/base.css', array( 'kvfilms-webflow' ) );
	kvf_register_style( 'lenis', 'assets/css/vendor/lenis-1.2.3.css', array( 'kvfilms-base' ) );
	kvf_register_style( 'button', 'assets/css/components/button.css', array( 'kvfilms-base' ) );
	kvf_register_style( 'marquee', 'assets/css/components/marquee.css', array( 'kvfilms-base' ) );
	kvf_register_style( 'header', 'assets/css/header.css', array( 'kvfilms-button', 'kvfilms-marquee' ) );
	kvf_register_style( 'footer', 'assets/css/footer.css', array( 'kvfilms-button' ) );
	kvf_register_style( 'cursor', 'assets/css/components/cursor.css', array( 'kvfilms-base' ) );
	kvf_register_style( 'theme', 'assets/css/main.css', array( 'kvfilms-header', 'kvfilms-footer', 'kvfilms-lenis' ) );
	kvf_register_style( 'single-project', 'assets/css/templates/single-project.css', array( 'kvfilms-theme' ) );
	kvf_register_style( 'news', 'assets/css/templates/news.css', array( 'kvfilms-theme' ) );
	foreach ( kvf_widget_styles() as $handle => $path ) {
		kvf_register_style( $handle, $path, array( 'kvfilms-theme' ) );
	}

	wp_enqueue_style( 'kvfilms-theme' );
	if ( kvf_show_cursor() ) {
		wp_enqueue_style( 'kvfilms-cursor' );
	}
	if ( is_singular( 'project' ) ) {
		wp_enqueue_style( 'kvfilms-single-project' );
	}
	if ( is_home() || is_singular( 'post' ) || is_archive() || is_search() ) {
		wp_enqueue_style( 'kvfilms-news' );
	}

	// Vendor scripts: local copies, versions in the file names.
	$vendor = array(
		'gsap'          => array( 'gsap-3.15.0-gsap.min.js', array() ),
		'scrolltrigger' => array( 'gsap-3.15.0-scrolltrigger.min.js', array( 'kvfilms-gsap' ) ),
		'splittext'     => array( 'gsap-3.15.0-splittext.min.js', array( 'kvfilms-gsap' ) ),
		'draggable'     => array( 'gsap-3.15.0-draggable.min.js', array( 'kvfilms-gsap' ) ),
		'inertia'       => array( 'gsap-3.15.0-inertiaplugin.min.js', array( 'kvfilms-gsap' ) ),
		'flip'          => array( 'gsap-3.15.0-flip.min.js', array( 'kvfilms-gsap' ) ),
		'observer'      => array( 'gsap-3.15.0-observer.min.js', array( 'kvfilms-gsap' ) ),
		'lenis'         => array( 'lenis-1.2.3.min.js', array() ),
	);
	foreach ( $vendor as $handle => $script ) {
		kvf_register_script( $handle, 'assets/js/vendor/' . $script[0], $script[1] );
	}

	// Theme scripts.
	wp_register_script( 'kvfilms-head', KVF_URI . '/assets/js/head.js', array(), kvf_asset_version( 'assets/js/head.js' ), false );
	kvf_register_script( 'main', 'assets/js/main.js', array( 'kvfilms-gsap', 'kvfilms-scrolltrigger', 'kvfilms-splittext', 'kvfilms-lenis' ) );
	kvf_register_script( 'header', 'assets/js/header.js', array( 'kvfilms-main' ) );
	kvf_register_script( 'cursor', 'assets/js/components/cursor.js', array() );

	wp_enqueue_script( 'kvfilms-head' );
	wp_enqueue_script( 'kvfilms-header' );
	if ( kvf_show_cursor() ) {
		wp_enqueue_script( 'kvfilms-cursor' );
	}

	wp_localize_script(
		'kvfilms-main',
		'kvfSettings',
		array(
			'isFrontPage'  => is_front_page(),
			'loaderActive' => kvf_show_loader(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'kvf_enqueue_assets' );

/**
 * Preload the fonts used above the fold (display and body faces).
 */
function kvf_preload_fonts() {
	$fonts = array(
		'review-condensed-700.woff2' => 'font/woff2',
		'roobert-400.otf'            => 'font/otf',
	);
	foreach ( $fonts as $file => $type ) {
		printf(
			'<link rel="preload" href="%1$s" as="font" type="%2$s" crossorigin>' . "\n",
			esc_url( KVF_URI . '/assets/fonts/' . $file ),
			esc_attr( $type )
		);
	}
}
add_action( 'wp_head', 'kvf_preload_fonts', 2 );

/**
 * Favicon fallback: the KV mark, used until a Site Icon is set in the Customizer.
 */
function kvf_favicon_fallback() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( KVF_URI . '/assets/images/brand/kv-mark.svg' ) );
}
add_action( 'wp_head', 'kvf_favicon_fallback', 3 );
