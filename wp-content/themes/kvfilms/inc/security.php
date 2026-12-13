<?php
/**
 * Front-end hardening that belongs in the theme.
 *
 * Server-level rules (headers, XML-RPC, login limits) are set in Phase 11.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

// Do not advertise the WordPress version.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );
