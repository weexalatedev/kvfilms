<?php
/**
 * Page content: Elementor output as is, otherwise a titled article.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

if ( kvf_is_elementor_built() ) {
	the_content();
	return;
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'kvf-entry' ); ?>>
	<div class="u-container-large">
		<header class="kvf-entry_header">
			<?php the_title( '<h1 class="u-text-style-h2" page-load-title="">', '</h1>' ); ?>
		</header>
		<div class="kvf-entry_content u-rich-text">
			<?php
			the_content();
			wp_link_pages();
			?>
		</div>
	</div>
</article>
