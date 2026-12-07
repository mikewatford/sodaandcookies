<?php
/**
 * SODA & COOKIES theme setup.
 *
 * @package sodaandcookies
 */

defined( 'ABSPATH' ) || exit;

define( 'SC_VERSION', '3.1.0' );

require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/seo.php';

/**
 * Theme supports, menus and image sizes.
 */
function sc_setup() {
	load_theme_textdomain( 'sodaandcookies', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary'   => __( 'Header, left of logo', 'sodaandcookies' ),
			'secondary' => __( 'Header, right of logo', 'sodaandcookies' ),
			'footer'    => __( 'Footer', 'sodaandcookies' ),
		)
	);

	// Tile and gallery sizes. WordPress builds srcset from these automatically.
	add_image_size( 'sc-tile', 960, 960, false );
	add_image_size( 'sc-wide', 1600, 1600, false );
	add_image_size( 'sc-hero', 2400, 2400, false );
}
add_action( 'after_setup_theme', 'sc_setup' );

/**
 * Max content width for embeds.
 */
function sc_content_width() {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'sc_content_width', 0 );

/**
 * One stylesheet, one deferred script. No frameworks.
 */
function sc_assets() {
	$uri  = get_template_directory_uri();
	$path = get_template_directory();

	wp_enqueue_style( 'sc-main', $uri . '/assets/css/main.css', array(), filemtime( $path . '/assets/css/main.css' ) );

	wp_enqueue_script(
		'sc-main',
		$uri . '/assets/js/main.js',
		array(),
		filemtime( $path . '/assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'sc_assets' );

/**
 * Preload the two fonts used above the fold so text doesn't shift.
 */
function sc_preload_fonts() {
	$fonts = array( 'dm-sans-latin.woff2', 'mulish-light-latin.woff2' );
	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_template_directory_uri() . '/assets/fonts/' . $font )
		);
	}
}
add_action( 'wp_head', 'sc_preload_fonts', 1 );

/**
 * Favicons. Files live in the site root, as before.
 */
function sc_favicons() {
	if ( has_site_icon() ) {
		return; // Site Icon set in the Customizer wins.
	}
	$root = home_url( '/' );
	echo '<link rel="icon" href="' . esc_url( $root . 'favicon.ico' ) . '" sizes="any">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $root . 'favicon-32x32.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $root . 'apple-touch-icon.png' ) . '">' . "\n";
	echo '<link rel="manifest" href="' . esc_url( $root . 'site.webmanifest' ) . '">' . "\n";
	echo '<meta name="theme-color" content="#FDFDFD">' . "\n";
}
add_action( 'wp_head', 'sc_favicons', 2 );

/**
 * Trim front-end weight WordPress adds by default.
 */
function sc_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'sc_cleanup' );

/**
 * Embeds: keep the old default size.
 */
function sc_embed_defaults( $size ) {
	$size['width']  = 720;
	$size['height'] = 405;
	return $size;
}
add_filter( 'embed_defaults', 'sc_embed_defaults' );

/**
 * Security tweaks carried over from the previous theme.
 * Username-only login, and a generic login error message.
 */
remove_filter( 'authenticate', 'wp_authenticate_email_password', 20 );

function sc_login_errors() {
	return __( 'Something is wrong!', 'sodaandcookies' );
}
add_filter( 'login_errors', 'sc_login_errors' );

/**
 * Pattern category for the theme's block patterns (patterns/ folder).
 */
function sc_pattern_category() {
	register_block_pattern_category( 'sodaandcookies', array( 'label' => __( 'Soda & Cookies', 'sodaandcookies' ) ) );
}
add_action( 'init', 'sc_pattern_category' );
