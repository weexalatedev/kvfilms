<?php
/**
 * KV Films theme bootstrap.
 *
 * Only defines constants and loads the files in /inc. No logic lives here.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

define( 'KVF_VERSION', '1.0.0' );
define( 'KVF_DIR', get_template_directory() );
define( 'KVF_URI', get_template_directory_uri() );

if ( ! defined( 'KVF_DEV' ) ) {
	/**
	 * Development mode: asset versions follow file modification times.
	 * Set KVF_DEV to true in wp-config.php on local and staging sites.
	 */
	define( 'KVF_DEV', false );
}

$kvf_includes = array(
	'inc/helpers.php',
	'inc/setup.php',
	'inc/class-kvf-nav-walker.php',
	'inc/template-tags.php',
	'inc/enqueue.php',
	'inc/elementor.php',
	'inc/forms.php',
	'inc/security.php',
	'inc/performance.php',
	'inc/seo.php',
);

foreach ( $kvf_includes as $kvf_file ) {
	require_once KVF_DIR . '/' . $kvf_file;
}

unset( $kvf_includes, $kvf_file );
