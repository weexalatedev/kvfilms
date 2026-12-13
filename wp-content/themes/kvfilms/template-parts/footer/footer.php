<?php
/**
 * Footer: menu and social columns, title and CTA, newsletter, wordmark and legal lines.
 *
 * Content: menus footer and legal, opt_social, opt_footer_heading, opt_footer_subheading,
 * opt_footer_cta, opt_wordmark, opt_footer_copyright ({year} token), opt_footer_rights.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_heading    = (string) kvf_option( 'opt_footer_heading' );
$kvf_subheading = (string) kvf_option( 'opt_footer_subheading' );
$kvf_cta        = kvf_option( 'opt_footer_cta' );
$kvf_wordmark   = kvf_option( 'opt_wordmark' );
$kvf_copyright  = kvf_year_token( (string) kvf_option( 'opt_footer_copyright' ) );
$kvf_rights     = (string) kvf_option( 'opt_footer_rights' );
?>
<footer class="footer_wrap">
	<div class="w-layout-blockcontainer footer_container u-container-full w-container">
		<div class="footer_layout">
			<div class="footer_top_wrap u-grid-above">
				<ul class="footer_menu_wrap">
					<?php if ( has_nav_menu( 'footer' ) ) : ?>
						<li class="footer_menu_column">
							<?php kvf_menu( 'footer', 'footer', 'footer_menu_list', '<li class="footer_menu_item" aria-hidden="true"></li>' ); ?>
						</li>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/components/social-links', null, array( 'variant' => 'footer' ) ); ?>
				</ul>

				<div class="footer_title_wrap">
					<?php if ( $kvf_heading || $kvf_subheading ) : ?>
						<div class="footer_title">
							<?php if ( $kvf_heading ) : ?>
								<h2 class="footer_heading u-text-style-h4"><?php echo esc_html( $kvf_heading ); ?></h2>
							<?php endif; ?>
							<?php if ( $kvf_subheading ) : ?>
								<p class="footer_subheading u-text-style-large"><?php echo nl2br( esc_html( $kvf_subheading ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( $kvf_cta ) : ?>
						<div class="footer_action"><?php kvf_button( $kvf_cta, 'outlined', false, 'thin' ); ?></div>
					<?php endif; ?>
				</div>

				<?php get_template_part( 'template-parts/footer/newsletter' ); ?>
			</div>

			<div class="footer_bottom_wrap">
				<?php
				if ( $kvf_wordmark ) {
					kvf_image(
						$kvf_wordmark,
						'kvf-1600',
						array(
							'class' => 'footer_bottom_svg',
							'alt'   => get_bloginfo( 'name' ),
						)
					);
				} else {
					kvf_svg( 'brand/kv-wordmark', 'footer_bottom_svg' );
				}
				?>
				<div class="footer_bottom_layout">
					<?php if ( $kvf_copyright ) : ?>
						<p><?php echo esc_html( $kvf_copyright ); ?></p>
					<?php endif; ?>
					<?php if ( $kvf_rights ) : ?>
						<p><?php echo esc_html( $kvf_rights ); ?></p>
					<?php endif; ?>
					<?php
					if ( has_nav_menu( 'legal' ) ) {
						wp_nav_menu(
							array(
								'theme_location'       => 'legal',
								'container'            => 'nav',
								'container_aria_label' => __( 'Legal', 'kvfilms' ),
								'menu_class'           => 'footer_legal_list',
								'depth'                => 1,
								'fallback_cb'          => false,
							)
						);
					}
					?>
				</div>
			</div>
		</div>
	</div>
</footer>
