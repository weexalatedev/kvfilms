<?php
/**
 * Pages. Elementor pages print their sections as is; other pages get the article layout.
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
