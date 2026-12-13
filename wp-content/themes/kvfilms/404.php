<?php
/**
 * Not found.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="kvf-empty">
	<div class="u-container-large">
		<h1 class="u-text-style-h1" page-load-title=""><?php echo esc_html( kvf_label( '404_heading', __( 'Page not found', 'kvfilms' ) ) ); ?></h1>
		<p class="u-text-style-large"><?php echo esc_html( kvf_label( '404_text', __( 'The page you are looking for has moved or no longer exists.', 'kvfilms' ) ) ); ?></p>
		<?php get_search_form(); ?>
		<div class="kvf-pagination">
			<?php
			kvf_button(
				array(
					'url'   => home_url( '/' ),
					'title' => kvf_label( 'back_home', __( 'Back to Home', 'kvfilms' ) ),
				),
				'red',
				true,
				'thin'
			);
			?>
		</div>
	</div>
</section>
<?php
get_footer();
