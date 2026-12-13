<?php
/**
 * Footer newsletter: heading and a Contact Form 7 form chosen in Site Settings.
 *
 * Content: opt_newsletter_heading, opt_newsletter_form (CF7 form ID). The form's own
 * template (Phase 6) carries the clone's label, field and submit markup. Prints nothing
 * when CF7 is inactive or no form is chosen.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

$kvf_form_id = kvf_option( 'opt_newsletter_form' );
if ( is_object( $kvf_form_id ) && isset( $kvf_form_id->ID ) ) {
	$kvf_form_id = $kvf_form_id->ID;
}
$kvf_form_id = absint( $kvf_form_id );

if ( ! $kvf_form_id || ! shortcode_exists( 'contact-form-7' ) ) {
	return;
}

$kvf_heading = (string) kvf_option( 'opt_newsletter_heading' );
?>
<div class="newsletter_form_wrap">
	<?php if ( $kvf_heading ) : ?>
		<h3 class="newsletter_form_heading u-text-style-h6"><?php echo esc_html( $kvf_heading ); ?></h3>
	<?php endif; ?>
	<div class="newsletter_form_block w-form">
		<?php echo do_shortcode( sprintf( '[contact-form-7 id="%d" html_class="newsletter_form"]', $kvf_form_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Contact Form 7 escapes its own form markup. ?>
	</div>
</div>
