<?php
/**
 * Template tags used by the header, footer and global parts.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print a menu location with the clone's markup, or nothing when it is unassigned.
 *
 * @param string $location   Menu location.
 * @param string $variant    Walker variant: desktop, mobile or footer.
 * @param string $list_class Class of the <ul>.
 * @param string $before     Markup printed inside the <ul> before the items (already escaped).
 */
function kvf_menu( $location, $variant, $list_class, $before = '' ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $list_class,
			'items_wrap'     => '<ul class="%2$s">' . $before . '%3$s</ul>',
			'depth'          => 1,
			'fallback_cb'    => false,
			'walker'         => new Kvf_Nav_Walker( $variant ),
		)
	);
}

/**
 * Print the site logo: the Customizer logo when set, otherwise the theme's KV mark.
 *
 * @param string $fallback SVG name below assets/images used when no custom logo is set.
 * @param string $css_class    Class for the fallback SVG.
 */
function kvf_logo( $fallback = 'brand/kv-monogram', $css_class = 'nav_logo_svg' ) {
	$logo_id = (int) get_theme_mod( 'custom_logo' );

	if ( $logo_id ) {
		echo wp_get_attachment_image(
			$logo_id,
			'medium',
			false,
			array(
				'class' => $css_class,
				'alt'   => get_bloginfo( 'name' ),
			)
		);
		return;
	}

	kvf_svg( $fallback, $css_class );
}

/**
 * Whether the loader screen shows on this request (front page only, can be turned off).
 *
 * @return bool
 */
function kvf_show_loader() {
	return is_front_page() && (bool) kvf_option( 'opt_loader_enabled', true );
}

/**
 * Whether the custom cursor shows on this page (Home, News and Contact in the clone).
 *
 * @return bool
 */
function kvf_show_cursor() {
	$post_id = is_home() ? (int) get_option( 'page_for_posts' ) : get_queried_object_id();
	if ( ! $post_id || ! ( is_singular( 'page' ) || is_home() || is_front_page() ) ) {
		return false;
	}
	return (bool) kvf_field( 'kvf_page_cursor', $post_id, false );
}

/**
 * A UI label from the Labels tab of Site Settings, with a translatable default.
 *
 * Labels are interface text (button captions, screen-reader text), not page content:
 * editors override them in Site Settings, translators through the .pot file.
 *
 * @param string $key      Field name without the opt_label_ prefix.
 * @param string $fallback Translated default.
 * @return string
 */
function kvf_label( $key, $fallback ) {
	return (string) kvf_option( 'opt_label_' . $key, $fallback );
}

/**
 * Classes of the <main> element. The Who We Are page adds is-secondary through the filter
 * or the page field kvf_page_main_variant.
 *
 * @return string
 */
function kvf_main_class() {
	$classes = array( 'page_main' );
	if ( is_singular( 'page' ) && 'secondary' === kvf_field( 'kvf_page_main_variant', get_queried_object_id() ) ) {
		$classes[] = 'is-secondary';
	}
	/**
	 * Filter the classes of the <main> element.
	 *
	 * @param string[] $classes Class names.
	 */
	$classes = (array) apply_filters( 'kvf_main_classes', $classes );
	return implode( ' ', array_map( 'sanitize_html_class', $classes ) );
}

/**
 * Print a project's or post's details as label and value pairs.
 *
 * @param array<int, array{label:string,value:string}> $rows Rows; empty values are skipped.
 * @param string                                       $css_class Wrapper class.
 */
function kvf_label_value_list( $rows, $css_class ) {
	$rows = array_filter(
		$rows,
		static function ( $row ) {
			return isset( $row['value'] ) && '' !== trim( (string) $row['value'] );
		}
	);
	if ( ! $rows ) {
		return;
	}
	echo '<div class="' . esc_attr( $css_class ) . '">';
	foreach ( $rows as $row ) {
		printf( '<div><p>%1$s</p><p>%2$s</p></div>', esc_html( $row['label'] ), esc_html( $row['value'] ) );
	}
	echo '</div>';
}

/**
 * Whether a post's content was built with Elementor (its output then fills <main> as is).
 *
 * @param int $post_id Post ID. Defaults to the current post.
 * @return bool
 */
function kvf_is_elementor_built( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}
	$post_id  = $post_id ? $post_id : get_the_ID();
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Print numbered pagination for the main query in the theme's markup.
 */
function kvf_pagination() {
	the_posts_pagination(
		array(
			'class'              => 'kvf-pagination u-container-full',
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Newer', 'kvfilms' ),
			'next_text'          => esc_html__( 'Older', 'kvfilms' ),
			'screen_reader_text' => esc_html__( 'News navigation', 'kvfilms' ),
		)
	);
}

/**
 * URL of the Work page (projects have no archive; /work is an Elementor page).
 *
 * @return string
 */
function kvf_work_url() {
	$page = get_page_by_path( 'work' );
	$url  = $page ? get_permalink( $page ) : home_url( '/' );
	/**
	 * Filter the Work page URL used by "All Work" links.
	 *
	 * @param string $url URL.
	 */
	return (string) apply_filters( 'kvf_work_url', $url );
}

/**
 * The format shown for a project: its card label when set, otherwise its first category.
 *
 * @param int $post_id Project ID.
 * @return string
 */
function kvf_project_format( $post_id ) {
	$label = (string) kvf_field( 'project_format_label', $post_id );
	if ( '' !== $label ) {
		return $label;
	}
	$terms = get_the_terms( $post_id, 'project_category' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * The project after this one in Work order (menu order, then newest), wrapping to the first.
 *
 * @param int $post_id Current project ID.
 * @return int Next project ID, or 0 when there is no other project.
 */
function kvf_next_project_id( $post_id ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'project',
			'post_status'    => 'publish',
			'posts_per_page' => 100, // Work list size; next-project lookup only needs IDs.
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$index = array_search( (int) $post_id, array_map( 'intval', $ids ), true );
	if ( false === $index || count( $ids ) < 2 ) {
		return 0;
	}
	return (int) $ids[ ( $index + 1 ) % count( $ids ) ];
}
