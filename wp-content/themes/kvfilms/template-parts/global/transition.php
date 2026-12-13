<?php
/**
 * Page transition overlay. Decorative; driven by main.js.
 * Invert pages start with the dark panel (clone variant class).
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_panel_class = 'transition_panel';
if ( 'invert' === kvf_page_theme() ) {
	$kvf_panel_class .= ' w-variant-032c8697-7b7f-0238-e576-adecf58a5d81';
}
?>
<div class="transition_wrap" aria-hidden="true"><div class="<?php echo esc_attr( $kvf_panel_class ); ?>"></div></div>
