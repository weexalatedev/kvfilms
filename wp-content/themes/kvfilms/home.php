<?php
/**
 * News (the posts page): "Latest ( n )" hero and the card list.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_posts_page = (int) get_option( 'page_for_posts' );
$kvf_title      = $kvf_posts_page ? (string) kvf_field( 'news_hero_heading', $kvf_posts_page, get_the_title( $kvf_posts_page ) ) : __( 'Latest', 'kvfilms' );

get_header();
get_template_part(
	'template-parts/content/list',
	null,
	array(
		'title' => $kvf_title,
		'count' => true,
	)
);
get_footer();
