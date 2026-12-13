<?php
/**
 * Front-end weight reductions.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove the emoji detection script and styles: the site uses no emoji.
 */
function kvf_disable_emoji() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'kvf_disable_emoji' );

/**
 * Drop Dashicons on the front end for visitors who are not logged in.
 */
function kvf_dequeue_dashicons() {
	if ( ! is_user_logged_in() ) {
		wp_dequeue_style( 'dashicons' );
	}
}
add_action( 'wp_enqueue_scripts', 'kvf_dequeue_dashicons', 100 );
