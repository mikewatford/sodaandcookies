<?php
/**
 * Single portfolio collection: hero, short intro (optional), masonry gallery.
 *
 * To update a collection: set the featured image, add a Gallery block,
 * optionally write a few lines above it, publish.
 *
 * @package sodaandcookies
 */

get_header();

while ( have_posts() ) :
	the_post();

	sc_hero(
		array(
			'image_id' => get_post_thumbnail_id(),
			'title'    => get_the_title(),
			'sub'      => (string) sc_field( 'sub-heading' ),
		)
	);

	$sc_gallery = sc_gallery_ids();
	$sc_intro   = trim( wp_strip_all_tags( sc_content_without_gallery() ) );
	?>

	<section class="section">
		<div class="container">
			<?php if ( $sc_intro ) : ?>
				<div class="prose collection-intro">
					<?php echo sc_content_without_gallery(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>

			<?php sc_render_gallery( $sc_gallery ); ?>
		</div>
	</section>

	<?php
endwhile;

sc_divider();
sc_booking_band();
get_footer();
