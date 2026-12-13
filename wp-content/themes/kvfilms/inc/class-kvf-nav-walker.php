<?php
/**
 * Menu walker that prints the clone's menu markup for each menu location.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints flat menus (one level, as in the clone) in one of three markups:
 * desktop header, mobile menu or footer.
 */
class Kvf_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Markup variant: 'desktop', 'mobile' or 'footer'.
	 *
	 * @var string
	 */
	private $variant;

	/**
	 * Set the markup variant.
	 *
	 * @param string $variant 'desktop', 'mobile' or 'footer'.
	 */
	public function __construct( $variant = 'desktop' ) {
		$this->variant = $variant;
	}

	/**
	 * The clone's menus have no sub-menus; nested levels are not printed.
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * See start_lvl().
	 *
	 * @param string   $output Used to append additional content (passed by reference).
	 * @param int      $depth  Depth of menu item.
	 * @param stdClass $args   An object of wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Start one menu item.
	 *
	 * @param string   $output            Used to append additional content (passed by reference).
	 * @param WP_Post  $data_object       Menu item data object.
	 * @param int      $depth             Depth of menu item.
	 * @param stdClass $args              An object of wp_nav_menu() arguments.
	 * @param int      $current_object_id Optional. ID of the current menu item. Default 0.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		if ( $depth > 0 ) {
			return;
		}

		$item    = $data_object;
		$title   = apply_filters( 'the_title', $item->title, $item->ID ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core hook.
		$current = in_array( 'current-menu-item', (array) $item->classes, true );
		$target  = '_blank' === $item->target ? ' target="_blank" rel="noopener"' : '';
		$aria    = $current ? ' aria-current="page"' : '';
		$cls     = $current ? ' w--current' : '';

		switch ( $this->variant ) {
			case 'mobile':
				$output .= sprintf(
					'<li class="nav_mobile_list_item" data-navigation-item=""><a class="nav_mobile_link w-inline-block%1$s" href="%2$s"%3$s%4$s><div class="nav_mobile_link_layout"><span class="nav_mobile_link_label">%5$s</span></div></a>',
					esc_attr( $cls ),
					esc_url( $item->url ),
					$aria,
					$target,
					esc_html( $title )
				);
				break;

			case 'footer':
				ob_start();
				kvf_text_button(
					array(
						'url'    => $item->url,
						'title'  => $title,
						'target' => $item->target,
					),
					$title
				);
				$output .= '<li class="footer_menu_item">' . ob_get_clean();
				break;

			default:
				$output .= sprintf(
					'<li class="nav_menu_item"><a class="nav_menu_link w-inline-block%1$s" href="%2$s"%3$s%4$s><span class="nav_menu_link_label">%5$s</span></a>',
					esc_attr( $cls ),
					esc_url( $item->url ),
					$aria,
					$target,
					esc_html( $title )
				);
		}
	}

	/**
	 * End one menu item.
	 *
	 * @param string   $output      Used to append additional content (passed by reference).
	 * @param WP_Post  $data_object Menu item data object.
	 * @param int      $depth       Depth of menu item.
	 * @param stdClass $args        An object of wp_nav_menu() arguments.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( 0 === $depth ) {
			$output .= '</li>';
		}
	}
}
