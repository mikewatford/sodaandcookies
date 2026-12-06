<?php
/**
 * "Ready to work together?" band shown above the footer.
 *
 * @package sodaandcookies
 */

$sc_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'heading' => __( 'Ready to work together?', 'sodaandcookies' ),
		'text'    => __( 'Ready to capture your memories and tell your unique story? Book a session with me today and let’s create something special.', 'sodaandcookies' ),
		'url'     => home_url( '/sessions/' ),
		'label'   => __( 'Book a Session', 'sodaandcookies' ),
		'image'   => 'booking.webp',
		'center'  => false,
	)
);
?>
<section class="band<?php echo $sc_args['center'] ? ' band--center' : ''; ?>">
	<?php echo sc_theme_img( $sc_args['image'], '', array( 'class' => 'band__img', 'sizes' => '100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<div class="band__body">
		<h2 class="band__heading"><?php echo wp_kses_post( $sc_args['heading'] ); ?></h2>
		<?php if ( $sc_args['text'] ) : ?>
			<p class="band__text"><?php echo wp_kses_post( $sc_args['text'] ); ?></p>
		<?php endif; ?>
		<a class="btn btn--light" href="<?php echo esc_url( $sc_args['url'] ); ?>"><?php echo esc_html( $sc_args['label'] ); ?></a>
	</div>
</section>
