<?php
/**
 * Field getters with fallbacks, and renderers for links, buttons, images and SVGs.
 *
 * Every template reads content through these helpers so the theme keeps working,
 * with empty output, when Secure Custom Fields is inactive.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a Secure Custom Fields value, falling back to post meta and then a default.
 *
 * @param string     $name    Field name.
 * @param int|string $post_id Post ID, or 'option' for the Site Settings page. Defaults to the current post.
 * @param mixed      $fallback Value returned when the field is empty.
 * @return mixed
 */
function kvf_field( $name, $post_id = 0, $fallback = '' ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}

	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $name, $post_id );
	} elseif ( 'option' === $post_id ) {
		$value = get_option( 'options_' . $name );
	} else {
		$value = get_post_meta( (int) $post_id, $name, true );
	}

	return ( null === $value || '' === $value || false === $value || array() === $value ) ? $fallback : $value;
}

/**
 * Read a Site Settings (options page) value.
 *
 * @param string $name     Field name (opt_*).
 * @param mixed  $fallback Value returned when the option is empty.
 * @return mixed
 */
function kvf_option( $name, $fallback = '' ) {
	return kvf_field( $name, 'option', $fallback );
}

/**
 * Normalise an SCF Link field (array with url, title, target) or a plain URL.
 *
 * @param mixed $link Link field value.
 * @return array{url:string,title:string,target:string}|null Null when there is no URL and no title.
 */
function kvf_link_parts( $link ) {
	if ( is_string( $link ) ) {
		$link = array( 'url' => $link );
	}
	if ( ! is_array( $link ) ) {
		return null;
	}

	$parts = array(
		'url'    => isset( $link['url'] ) ? (string) $link['url'] : '',
		'title'  => isset( $link['title'] ) ? (string) $link['title'] : '',
		'target' => isset( $link['target'] ) ? (string) $link['target'] : '',
	);

	return ( '' === $parts['url'] && '' === $parts['title'] ) ? null : $parts;
}

/**
 * Render the clone's "clickable" layer: a link when there is a URL, otherwise a button.
 *
 * The clone's CSS shows the button only when the link's href is "#", so a missing URL
 * renders href="#" and the button, as in the export.
 *
 * @param array $parts Output of kvf_link_parts().
 */
function kvf_clickable( $parts ) {
	$url    = '' !== $parts['url'] ? $parts['url'] : '#';
	$target = '_blank' === $parts['target'] ? ' target="_blank" rel="noopener"' : '';
	?>
	<div class="c-clickable_wrap">
		<a class="c-clickable_link w-inline-block" href="<?php echo esc_url( $url ); ?>"<?php echo $target; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- fixed string. ?>><span class="c-clickable_text u-sr-only"><?php echo esc_html( $parts['title'] ); ?></span></a>
		<button class="c-clickable_button" type="button"><span class="c-clickable_text u-sr-only"><?php echo esc_html( $parts['title'] ); ?></span></button>
	</div>
	<?php
}

/**
 * Webflow variant classes for the button component, keyed by the clone's variant names.
 *
 * @return array{style: array<string,string>, size: array<string,string>}
 */
function kvf_button_variants() {
	return array(
		'style' => array(
			'blue'     => '',
			'red'      => 'w-variant-b93cd53a-3f4b-3721-41dc-192ed0420755',
			'outlined' => 'w-variant-4d7a8619-028d-0ca1-3788-e093d1460b60',
		),
		'size'  => array(
			'main'  => '',
			'thin'  => 'w-variant-0ccc7af7-c84f-7948-e3cb-345e9d92dfee',
			'large' => 'w-variant-0c9da231-5c61-da84-8deb-df38ec309842',
		),
	);
}

/**
 * Render a main button (u-button) from a Link field.
 *
 * @param mixed  $link  Link field value.
 * @param string $style Button style from the clone: blue (default), red or outlined.
 * @param bool   $icon  Whether to show the arrow icon.
 * @param string $size  Layout size: main (default), thin or large.
 */
function kvf_button( $link, $style = 'blue', $icon = true, $size = 'main' ) {
	$parts = kvf_link_parts( $link );
	if ( ! $parts || '' === $parts['title'] ) {
		return;
	}
	$variants    = kvf_button_variants();
	$style       = isset( $variants['style'][ $style ] ) ? $style : 'blue';
	$size        = isset( $variants['size'][ $size ] ) ? $size : 'main';
	$style_class = trim( 'u-button ' . $variants['style'][ $style ] );
	$size_class  = trim( 'u-button_layout ' . $variants['size'][ $size ] );
	?>
	<div class="<?php echo esc_attr( $style_class ); ?>" data-wf--button-main--style="<?php echo esc_attr( $style ); ?>">
		<?php kvf_clickable( $parts ); ?>
		<div class="<?php echo esc_attr( $size_class ); ?>" aria-hidden="true" data-wf--button-layout--size="<?php echo esc_attr( $size ); ?>">
			<div class="u-button_text_wrap"><span class="u-button_text" data-button-animate-chars><?php echo esc_html( $parts['title'] ); ?></span></div>
			<?php if ( $icon ) : ?>
				<div class="u-button_icon"><?php kvf_svg( 'icons/arrow-right' ); ?></div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Render a text button (u-text-button) from a Link field: used in menus and social lists.
 *
 * @param mixed  $link       Link field value.
 * @param string $aria_label Optional accessible name for the wrapper.
 */
function kvf_text_button( $link, $aria_label = '' ) {
	$parts = kvf_link_parts( $link );
	if ( ! $parts || '' === $parts['title'] ) {
		return;
	}
	?>
	<div class="u-text-button" data-wf--button-text-link--text-size="main"<?php echo $aria_label ? ' aria-label="' . esc_attr( $aria_label ) . '"' : ''; ?>>
		<?php kvf_clickable( $parts ); ?>
		<div class="u-text-button_label_wrap" aria-hidden="true"><span class="u-text-button_label" data-button-animate-chars><?php echo esc_html( $parts['title'] ); ?></span></div>
	</div>
	<?php
}

/**
 * Print a theme SVG from assets/images, inline so it can use currentColor.
 *
 * @param string $name  Path below assets/images without the extension, e.g. 'icons/arrow-right'.
 * @param string $css_class Optional class added to the <svg> element.
 */
function kvf_svg( $name, $css_class = '' ) {
	$name = preg_replace( '/[^a-z0-9\/_-]/', '', strtolower( $name ) );
	$file = KVF_DIR . '/assets/images/' . $name . '.svg';
	if ( ! is_readable( $file ) ) {
		return;
	}

	$svg = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme file.
	if ( $css_class ) {
		$svg = preg_replace( '/<svg\b/', '<svg class="' . esc_attr( $css_class ) . '"', $svg, 1 );
	}

	echo wp_kses( $svg, kvf_svg_allowed_html() );
}

/**
 * Tags and attributes allowed in theme SVGs.
 *
 * @return array
 */
function kvf_svg_allowed_html() {
	$common = array(
		'class'           => true,
		'fill'            => true,
		'fill-rule'       => true,
		'clip-rule'       => true,
		'stroke'          => true,
		'stroke-width'    => true,
		'stroke-opacity'  => true,
		'stroke-linecap'  => true,
		'stroke-linejoin' => true,
		'opacity'         => true,
		'transform'       => true,
		'clip-path'       => true,
		'id'              => true,
		'style'           => false,
	);

	return array(
		'svg'      => $common + array(
			'xmlns'       => true,
			'viewbox'     => true,
			'width'       => true,
			'height'      => true,
			'role'        => true,
			'aria-label'  => true,
			'aria-hidden' => true,
			'focusable'   => true,
		),
		'g'        => $common,
		'path'     => $common + array( 'd' => true ),
		'rect'     => $common + array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
			'ry'     => true,
		),
		'circle'   => $common + array(
			'cx' => true,
			'cy' => true,
			'r'  => true,
		),
		'line'     => $common + array(
			'x1' => true,
			'x2' => true,
			'y1' => true,
			'y2' => true,
		),
		'polygon'  => $common + array( 'points' => true ),
		'polyline' => $common + array( 'points' => true ),
		'text'     => $common + array(
			'x'              => true,
			'y'              => true,
			'text-anchor'    => true,
			'font-family'    => true,
			'font-weight'    => true,
			'font-size'      => true,
			'letter-spacing' => true,
		),
		'defs'     => array(),
		'clippath' => array( 'id' => true ),
	);
}

/**
 * Render a Media Library image with responsive srcset.
 *
 * @param int|array $image Attachment ID or SCF image array.
 * @param string    $size  Image size.
 * @param array     $attr  Extra attributes (class, loading, fetchpriority ...).
 */
function kvf_image( $image, $size = 'kvf-1600', $attr = array() ) {
	$id = is_array( $image ) && isset( $image['ID'] ) ? (int) $image['ID'] : (int) $image;
	if ( ! $id ) {
		return;
	}
	echo wp_get_attachment_image( $id, $size, false, $attr );
}

/**
 * Social links from Site Settings, as label and URL pairs.
 *
 * @return array<int, array{title:string,url:string,target:string}>
 */
function kvf_social_links() {
	$labels = array(
		'vimeo'     => __( 'Vimeo', 'kvfilms' ),
		'instagram' => __( 'Instagram', 'kvfilms' ),
		'linkedin'  => __( 'LinkedIn', 'kvfilms' ),
		'youtube'   => __( 'YouTube', 'kvfilms' ),
		'facebook'  => __( 'Facebook', 'kvfilms' ),
		'x'         => __( 'X', 'kvfilms' ),
		'behance'   => __( 'Behance', 'kvfilms' ),
	);

	$links = array();
	foreach ( (array) kvf_option( 'opt_social', array() ) as $row ) {
		if ( empty( $row['url'] ) ) {
			continue;
		}
		$network = isset( $row['network'] ) ? (string) $row['network'] : '';
		$links[] = array(
			'title'  => ! empty( $row['label'] ) ? (string) $row['label'] : ( $labels[ $network ] ?? ucfirst( $network ) ),
			'url'    => (string) $row['url'],
			'target' => '_blank',
		);
	}

	return $links;
}

/**
 * Replace the {year} token in a text with the current year.
 *
 * @param string $text Text from a field.
 * @return string
 */
function kvf_year_token( $text ) {
	return str_replace( '{year}', wp_date( 'Y' ), (string) $text );
}
