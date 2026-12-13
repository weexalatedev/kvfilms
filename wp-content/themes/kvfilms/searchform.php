<?php
/**
 * Search form.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_field_id = wp_unique_id( 'kvf-search-' );
?>
<form role="search" method="get" class="kvf-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $kvf_field_id ); ?>"><?php esc_html_e( 'Search for:', 'kvfilms' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $kvf_field_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( kvf_label( 'search_placeholder', __( 'Search', 'kvfilms' ) ) ); ?>">
	<button type="submit" class="u-button"><span class="u-button_layout w-variant-0ccc7af7-c84f-7948-e3cb-345e9d92dfee"><span class="u-button_text"><?php echo esc_html( kvf_label( 'search_submit', __( 'Search', 'kvfilms' ) ) ); ?></span></span></button>
</form>
