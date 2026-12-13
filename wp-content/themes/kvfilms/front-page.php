<?php
/**
 * Front page. The Home page is built in Elementor from kvf-* widgets.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/content/page' );
endwhile;
get_footer();
