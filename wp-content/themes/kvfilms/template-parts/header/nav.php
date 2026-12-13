<?php
/**
 * Navigation: skip link, mobile menu, desktop bar with logo, menu, marquee, CTA and toggle.
 *
 * Content: menus primary and mobile, opt_header_marquee_text, opt_header_cta, opt_social,
 * labels skip_link, menu_open.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_marquee = (string) kvf_option( 'opt_header_marquee_text' );
$kvf_cta     = kvf_option( 'opt_header_cta' );
?>
<nav class="nav_wrap" data-navigation-status="not-active" aria-label="<?php esc_attr_e( 'Main', 'kvfilms' ); ?>">
	<a href="#main" class="nav_skip_wrap w-inline-block"><p class="nav_skip_text"><?php echo esc_html( kvf_label( 'skip_link', __( 'Skip to main content', 'kvfilms' ) ) ); ?></p></a>

	<div class="nav_mobile_wrap" id="kvf-mobile-menu">
		<div class="nav_mobile_panel"></div>
		<div class="w-layout-blockcontainer nav_mobile_container u-container-full w-container">
			<div class="nav_mobile_layout">
				<?php kvf_menu( 'mobile', 'mobile', 'nav_mobile_list' ); ?>
			</div>
		</div>
		<?php get_template_part( 'template-parts/components/social-links', null, array( 'variant' => 'mobile' ) ); ?>
	</div>

	<div class="w-layout-blockcontainer nav_container u-container-full w-container" page-load-nav-content="">
		<div class="nav_layout">
			<div class="nav_left is-none">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav_logo_wrap w-inline-block" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><?php kvf_logo(); ?></a>
				<?php kvf_menu( 'primary', 'desktop', 'nav_menu_list' ); ?>
			</div>
			<div class="nav_right">
				<?php if ( '' !== trim( $kvf_marquee ) ) : ?>
					<div class="nav_marquee_wrap" aria-hidden="true">
						<div class="nav_marquee_list" data-nav-marquee="">
							<?php for ( $kvf_i = 0; $kvf_i < 4; $kvf_i++ ) : ?>
								<p class="nav_marquee_label" data-nav-marquee-list="">&nbsp;<?php echo esc_html( $kvf_marquee ); ?></p>
							<?php endfor; ?>
						</div>
					</div>
				<?php endif; ?>
				<?php if ( $kvf_cta ) : ?>
					<div class="nav_action"><?php kvf_button( $kvf_cta ); ?></div>
				<?php endif; ?>
				<?php if ( has_nav_menu( 'mobile' ) ) : ?>
					<button type="button" class="nav_toggle_wrap" data-navigation-toggle="toggle" aria-controls="kvf-mobile-menu" aria-expanded="false" aria-label="<?php echo esc_attr( kvf_label( 'menu_open', __( 'Open menu', 'kvfilms' ) ) ); ?>" data-label-open="<?php echo esc_attr( kvf_label( 'menu_open', __( 'Open menu', 'kvfilms' ) ) ); ?>" data-label-close="<?php echo esc_attr( kvf_label( 'menu_close', __( 'Close menu', 'kvfilms' ) ) ); ?>">
						<span class="nav_toggle">
							<span class="nav_toggle_line"></span>
							<span class="nav_toggle_line"></span>
							<span class="nav_toggle_line"></span>
						</span>
					</button>
				<?php endif; ?>
			</div>
		</div>
	</div>
</nav>
