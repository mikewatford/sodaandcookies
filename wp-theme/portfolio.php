<?php
/**
 * Template Name: Portfolio
 *
 * Grid of portfolio collections (the "portfolio" post type).
 * The page's featured image is the hero; "sub-heading" and "video_url" are custom fields.
 *
 * @package sodaandcookies
 */

$sc_page_id     = get_queried_object_id();
$sc_collections = new WP_Query(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	)
);

get_header();

$sc_reel = sc_field( 'video_url', $sc_page_id );
sc_hero(
	array(
		'image_id' => get_post_thumbnail_id( $sc_page_id ),
		'title'    => get_the_title( $sc_page_id ),
		'sub'      => (string) sc_field( 'sub-heading', $sc_page_id ),
		'extra'    => $sc_reel ? '<a class="hero__link" href="' . esc_url( $sc_reel ) . '">Cinematographer Reel</a>' : '',
	)
);
?>

<section class="section">
	<div class="container">
		<?php if ( $sc_collections->have_posts() ) : ?>
			<div class="tiles tiles--2 tiles--gap post-grid">
				<?php
				$sc_i = 0;
				while ( $sc_collections->have_posts() ) :
					$sc_collections->the_post();
					?>
					<a class="tile tile--center portfolio-card" href="<?php the_permalink(); ?>">
						<?php
						echo sc_post_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							null,
							'sc-tile',
							array(
								'sizes'   => '(min-width: 1140px) 566px, (min-width: 900px) 50vw, 100vw',
								'loading' => $sc_i++ < 2 ? 'eager' : 'lazy',
							)
						);
						?>
						<h2 class="tile__title"><?php the_title(); ?></h2>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<?php get_template_part( 'parts/empty' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
sc_booking_band();
get_footer();
