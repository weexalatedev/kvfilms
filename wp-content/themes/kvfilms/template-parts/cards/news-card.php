<?php
/**
 * News card: date, image link, title, "Written by" byline. Used in the loop.
 *
 * Content: post date, featured image, title, news_byline (defaults to the site name).
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_byline = (string) kvf_field( 'news_byline', get_the_ID(), get_bloginfo( 'name' ) );
?>
<article <?php post_class( 'news_card' ); ?>>
	<p class="news_card_date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time></p>
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="news_card_image_link w-inline-block" data-cursor-type="read" tabindex="-1" aria-hidden="true">
			<?php
			the_post_thumbnail(
				'kvf-1080',
				array(
					'class' => 'news_card_image',
					'alt'   => '',
					'sizes' => '(max-width: 767px) 100vw, (max-width: 991px) 727px, 940px',
				)
			);
			?>
		</a>
	<?php endif; ?>
	<h2 class="news_card_heading u-text-style-h4"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<div class="news_card_subheading">
		<p><?php echo esc_html( kvf_label( 'written_by', __( 'Written by', 'kvfilms' ) ) ); ?></p>
		<p><?php echo esc_html( $kvf_byline ); ?></p>
	</div>
</article>
