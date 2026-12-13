<?php
/**
 * Single project (/work/{slug}): hero, synopsis, credits, film, gallery, next project.
 *
 * Port of the Next.js project page (kvfilms/lib/projectPage.ts). Styles in
 * assets/css/templates/single-project.css.
 *
 * Content: title, featured image, excerpt (synopsis), project_category or
 * project_format_label, project_director, project_client, project_year,
 * project_credits (label, value), project_film (oEmbed), project_gallery.
 *
 * @package KVFilms
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$kvf_id       = get_the_ID();
	$kvf_format   = kvf_project_format( $kvf_id );
	$kvf_year     = (string) kvf_field( 'project_year', $kvf_id );
	$kvf_details  = array(
		array(
			'label' => kvf_label( 'format', __( 'Format', 'kvfilms' ) ),
			'value' => $kvf_format,
		),
		array(
			'label' => kvf_label( 'director', __( 'Director', 'kvfilms' ) ),
			'value' => (string) kvf_field( 'project_director', $kvf_id ),
		),
		array(
			'label' => kvf_label( 'client', __( 'Client', 'kvfilms' ) ),
			'value' => (string) kvf_field( 'project_client', $kvf_id ),
		),
		array(
			'label' => kvf_label( 'year', __( 'Year', 'kvfilms' ) ),
			'value' => $kvf_year,
		),
	);
	$kvf_eyebrow  = implode( ' · ', array_filter( array( $kvf_format, $kvf_year ) ) );
	$kvf_synopsis = has_excerpt() ? get_the_excerpt() : '';

	$kvf_credits = array();
	foreach ( (array) kvf_field( 'project_credits', $kvf_id, array() ) as $kvf_row ) {
		if ( ! empty( $kvf_row['label'] ) && ! empty( $kvf_row['value'] ) ) {
			$kvf_credits[] = array(
				'label' => (string) $kvf_row['label'],
				'value' => (string) $kvf_row['value'],
			);
		}
	}
	if ( ! $kvf_credits ) {
		$kvf_credits = $kvf_details;
	}

	$kvf_film = kvf_field( 'project_film', $kvf_id );
	if ( is_string( $kvf_film ) && '' !== $kvf_film && 0 !== strpos( trim( $kvf_film ), '<' ) ) {
		$kvf_film = wp_oembed_get( $kvf_film );
	}

	$kvf_gallery = array_filter( (array) kvf_field( 'project_gallery', $kvf_id, array() ) );
	$kvf_next_id = kvf_next_project_id( $kvf_id );
	?>
	<article id="post-<?php echo esc_attr( (string) $kvf_id ); ?>" <?php post_class(); ?>>
		<section class="project_hero">
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="project_hero_media">
					<?php
					the_post_thumbnail(
						'kvf-2000',
						array(
							'fetchpriority' => 'high',
							'loading'       => 'eager',
						)
					);
					?>
				</div>
			<?php endif; ?>
			<div class="project_content u-container-large">
				<a class="project_back" href="<?php echo esc_url( kvf_work_url() ); ?>"><span aria-hidden="true">&larr;</span> <?php echo esc_html( kvf_label( 'all_work', __( 'All Work', 'kvfilms' ) ) ); ?></a>
				<?php if ( $kvf_eyebrow ) : ?>
					<p class="project_eyebrow"><?php echo esc_html( $kvf_eyebrow ); ?></p>
				<?php endif; ?>
				<?php the_title( '<h1 class="project_title" page-load-title="">', '</h1>' ); ?>
				<?php kvf_label_value_list( $kvf_details, 'project_meta' ); ?>
			</div>
		</section>

		<?php if ( $kvf_synopsis ) : ?>
			<section class="project_section">
				<div class="u-container-large project_two_col">
					<h2 class="project_label"><?php echo esc_html( kvf_label( 'synopsis', __( 'Synopsis', 'kvfilms' ) ) ); ?></h2>
					<div class="project_text"><?php echo wp_kses_post( wpautop( $kvf_synopsis ) ); ?></div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( array_filter( wp_list_pluck( $kvf_credits, 'value' ) ) ) : ?>
			<section class="project_section">
				<div class="u-container-large project_two_col">
					<h2 class="project_label"><?php echo esc_html( kvf_label( 'credits', __( 'Credits', 'kvfilms' ) ) ); ?></h2>
					<?php kvf_label_value_list( $kvf_credits, 'project_credits' ); ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( is_string( $kvf_film ) && '' !== $kvf_film ) : ?>
			<section class="project_section">
				<div class="u-container-large"><div class="project_video"><?php echo $kvf_film; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed HTML from WordPress' allow-listed providers. ?></div></div>
			</section>
		<?php endif; ?>

		<?php if ( $kvf_gallery ) : ?>
			<section class="project_section">
				<div class="u-container-large">
					<div class="project_gallery">
						<?php
						foreach ( $kvf_gallery as $kvf_image ) {
							kvf_image( $kvf_image, 'kvf-1600', array( 'loading' => 'lazy' ) );
						}
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $kvf_next_id ) : ?>
			<section>
				<div class="u-container-large">
					<a class="project_next" href="<?php echo esc_url( get_permalink( $kvf_next_id ) ); ?>">
						<div>
							<p><?php echo esc_html( kvf_label( 'next_project', __( 'Next Project', 'kvfilms' ) ) ); ?></p>
							<p class="project_next_title"><?php echo esc_html( get_the_title( $kvf_next_id ) ); ?></p>
						</div>
						<span class="project_next_arrow" aria-hidden="true">&rarr;</span>
					</a>
				</div>
			</section>
		<?php endif; ?>
	</article>
	<?php
endwhile;

get_footer();
