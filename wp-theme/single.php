<?php
/**
 * Single blog post.
 *
 * Layout: date, title, subheading, featured photo, story, then the post's
 * gallery as a full-width masonry grid, then previous / next tiles.
 *
 * @package sodaandcookies
 */

get_header( 'light' );

while ( have_posts() ) :
	the_post();
	$sc_gallery = sc_gallery_ids();
	?>

	<article <?php post_class( 'page-intro' ); ?>>
		<div class="container">
			<header class="post-head">
				<p class="eyebrow"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time></p>
				<h1 class="display"><?php the_title(); ?></h1>
				<?php if ( sc_field( 'sub-heading' ) ) : ?>
					<p class="post-head__sub"><?php sc_the_field( 'sub-heading' ); ?></p>
				<?php endif; ?>
			</header>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="post-figure">
					<?php
					echo sc_post_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						null,
						'sc-wide',
						array(
							'class'         => '',
							'sizes'         => '(min-width: 1140px) 1140px, 100vw',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
						)
					);
					?>
				</figure>
			<?php endif; ?>

			<div class="prose">
				<?php echo sc_content_without_gallery(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content filters. ?>
			</div>
		</div>

		<?php if ( $sc_gallery ) : ?>
			<section class="section">
				<div class="container">
					<?php sc_render_gallery( $sc_gallery ); ?>
				</div>
			</section>
		<?php endif; ?>
	</article>

	<?php sc_divider(); ?>

	<?php
	$sc_prev = get_previous_post();
	$sc_next = get_next_post();
	?>
	<nav class="section router" aria-label="<?php esc_attr_e( 'More posts', 'sodaandcookies' ); ?>">
		<div class="container tiles tiles--2 tiles--lined">
			<?php if ( $sc_prev ) : ?>
				<a class="tile" href="<?php echo esc_url( get_permalink( $sc_prev ) ); ?>">
					<?php echo sc_post_img( $sc_prev, 'sc-tile', array( 'sizes' => '(min-width: 900px) 570px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="router__eyebrow">Previous Post</span>
					<span class="router__title"><?php echo esc_html( get_the_title( $sc_prev ) ); ?></span>
				</a>
			<?php else : ?>
				<div class="tile">
					<?php echo sc_theme_img( 'router-prev.webp', '', array( 'sizes' => '(min-width: 900px) 570px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="router__eyebrow">First things first</span>
					<span class="router__title">Welcome to the beginning</span>
				</div>
			<?php endif; ?>

			<?php if ( $sc_next ) : ?>
				<a class="tile tile--end" href="<?php echo esc_url( get_permalink( $sc_next ) ); ?>">
					<?php echo sc_post_img( $sc_next, 'sc-tile', array( 'sizes' => '(min-width: 900px) 570px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="router__eyebrow">Next Post</span>
					<span class="router__title"><?php echo esc_html( get_the_title( $sc_next ) ); ?></span>
				</a>
			<?php else : ?>
				<div class="tile tile--end">
					<?php echo sc_theme_img( 'router-next.webp', '', array( 'sizes' => '(min-width: 900px) 570px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="router__eyebrow">Stay Tuned</span>
					<span class="router__title">New stuff coming soon</span>
				</div>
			<?php endif; ?>
		</div>
	</nav>

	<?php
endwhile;

get_footer();
