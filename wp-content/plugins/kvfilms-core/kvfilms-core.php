<?php
/**
 * Plugin Name:       KV Films Core
 * Description:       Content model for the KV Films site: Projects, Testimonials and Team post types, project categories, the Site Settings page and Secure Custom Fields JSON storage. Keeps content when the theme changes.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            WeExalate
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kvfilms-core
 * Domain Path:       /languages
 *
 * @package KVFilmsCore
 */

defined( 'ABSPATH' ) || exit;

define( 'KVF_CORE_VERSION', '1.0.0' );
define( 'KVF_CORE_FILE', __FILE__ );
define( 'KVF_CORE_DIR', __DIR__ );

require_once KVF_CORE_DIR . '/inc/cpt.php';
require_once KVF_CORE_DIR . '/inc/taxonomies.php';
require_once KVF_CORE_DIR . '/inc/fields.php';

/**
 * Load translations.
 */
function kvf_core_load_textdomain() {
	load_plugin_textdomain( 'kvfilms-core', false, dirname( plugin_basename( KVF_CORE_FILE ) ) . '/languages' );
}
add_action( 'init', 'kvf_core_load_textdomain', 0 );

/**
 * On activation: register types, add the default project categories, flush rewrite rules once.
 */
function kvf_core_activate() {
	kvf_core_register_post_types();
	kvf_core_register_taxonomies();
	kvf_core_default_terms();
	flush_rewrite_rules();
}
register_activation_hook( KVF_CORE_FILE, 'kvf_core_activate' );

/**
 * On deactivation: flush rewrite rules so /work/{slug} URLs stop resolving cleanly.
 * Content is never deleted.
 */
function kvf_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( KVF_CORE_FILE, 'kvf_core_deactivate' );
