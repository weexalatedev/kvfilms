<?php
/**
 * Project categories (the "Format" filter on Work).
 *
 * @package KVFilmsCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register project_category.
 */
function kvf_core_register_taxonomies() {
	register_taxonomy(
		'project_category',
		array( 'project' ),
		array(
			'labels'             => array(
				'name'          => __( 'Project Categories', 'kvfilms-core' ),
				'singular_name' => __( 'Project Category', 'kvfilms-core' ),
				'menu_name'     => __( 'Categories', 'kvfilms-core' ),
				'add_new_item'  => __( 'Add Project Category', 'kvfilms-core' ),
				'edit_item'     => __( 'Edit Project Category', 'kvfilms-core' ),
			),
			'hierarchical'       => true,
			'public'             => true,
			'publicly_queryable' => false,
			'rewrite'            => false,
			'show_admin_column'  => true,
			'show_in_rest'       => true,
		)
	);
}
add_action( 'init', 'kvf_core_register_taxonomies' );

/**
 * Add the clone's categories (kvfilms/lib/data.ts) when they do not exist. Never renames or deletes.
 */
function kvf_core_default_terms() {
	$terms = array(
		'commercial'        => __( 'Commercial', 'kvfilms-core' ),
		'branded-film'      => __( 'Branded Film', 'kvfilms-core' ),
		'branded-content'   => __( 'Branded Content', 'kvfilms-core' ),
		'campaign'          => __( 'Campaign', 'kvfilms-core' ),
		'documentary'       => __( 'Documentary', 'kvfilms-core' ),
		'behind-the-scenes' => __( 'Behind the Scenes', 'kvfilms-core' ),
	);
	foreach ( $terms as $slug => $name ) {
		if ( ! term_exists( $slug, 'project_category' ) ) {
			wp_insert_term( $name, 'project_category', array( 'slug' => $slug ) );
		}
	}
}
