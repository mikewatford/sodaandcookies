<?php
/**
 * Template Name: About
 *
 * Custom fields: heading, sub-heading, lead-heading, lead-content.
 *
 * @package sodaandcookies
 */

get_header();

sc_hero(
	array(
		'image_file' => 'about-me.webp',
		'overlay'    => false,
	)
);

while ( have_posts() ) :
	the_post();
	?>

	<section class="section about">
		<div class="container">
			<div class="split">
				<figure class="about__portrait">
					<?php echo sc_theme_img( 'me.webp', __( 'Mike Watford, photographer, Bay Area', 'sodaandcookies' ), array( 'sizes' => '(min-width: 992px) 375px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</figure>
				<div>
					<h1><?php echo esc_html( sc_field( 'heading' ) ? wp_strip_all_tags( sc_field( 'heading' ) ) : get_the_title() ); ?></h1>
					<?php if ( sc_field( 'sub-heading' ) ) : ?>
						<div class="about__intro"><?php echo wp_kses_post( wpautop( (string) sc_field( 'sub-heading' ) ) ); ?></div>
					<?php endif; ?>
				</div>
			</div>

			<div class="split about__story">
				<figure class="about__story-img">
					<?php echo sc_theme_img( 'about-sc.webp', __( 'Behind the scenes at Soda & Cookies', 'sodaandcookies' ), array( 'sizes' => '(min-width: 992px) 620px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</figure>
				<div>
					<?php if ( sc_field( 'lead-heading' ) ) : ?>
						<p class="lead"><?php sc_the_field( 'lead-heading' ); ?></p>
					<?php endif; ?>
					<?php if ( sc_field( 'lead-content' ) ) : ?>
						<div class="about__text"><?php echo wp_kses_post( wpautop( (string) sc_field( 'lead-content' ) ) ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

sc_divider();
sc_booking_band();
get_footer();
