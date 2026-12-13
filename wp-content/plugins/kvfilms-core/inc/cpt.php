<?php
/**
 * Custom post types: project (public, /work/{slug}), testimonial and team_member (content only).
 *
 * @package KVFilmsCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build post type labels from a singular and plural name.
 *
 * @param string $singular Singular name (translated).
 * @param string $plural   Plural name (translated).
 * @return array
 */
function kvf_core_labels( $singular, $plural ) {
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'all_items'          => $plural,
		/* translators: %s: singular post type name. */
		'add_new_item'       => sprintf( __( 'Add %s', 'kvfilms-core' ), $singular ),
		/* translators: %s: singular post type name. */
		'edit_item'          => sprintf( __( 'Edit %s', 'kvfilms-core' ), $singular ),
		/* translators: %s: singular post type name. */
		'new_item'           => sprintf( __( 'New %s', 'kvfilms-core' ), $singular ),
		/* translators: %s: singular post type name. */
		'view_item'          => sprintf( __( 'View %s', 'kvfilms-core' ), $singular ),
		/* translators: %s: plural post type name. */
		'search_items'       => sprintf( __( 'Search %s', 'kvfilms-core' ), $plural ),
		/* translators: %s: plural post type name. */
		'not_found'          => sprintf( __( 'No %s found.', 'kvfilms-core' ), strtolower( $plural ) ),
		/* translators: %s: plural post type name. */
		'not_found_in_trash' => sprintf( __( 'No %s found in Trash.', 'kvfilms-core' ), strtolower( $plural ) ),
	);
}

/**
 * Register the post types.
 */
function kvf_core_register_post_types() {
	register_post_type(
		'project',
		array(
			'labels'        => kvf_core_labels( __( 'Project', 'kvfilms-core' ), __( 'Projects', 'kvfilms-core' ) ),
			'public'        => true,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'work',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-video-alt2',
			'menu_position' => 5,
			'show_in_rest'  => true,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);

	$private = array(
		'public'              => false,
		'publicly_queryable'  => false,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => true,
		'has_archive'         => false,
		'rewrite'             => false,
	);

	register_post_type(
		'testimonial',
		$private + array(
			'labels'        => kvf_core_labels( __( 'Testimonial', 'kvfilms-core' ), __( 'Testimonials', 'kvfilms-core' ) ),
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 6,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);

	register_post_type(
		'team_member',
		$private + array(
			'labels'        => kvf_core_labels( __( 'Team Member', 'kvfilms-core' ), __( 'Team', 'kvfilms-core' ) ),
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 7,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
		)
	);
}
add_action( 'init', 'kvf_core_register_post_types' );
