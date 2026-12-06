<?php
/**
 * Blog grid card: photo tile with date, title and "Keep Reading".
 *
 * @package sodaandcookies
 */

$sc_index = isset( $args['index'] ) ? (int) $args['index'] : 9;
?>
<article class="tile post-card">
	<?php
	echo sc_post_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		null,
		'sc-tile',
		array(
			'sizes'   => '(min-width: 1140px) 376px, (min-width: 700px) 50vw, 100vw',
			'loading' => $sc_index < 3 ? 'eager' : 'lazy',
		)
	);
	?>
	<div class="post-card__body">
		<p class="post-card__date"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time></p>
		<h2 class="post-card__title"><?php the_title(); ?></h2>
		<a class="btn btn--light btn--small tile__link" href="<?php the_permalink(); ?>">Keep Reading<span class="screen-reader-text">: <?php the_title(); ?></span></a>
	</div>
</article>
