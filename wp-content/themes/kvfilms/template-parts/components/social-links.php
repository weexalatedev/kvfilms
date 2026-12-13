<?php
/**
 * Social links from Site Settings (opt_social), in the mobile menu or footer markup.
 *
 * Args: variant 'mobile' (default) or 'footer'.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_links = kvf_social_links();
if ( ! $kvf_links ) {
	return;
}

$kvf_variant = isset( $args['variant'] ) && 'footer' === $args['variant'] ? 'footer' : 'mobile';
/* translators: %s: social network name, e.g. Instagram. */
$kvf_aria_format = __( '%s (opens in a new tab)', 'kvfilms' );

if ( 'footer' === $kvf_variant ) :
	?>
	<li class="footer_menu_column">
		<ul class="footer_menu_list">
			<?php foreach ( $kvf_links as $kvf_link ) : ?>
				<li class="footer_menu_item"><?php kvf_text_button( $kvf_link, sprintf( $kvf_aria_format, $kvf_link['title'] ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	</li>
	<?php
else :
	?>
	<div class="nav_mobile_social_wrap">
		<ul class="nav_mobile_social_list">
			<?php foreach ( $kvf_links as $kvf_link ) : ?>
				<li class="nav_mobile_social_item"><?php kvf_text_button( $kvf_link, sprintf( $kvf_aria_format, $kvf_link['title'] ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
endif;
