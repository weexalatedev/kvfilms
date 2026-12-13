<?php
/**
 * Custom cursor (pages with kvf_page_cursor on). Decorative; driven by components/cursor.js.
 *
 * Labels: cursor_read, cursor_drag.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="floating-elements_wrap" data-cursor-status="false" aria-hidden="true">
	<div class="custom-cursor_wrap" data-cursor-type="">
		<div class="custom-cursor_icon">
			<span class="custom-cursor_icon_span">
				<?php
				kvf_svg( 'icons/cursor-arrow-1' );
				kvf_svg( 'icons/cursor-arrow-2' );
				?>
			</span>
		</div>
		<div class="custom-cursor_read"><span class="custom-cursor_read_text"><?php echo esc_html( kvf_label( 'cursor_read', __( 'Read Me', 'kvfilms' ) ) ); ?></span></div>
		<div class="custom-cursor_drag"><span class="custom-cursor_drag_text"><?php echo esc_html( kvf_label( 'cursor_drag', __( 'Move Me', 'kvfilms' ) ) ); ?></span></div>
	</div>
</div>
