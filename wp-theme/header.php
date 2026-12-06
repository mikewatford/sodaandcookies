<?php
/**
 * Site header. One file for every page.
 *
 * Pages with a photo hero use the "dark" nav (transparent, white text,
 * turns solid on scroll). Text pages use the "light" nav via get_header( 'light' ).
 *
 * @package sodaandcookies
 */

$sc_variant = ( isset( $args['variant'] ) && 'light' === $args['variant'] ) ? 'light' : 'dark';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'nav-' . $sc_variant ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'sodaandcookies' ); ?></a>

<nav class="nav" data-nav data-variant="<?php echo esc_attr( $sc_variant ); ?>" aria-label="<?php esc_attr_e( 'Main', 'sodaandcookies' ); ?>">
	<div class="nav__inner">

		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Soda & Cookies, home', 'sodaandcookies' ); ?>">
			<span class="brand__soda">Soda</span><span class="brand__amp">&amp;</span><span class="brand__cookies">Cookies</span>
		</a>

		<button class="nav__toggle" type="button" aria-expanded="false" aria-controls="site-menu" data-nav-toggle>
			<span class="nav__toggle-bars" aria-hidden="true"></span>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'sodaandcookies' ); ?></span>
		</button>

		<div class="nav__menu" id="site-menu">
			<?php
			sc_menu(
				'primary',
				array(
					'Home'  => '/',
					'Blog'  => '/blog/',
					'About' => '/about/',
				),
				'nav__list nav__list--left'
			);
			sc_menu(
				'secondary',
				array(
					'Portfolio' => '/portfolio/',
					'Booking'   => '/sessions/',
					'Contact'   => '/contact/',
				),
				'nav__list nav__list--right'
			);
			?>
		</div>

	</div>
</nav>

<main id="main">
