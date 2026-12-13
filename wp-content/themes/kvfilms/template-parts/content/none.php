<?php
/**
 * Empty state for lists.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="kvf-empty-state">
	<p class="u-text-style-large">
		<?php
		echo esc_html(
			is_search()
				? kvf_label( 'no_results', __( 'Nothing matched your search. Try other words.', 'kvfilms' ) )
				: kvf_label( 'no_posts', __( 'Nothing here yet.', 'kvfilms' ) )
		);
		?>
	</p>
</div>
