<?php
/**
 * Template Name: Home
 *
 * Front page: hero, YouTube + Portfolio tiles, promo band, latest posts.
 *
 * @package sodaandcookies
 */

$sc_page_id = get_queried_object_id();

// One sticky post becomes the "Featured" tile.
$sc_sticky   = get_option( 'sticky_posts' );
$sc_featured = null;
if ( ! empty( $sc_sticky ) ) {
	$sc_featured = new WP_Query(
		array(
			'posts_per_page'      => 1,
			'post__in'            => $sc_sticky,
			'ignore_sticky_posts' => 1,
			'no_found_rows'       => true,
		)
	);
}

$sc_recent = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 2,
		'post__not_in'        => $sc_sticky,
		'ignore_sticky_posts' => 1,
		'no_found_rows'       => true,
	)
);

get_header();

sc_hero(
	array(
		'image_file' => 'header.webp',
		'title'      => 'Purpose&nbsp;Through<br>Creative&nbsp;Distraction',
		'sub'        => 'Hi there, I’m Mike Watford.<br>A Bay Area photographer and video creator for portraits, food, events and product.',
		'extra'      => '<div class="btn-row hero__actions">'
			. '<a class="btn btn--light btn--thin" href="' . esc_url( home_url( '/portfolio/' ) ) . '">View Portfolio</a>'
			. '<a class="hero__link" href="' . esc_url( home_url( '/sessions/' ) ) . '">Book a Session</a>'
			. '</div>',
		'tall'       => true,
		'parallax'   => true,
		'srcset'     => sc_asset( 'header-1200.webp' ) . ' 1200w, ' . sc_asset( 'header.webp' ) . ' 2400w',
	)
);
?>

<?php
// "What I shoot": first four portfolio collections, in the order set on each collection.
$sc_shoots = new WP_Query(
	array(
		'post_type'      => 'portfolio',
		'post_status'    => 'publish',
		'posts_per_page' => 4,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
		'no_found_rows'  => true,
	)
);
if ( $sc_shoots->have_posts() ) :
	?>
	<section class="shoots" aria-labelledby="shoots-title">
		<div class="container shoots__head">
			<h2 id="shoots-title" class="latest__label">What I shoot</h2>
		</div>
		<div class="shoots__grid">
			<?php
			while ( $sc_shoots->have_posts() ) :
				$sc_shoots->the_post();
				?>
				<a class="tile shoots__tile" href="<?php the_permalink(); ?>">
					<?php echo sc_post_img( null, 'sc-tile', array( 'sizes' => '(min-width: 1000px) 25vw, 50vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<h3 class="tile__title"><?php the_title(); ?></h3>
					<span class="shoots__more" aria-hidden="true">View gallery</span>
				</a>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</section>
<?php endif; ?>

<?php
// Promo band (preset / shop drop). Managed from the Home page's custom fields.
$sc_promo_img = sc_field( 'featured_image', $sc_page_id );
$sc_promo_url = sc_field( 'shop_link', $sc_page_id );
if ( $sc_promo_img || sc_field( 'title', $sc_page_id ) ) :
	$sc_promo_img_id = is_numeric( $sc_promo_img ) ? (int) $sc_promo_img : ( is_array( $sc_promo_img ) ? (int) $sc_promo_img['ID'] : attachment_url_to_postid( (string) $sc_promo_img ) );
	?>
	<section class="tile promo">
		<?php
		if ( $sc_promo_img_id ) {
			echo sc_attachment_img( $sc_promo_img_id, 'sc-hero', array( 'class' => 'media__img', 'sizes' => '100vw', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		} elseif ( is_string( $sc_promo_img ) && $sc_promo_img ) {
			echo '<img class="media__img" src="' . esc_url( $sc_promo_img ) . '" alt="" loading="lazy" decoding="async">';
		}
		?>
		<div class="container">
			<div class="promo__body">
				<p class="promo__desc"><?php sc_the_field( 'description', $sc_page_id ); ?></p>
				<h2 class="promo__title"><?php sc_the_field( 'title', $sc_page_id ); ?></h2>
				<?php if ( $sc_promo_url ) : ?>
					<a class="btn btn--light" href="<?php echo esc_url( $sc_promo_url ); ?>"><?php echo esc_html( sc_field( 'shop_cta', $sc_page_id ) ? sc_field( 'shop_cta', $sc_page_id ) : __( 'Learn More', 'sodaandcookies' ) ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="section latest">
	<div class="container">
		<div class="latest__head">
			<h2 class="latest__label">Latest on the blog</h2>
			<a class="btn latest__all" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Browse all Posts</a>
		</div>

		<?php if ( $sc_featured && $sc_featured->have_posts() ) : ?>
			<div class="latest__featured">
				<?php
				while ( $sc_featured->have_posts() ) :
					$sc_featured->the_post();
					?>
					<article class="tile tile--center">
						<?php echo sc_post_img( null, 'sc-hero', array( 'sizes' => '(min-width: 1140px) 1140px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<p class="tile__eyebrow">Featured</p>
						<h3 class="tile__title"><?php the_title(); ?></h3>
						<a class="btn btn--light tile__link" href="<?php the_permalink(); ?>">Keep Reading<span class="screen-reader-text">: <?php the_title(); ?></span></a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>

		<?php if ( $sc_recent->have_posts() ) : ?>
			<div class="tiles tiles--2 tiles--lined latest__grid">
				<?php
				while ( $sc_recent->have_posts() ) :
					$sc_recent->the_post();
					?>
					<article class="tile tile--center">
						<?php echo sc_post_img( null, 'sc-tile', array( 'sizes' => '(min-width: 1140px) 570px, (min-width: 900px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<h3 class="tile__title"><?php the_title(); ?></h3>
						<a class="btn btn--light tile__link" href="<?php the_permalink(); ?>">Keep Reading<span class="screen-reader-text">: <?php the_title(); ?></span></a>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
