<?php
/**
 * Lightweight SEO: meta description, Open Graph, Twitter cards and JSON-LD.
 *
 * Steps aside automatically if a dedicated SEO plugin is active,
 * so nothing gets printed twice.
 *
 * @package sodaandcookies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is an SEO plugin handling this already?
 *
 * @return bool
 */
function sc_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) // Yoast.
		|| defined( 'RANK_MATH_VERSION' )
		|| defined( 'SEOPRESS_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| class_exists( 'The_SEO_Framework\Load' );
}

/**
 * Site-wide defaults. Edit these in one place.
 *
 * @return array
 */
function sc_seo_defaults() {
	return apply_filters(
		'sc_seo_defaults',
		array(
			'description' => __( 'Bay Area photographer Mike Watford. Portraits, food, events and product photography with real light and true skin tones.', 'sodaandcookies' ),
			'image'       => home_url( '/images/og.png' ),
			'twitter'     => '@bodegastaples',
			'person'      => 'Mike Watford',
			'area'        => 'San Francisco Bay Area',
			'locality'    => 'San Jose',
			'region'      => 'CA',
			'same_as'     => array(
				'https://www.instagram.com/bodegastaples/',
				'https://www.youtube.com/@soda-cookies',
			),
		)
	);
}

/**
 * Description for the current view.
 *
 * Order: ACF "seo_description" field, excerpt, ACF "sub-heading", content, site default.
 *
 * @return string
 */
function sc_seo_description() {
	$defaults = sc_seo_defaults();
	$text     = '';

	if ( is_front_page() ) {
		$text = $defaults['description'];
	} elseif ( is_singular() ) {
		$id   = get_queried_object_id();
		$post = get_post( $id );
		$text = (string) sc_field( 'seo_description', $id );
		if ( ! $text && has_excerpt( $id ) ) {
			$text = get_the_excerpt( $id );
		}
		if ( ! $text ) {
			$text = (string) sc_field( 'sub-heading', $id );
		}
		if ( ! $text && $post ) {
			$text = wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $post->post_content ) ) );
		}
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
	} elseif ( is_home() ) {
		$text = __( 'Event recaps, behind-the-shot notes and creative experiments from Bay Area photographer Mike Watford.', 'sodaandcookies' );
	}

	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( ! $text ) {
		$text = $defaults['description'];
	}
	return wp_html_excerpt( $text, 158, '…' );
}

/**
 * Share image for the current view.
 *
 * @return array{url:string,width:int,height:int,alt:string}
 */
function sc_seo_image() {
	$defaults = sc_seo_defaults();
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		$id  = get_post_thumbnail_id( get_queried_object_id() );
		$src = wp_get_attachment_image_src( $id, 'sc-wide' );
		if ( $src ) {
			return array(
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
				'alt'    => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			);
		}
	}
	return array(
		'url'    => $defaults['image'],
		'width'  => 1200,
		'height' => 630,
		'alt'    => get_bloginfo( 'name' ),
	);
}

/**
 * Title separator and front-page title.
 */
add_filter(
	'document_title_separator',
	function () {
		return '|';
	}
);

add_filter(
	'document_title_parts',
	function ( $parts ) {
		if ( is_front_page() ) {
			$parts['tagline'] = __( 'Bay Area Photographer', 'sodaandcookies' );
		}
		return $parts;
	}
);

/**
 * Print meta tags.
 */
function sc_seo_head() {
	if ( sc_seo_plugin_active() ) {
		return;
	}

	$defaults = sc_seo_defaults();
	$desc     = sc_seo_description();
	$image    = sc_seo_image();
	$title    = wp_get_document_title();
	$url      = is_singular() ? get_permalink() : home_url( add_query_arg( array() ) );
	$type     = is_singular( 'post' ) ? 'article' : 'website';

	echo "\n<!-- SEO -->\n";
	printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta name="author" content="%s">' . "\n", esc_attr( $defaults['person'] ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( str_replace( '-', '_', get_bloginfo( 'language' ) ) ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image['url'] ) );
	printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $image['width'] );
	printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $image['height'] );
	if ( $image['alt'] ) {
		printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $image['alt'] ) );
	}
	if ( 'article' === $type ) {
		printf( '<meta property="article:published_time" content="%s">' . "\n", esc_attr( get_the_date( 'c' ) ) );
		printf( '<meta property="article:modified_time" content="%s">' . "\n", esc_attr( get_the_modified_date( 'c' ) ) );
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	printf( '<meta name="twitter:site" content="%s">' . "\n", esc_attr( $defaults['twitter'] ) );

	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}

	sc_seo_schema();
}
add_action( 'wp_head', 'sc_seo_head', 5 );

/**
 * JSON-LD structured data.
 */
function sc_seo_schema() {
	$defaults = sc_seo_defaults();
	$home     = home_url( '/' );
	$person   = array(
		'@type'    => 'Person',
		'@id'      => $home . '#mike',
		'name'     => $defaults['person'],
		'jobTitle' => 'Photographer',
		'url'      => home_url( '/about/' ),
		'sameAs'   => $defaults['same_as'],
	);

	$graph = array(
		array(
			'@type'     => 'WebSite',
			'@id'       => $home . '#website',
			'url'       => $home,
			'name'      => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'publisher' => array( '@id' => $home . '#mike' ),
		),
		$person,
	);

	if ( is_front_page() || is_page( array( 'sessions', 'about', 'contact' ) ) ) {
		$graph[] = array(
			'@type'      => 'ProfessionalService',
			'@id'        => $home . '#business',
			'name'       => wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ),
			'url'        => $home,
			'image'      => $defaults['image'],
			'founder'    => array( '@id' => $home . '#mike' ),
			'areaServed' => $defaults['area'],
			'address'    => array(
				'@type'           => 'PostalAddress',
				'addressLocality' => $defaults['locality'],
				'addressRegion'   => $defaults['region'],
				'addressCountry'  => 'US',
			),
			'knowsAbout' => array( 'Portrait photography', 'Food photography', 'Event photography', 'Product photography' ),
			'sameAs'     => $defaults['same_as'],
		);
	}

	if ( is_singular( 'post' ) ) {
		$image   = sc_seo_image();
		$graph[] = array(
			'@type'            => 'BlogPosting',
			'headline'         => get_the_title(),
			'description'      => sc_seo_description(),
			'datePublished'    => get_the_date( 'c' ),
			'dateModified'     => get_the_modified_date( 'c' ),
			'mainEntityOfPage' => get_permalink(),
			'image'            => $image['url'],
			'author'           => array( '@id' => $home . '#mike' ),
			'publisher'        => array( '@id' => $home . '#mike' ),
		);
	}

	if ( is_singular( 'portfolio' ) || ( is_singular( 'post' ) && sc_gallery_ids() ) ) {
		$images = array();
		foreach ( array_slice( sc_gallery_ids( get_queried_object_id() ), 0, 30 ) as $id ) {
			$src = wp_get_attachment_image_src( $id, 'full' );
			if ( ! $src ) {
				continue;
			}
			$images[] = array(
				'@type'              => 'ImageObject',
				'contentUrl'         => $src[0],
				'width'              => (int) $src[1],
				'height'             => (int) $src[2],
				'caption'            => wp_get_attachment_caption( $id ),
				'creator'            => array( '@id' => $home . '#mike' ),
				'creditText'         => $defaults['person'],
				'copyrightNotice'    => '© ' . $defaults['person'],
			);
		}
		if ( $images ) {
			$graph[] = array(
				'@type'  => 'ImageGallery',
				'name'   => get_the_title(),
				'url'    => get_permalink(),
				'author' => array( '@id' => $home . '#mike' ),
				'image'  => $images,
			);
		}
	}

	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
	) . "</script>\n";
}
