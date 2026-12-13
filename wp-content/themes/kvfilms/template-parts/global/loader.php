<?php
/**
 * Front-page loading screen: cycles through logo marks, then collapses.
 *
 * Content: opt_loader_logos (gallery of SVG or image marks). When empty, the theme's
 * KV marks are used. The clone's 15 marks are another company's logos and are not shipped.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_logos = array_filter( (array) kvf_option( 'opt_loader_logos', array() ) );
?>
<div class="loading_wrap" aria-hidden="true">
	<div class="loading_panel"></div>
	<div class="loading_container u-container-large">
		<div class="loading_logo_wrap">
			<?php
			if ( $kvf_logos ) :
				$kvf_n = 0;
				foreach ( $kvf_logos as $kvf_logo ) :
					++$kvf_n;
					$kvf_class = 'loading_logo_item is-' . min( $kvf_n, 15 ) . ( 1 === $kvf_n ? ' is-active' : '' );
					?>
					<div class="<?php echo esc_attr( $kvf_class ); ?>"><?php kvf_image( $kvf_logo, 'kvf-800', array( 'alt' => '' ) ); ?></div>
					<?php
				endforeach;
			else :
				$kvf_defaults = array( 'brand/kv-wordmark', 'brand/kv-monogram', 'brand/kv-mark' );
				foreach ( $kvf_defaults as $kvf_i => $kvf_svg_name ) :
					$kvf_class = 'loading_logo_item is-' . ( $kvf_i + 1 ) . ( 0 === $kvf_i ? ' is-active' : '' );
					?>
					<div class="<?php echo esc_attr( $kvf_class ); ?>"><?php kvf_svg( $kvf_svg_name ); ?></div>
					<?php
				endforeach;
			endif;
			?>
		</div>
	</div>
</div>
