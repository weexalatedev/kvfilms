<?php
/**
 * Elementor (free) integration: widget category, widget loading, self-hosted fonts.
 *
 * The theme works without Elementor: pages then print their post content.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Font families the theme self-hosts, offered in Elementor's font pickers.
 *
 * @return string[]
 */
function kvf_font_families() {
	return array( 'Review Condensed', 'Roobert', 'Simplon Norm', 'Proxima Nova' );
}

/**
 * Add a "KV Films" group to Elementor's font list.
 *
 * @param array $groups Font groups.
 * @return array
 */
function kvf_elementor_font_groups( $groups ) {
	return array( 'kvfilms' => __( 'KV Films (self-hosted)', 'kvfilms' ) ) + $groups;
}
add_filter( 'elementor/fonts/groups', 'kvf_elementor_font_groups' );

/**
 * Register the theme's fonts with Elementor, in the KV Films group.
 *
 * @param array $fonts Additional fonts (family => group).
 * @return array
 */
function kvf_elementor_additional_fonts( $fonts ) {
	foreach ( kvf_font_families() as $family ) {
		$fonts[ $family ] = 'kvfilms';
	}
	return $fonts;
}
add_filter( 'elementor/fonts/additional_fonts', 'kvf_elementor_additional_fonts' );

// The theme self-hosts its fonts: Elementor must not load Google Fonts.
add_filter( 'elementor/frontend/print_google_fonts', '__return_false' );

/**
 * Add the "KV Films" widget category, listed first in the panel.
 *
 * @param \Elementor\Elements_Manager $elements_manager Elements manager.
 */
function kvf_elementor_category( $elements_manager ) {
	$elements_manager->add_category(
		'kvfilms',
		array(
			'title' => __( 'KV Films', 'kvfilms' ),
			'icon'  => 'eicon-video-camera',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'kvf_elementor_category' );

/**
 * Load and register every widget class in inc/elementor/widgets.
 *
 * Files are named class-kvf-{name}-widget.php and declare Kvf_{Name}_Widget.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
 */
function kvf_elementor_register_widgets( $widgets_manager ) {
	$base = KVF_DIR . '/inc/elementor/class-kvf-widget-base.php';
	if ( is_readable( $base ) ) {
		require_once $base;
	}

	foreach ( glob( KVF_DIR . '/inc/elementor/widgets/class-kvf-*-widget.php' ) as $file ) {
		require_once $file;
		$slug  = preg_replace( '/^class-kvf-(.+)-widget\.php$/', '$1', basename( $file ) );
		$class = 'Kvf_' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $slug ) ) ) . '_Widget';
		if ( class_exists( $class ) ) {
			$widgets_manager->register( new $class() );
		}
	}
}
add_action( 'elementor/widgets/register', 'kvf_elementor_register_widgets' );
