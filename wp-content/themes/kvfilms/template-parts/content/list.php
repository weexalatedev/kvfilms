<?php
/**
 * News layout for the main query: hero heading with an optional "( n )" count, card list,
 * pagination. Used by home.php, archive.php, search.php and index.php.
 *
 * Args: title (string), count (bool), search (bool: print the search form).
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$kvf_args  = wp_parse_args(
	$args,
	array(
		'title'  => '',
		'count'  => false,
		'search' => false,
	)
);
$kvf_badge = kvf_option( 'opt_news_author_logo' );
?>
<section class="blog-hero_wrap">
	<div class="w-layout-blockcontainer blog-hero_container u-container-full w-container">
		<div class="blog-hero_title">
			<h1 class="blog-hero_heading u-text-style-h1" page-load-title="">
				<?php
				echo esc_html( $kvf_args['title'] );
				if ( $kvf_args['count'] ) {
					echo ' (<span class="blog-hero_heading_span">' . esc_html( number_format_i18n( (int) $wp_query->found_posts ) ) . '</span>)';
				}
				?>
			</h1>
			<?php
			if ( $kvf_args['search'] ) {
				get_search_form();
			}
			?>
		</div>
	</div>
</section>
<section class="blog-list_wrap" page-load-content="">
	<div class="w-layout-blockcontainer blog-list_container u-container-full w-container">
		<?php if ( have_posts() ) : ?>
			<div class="blog-list_cms_wrap" data-reveal-group="">
				<div class="blog-list_cms_list u-grid-above" role="list" data-reveal-group-nested="">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<div class="blog-list_cms_item" role="listitem">
							<?php get_template_part( 'template-parts/cards/news-card' ); ?>
							<?php if ( $kvf_badge ) : ?>
								<div class="blog-list_cms_image_wrap"><?php kvf_image( $kvf_badge, 'kvf-800', array( 'class' => 'blog-list_cms_image' ) ); ?></div>
							<?php endif; ?>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content/none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
kvf_pagination();
