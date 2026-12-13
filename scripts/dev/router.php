<?php
/**
 * Router for PHP's built-in server: serves real files, sends everything else to WordPress.
 * Used only by scripts/dev/serve.sh for local checks.
 *
 * @package KVFilms
 */

$kvf_path = (string) parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ); // phpcs:ignore
$kvf_file = $_SERVER['DOCUMENT_ROOT'] . $kvf_path; // phpcs:ignore
if ( '/' !== $kvf_path && is_file( $kvf_file ) ) {
	return false;
}
if ( is_dir( $kvf_file ) && is_file( rtrim( $kvf_file, '/' ) . '/index.php' ) ) {
	$_SERVER['SCRIPT_NAME'] = rtrim( $kvf_path, '/' ) . '/index.php';
	require rtrim( $kvf_file, '/' ) . '/index.php';
	return;
}
$_SERVER['SCRIPT_NAME'] = '/index.php';
require $_SERVER['DOCUMENT_ROOT'] . '/index.php'; // phpcs:ignore
