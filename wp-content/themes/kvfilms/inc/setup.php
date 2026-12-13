<?php
/**
 * Theme setup: supports, menus, image sizes, content width, body classes.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, menus and image sizes.
 */
function kvf_setup() {
	load_theme_textdomain( 'kvfilms', KVF_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'custom-logo',
		array(
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary (desktop header)', 'kvfilms' ),
			'mobile'  => __( 'Mobile menu', 'kvfilms' ),
			'footer'  => __( 'Footer', 'kvfilms' ),
			'legal'   => __( 'Legal links', 'kvfilms' ),
		)
	);

	/*
	 * Widths match the responsive variants Webflow generated for the clone (500, 800,
	 * 1080, 1600, 2000). No hard crops: every layout frames its images with object-fit.
	 */
	add_image_size( 'kvf-500', 500, 0 );
	add_image_size( 'kvf-800', 800, 0 );
	add_image_size( 'kvf-1080', 1080, 0 );
	add_image_size( 'kvf-1600', 1600, 0 );
	add_image_size( 'kvf-2000', 2000, 0 );
}
add_action( 'after_setup_theme', 'kvf_setup' );

/**
 * Content width for embeds: the clone's main container (90rem).
 */
function kvf_content_width() {
	$GLOBALS['content_width'] = 1440; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- core global.
}
add_action( 'after_setup_theme', 'kvf_content_width', 0 );

/**
 * Body classes: the page colour theme (u-theme-invert or u-theme-light) from the page's field.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function kvf_body_classes( $classes ) {
	$classes[] = 'u-theme-' . kvf_page_theme();
	return $classes;
}
add_filter( 'body_class', 'kvf_body_classes' );

/**
 * The colour theme of the current view.
 *
 * Pages read their "Page colour theme" field. Templates without that field use the
 * clone's choice for the nearest page: projects and news follow their listing pages.
 *
 * @return string 'invert' or 'light'.
 */
function kvf_page_theme() {
	$post_id = 0;

	if ( is_singular( 'page' ) || is_front_page() ) {
		$post_id = get_queried_object_id();
	} elseif ( is_home() || is_singular( 'post' ) || is_category() || is_tag() ) {
		$post_id = (int) get_option( 'page_for_posts' );
	}

	$default = ( is_singular( 'project' ) || is_tax( 'project_category' ) ) ? 'invert' : 'light';
	$theme   = $post_id ? kvf_field( 'kvf_page_theme', $post_id, $default ) : $default;

	return in_array( $theme, array( 'invert', 'light' ), true ) ? $theme : $default;
}
