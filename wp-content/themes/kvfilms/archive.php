<?php
/**
 * Archives (categories, tags, dates, authors) in the News layout.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part(
	'template-parts/content/list',
	null,
	array(
		'title' => wp_strip_all_tags( get_the_archive_title() ),
		'count' => true,
	)
);
get_footer();
