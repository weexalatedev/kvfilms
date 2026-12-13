<?php
/**
 * Search results in the News layout.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part(
	'template-parts/content/list',
	null,
	array(
		/* translators: %s: search query. */
		'title'  => sprintf( __( 'Results for "%s"', 'kvfilms' ), get_search_query() ),
		'count'  => true,
		'search' => true,
	)
);
get_footer();
