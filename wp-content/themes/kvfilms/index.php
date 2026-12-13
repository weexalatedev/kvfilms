<?php
/**
 * Fallback template. Lists posts in the News layout.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();
get_template_part( 'template-parts/content/list', null, array( 'title' => get_the_archive_title() ) );
get_footer();
