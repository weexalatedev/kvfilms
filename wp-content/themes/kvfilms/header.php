<?php
/**
 * Site header: document head, page wrapper, navigation and global overlays.
 *
 * Markup mirrors the clone's .page_wrap > nav, loader, transition, cursor, main order.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="page_wrap">
	<?php
	get_template_part( 'template-parts/header/nav' );

	if ( kvf_show_loader() ) {
		get_template_part( 'template-parts/global/loader' );
	}

	get_template_part( 'template-parts/global/transition' );

	if ( kvf_show_cursor() ) {
		get_template_part( 'template-parts/global/cursor' );
	}
	?>
	<main id="main" class="<?php echo esc_attr( kvf_main_class() ); ?>">
