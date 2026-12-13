<?php
/**
 * Secure Custom Fields integration: JSON storage for field groups, and the Site Settings page.
 *
 * Field groups live in acf-json/ (versioned with the plugin). Everything is guarded, so
 * the site keeps working, with empty fields, when SCF is inactive.
 *
 * @package KVFilmsCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Save field groups edited in the admin to the plugin's acf-json folder.
 *
 * @return string
 */
function kvf_core_acf_save_json() {
	return KVF_CORE_DIR . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'kvf_core_acf_save_json' );

/**
 * Load field groups from the plugin's acf-json folder.
 *
 * @param string[] $paths Load paths.
 * @return string[]
 */
function kvf_core_acf_load_json( $paths ) {
	$paths[] = KVF_CORE_DIR . '/acf-json';
	return $paths;
}
add_filter( 'acf/settings/load_json', 'kvf_core_acf_load_json' );

/**
 * Register the Site Settings options page (tabs are field groups, Phase 3).
 */
function kvf_core_options_page() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page(
		array(
			'page_title' => __( 'Site Settings', 'kvfilms-core' ),
			'menu_title' => __( 'Site Settings', 'kvfilms-core' ),
			'menu_slug'  => 'kvf-settings',
			'capability' => 'edit_theme_options',
			'icon_url'   => 'dashicons-admin-generic',
			'position'   => 59,
			'redirect'   => false,
		)
	);
}
add_action( 'acf/init', 'kvf_core_options_page' );

/**
 * Admin notice when Secure Custom Fields is missing.
 */
function kvf_core_missing_scf_notice() {
	if ( function_exists( 'get_field' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'KV Films Core needs the free Secure Custom Fields plugin to edit page fields and Site Settings.', 'kvfilms-core' )
	);
}
add_action( 'admin_notices', 'kvf_core_missing_scf_notice' );
