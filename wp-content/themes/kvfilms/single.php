<?php
/**
 * Single News article.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	if ( kvf_is_elementor_built() ) {
		the_content();
		continue;
	}
	$kvf_byline = (string) kvf_field( 'news_byline', get_the_ID(), get_bloginfo( 'name' ) );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'kvf-entry' ); ?>>
		<div class="u-container-large">
			<header class="kvf-entry_header">
				<p class="news_card_date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></p>
				<?php the_title( '<h1 class="u-text-style-h2" page-load-title="">', '</h1>' ); ?>
				<div class="kvf-entry_meta news_card_subheading">
					<p><?php echo esc_html( kvf_label( 'written_by', __( 'Written by', 'kvfilms' ) ) ); ?></p>
					<p><?php echo esc_html( $kvf_byline ); ?></p>
				</div>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="kvf-entry_media"><?php the_post_thumbnail( 'kvf-2000', array( 'fetchpriority' => 'high' ) ); ?></div>
			<?php endif; ?>
			<div class="kvf-entry_content u-rich-text"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
	$kvf_back = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
	?>
	<div class="u-container-large kvf-pagination">
		<?php
		kvf_button(
			array(
				'url'   => $kvf_back,
				'title' => kvf_label( 'all_news', __( 'All News', 'kvfilms' ) ),
			),
			'outlined',
			false,
			'thin'
		);
		?>
	</div>
	<?php
endwhile;
get_footer();
