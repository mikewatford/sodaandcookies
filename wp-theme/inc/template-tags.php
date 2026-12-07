<?php
/**
 * Small helpers shared by the templates.
 *
 * @package sodaandcookies
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a custom field. Uses ACF when it's active, plain post meta when it isn't,
 * so the site never white-screens if ACF is switched off.
 *
 * @param string   $name    Field name.
 * @param int|null $post_id Post ID, defaults to the current post.
 * @return mixed
 */
function sc_field( $name, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( function_exists( 'get_field' ) ) {
		return get_field( $name, $post_id );
	}
	return get_post_meta( $post_id, $name, true );
}

/**
 * Echo a custom field as safe HTML.
 *
 * @param string   $name    Field name.
 * @param int|null $post_id Post ID.
 */
function sc_the_field( $name, $post_id = null ) {
	$value = sc_field( $name, $post_id );
	if ( is_string( $value ) ) {
		echo wp_kses_post( $value );
	}
}

/**
 * URL of a file in assets/img.
 *
 * @param string $file File name.
 * @return string
 */
function sc_asset( $file ) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/**
 * <img> tag for a theme image, with width and height so the layout doesn't jump.
 *
 * @param string $file  File in assets/img.
 * @param string $alt   Alt text. Empty string for decorative images.
 * @param array  $attrs Extra attributes (class, loading, sizes, srcset, fetchpriority).
 * @return string
 */
function sc_theme_img( $file, $alt = '', $attrs = array() ) {
	$path = get_template_directory() . '/assets/img/' . $file;
	$size = file_exists( $path ) ? wp_getimagesize( $path ) : false;

	$defaults = array(
		'loading'  => 'lazy',
		'decoding' => 'async',
	);
	if ( $size ) {
		$defaults['width']  = (int) $size[0];
		$defaults['height'] = (int) $size[1];
	}
	$attrs = wp_parse_args( $attrs, $defaults );
	unset( $attrs['alt'] );

	$html = '<img src="' . esc_url( sc_asset( $file ) ) . '" alt="' . esc_attr( $alt ) . '"';
	foreach ( $attrs as $key => $value ) {
		if ( false === $value || null === $value ) {
			continue;
		}
		$html .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
	}
	return $html . '>';
}

/**
 * <img> for an attachment, with srcset and alt text from the Media Library.
 * Falls back to the post title for alt text when the image has none.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Registered image size.
 * @param array  $attrs         Extra attributes.
 * @param string $fallback_alt  Alt to use when the Media Library has none.
 * @return string
 */
function sc_attachment_img( $attachment_id, $size = 'sc-tile', $attrs = array(), $fallback_alt = '' ) {
	if ( ! $attachment_id ) {
		return '';
	}
	$alt = get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
	if ( '' === trim( (string) $alt ) && $fallback_alt ) {
		$attrs['alt'] = $fallback_alt;
	}
	return wp_get_attachment_image( $attachment_id, $size, false, $attrs );
}

/**
 * Featured image for a post, as an <img> that fills a tile.
 *
 * @param int|WP_Post|null $post  Post.
 * @param string           $size  Image size.
 * @param array            $attrs Extra attributes.
 * @return string
 */
function sc_post_img( $post = null, $size = 'sc-tile', $attrs = array() ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$attrs = wp_parse_args( $attrs, array( 'class' => 'media__img' ) );
	return sc_attachment_img( get_post_thumbnail_id( $post ), $size, $attrs, get_the_title( $post ) );
}

/**
 * Attachment IDs from a post's gallery. Reads block galleries first,
 * then classic [gallery] shortcodes.
 *
 * @param int|null $post_id Post ID.
 * @return int[]
 */
function sc_gallery_ids( $post_id = null ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return array();
	}

	$ids = array();

	if ( has_blocks( $post->post_content ) ) {
		$walk = function ( $blocks ) use ( &$walk, &$ids ) {
			foreach ( $blocks as $block ) {
				if ( 'core/gallery' === $block['blockName'] ) {
					// Newer galleries keep each image as an inner block.
					foreach ( $block['innerBlocks'] as $inner ) {
						if ( ! empty( $inner['attrs']['id'] ) ) {
							$ids[] = (int) $inner['attrs']['id'];
						}
					}
					// Older galleries keep an ids attribute.
					if ( ! empty( $block['attrs']['ids'] ) ) {
						$ids = array_merge( $ids, array_map( 'intval', $block['attrs']['ids'] ) );
					}
				} elseif ( ! empty( $block['innerBlocks'] ) ) {
					$walk( $block['innerBlocks'] );
				}
			}
		};
		$walk( parse_blocks( $post->post_content ) );
	}

	if ( ! $ids ) {
		$gallery = get_post_gallery( $post, false );
		if ( ! empty( $gallery['ids'] ) ) {
			$ids = array_map( 'intval', explode( ',', $gallery['ids'] ) );
		}
	}

	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Masonry gallery with lightbox. Works without JavaScript (links open the full image).
 *
 * @param int[]  $ids   Attachment IDs.
 * @param string $label Accessible label for the gallery.
 */
function sc_render_gallery( $ids, $label = '' ) {
	if ( ! $ids ) {
		return;
	}
	$label = $label ? $label : get_the_title();
	echo '<div class="gallery" data-gallery aria-label="' . esc_attr( sprintf( /* translators: %s: post title */ __( '%s gallery', 'sodaandcookies' ), $label ) ) . '">';
	foreach ( $ids as $i => $id ) {
		$full = wp_get_attachment_image_src( $id, 'sc-hero' );
		if ( ! $full ) {
			continue;
		}
		$caption = wp_get_attachment_caption( $id );
		printf(
			'<a class="gallery__item" href="%1$s" data-lightbox%2$s>%3$s</a>',
			esc_url( $full[0] ),
			$caption ? ' data-caption="' . esc_attr( $caption ) . '"' : '',
			sc_attachment_img( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core-escaped.
				$id,
				'sc-tile',
				array(
					'sizes'   => '(min-width: 1140px) 370px, (min-width: 768px) 33vw, 50vw',
					'loading' => $i < 3 ? 'eager' : 'lazy',
				),
				$label
			)
		);
	}
	echo '</div>';
}

/**
 * Post content with galleries removed, since the template renders
 * the gallery itself as a full-width masonry grid.
 *
 * @return string
 */
function sc_content_without_gallery() {
	$strip = function ( $html, $block ) {
		return 'core/gallery' === $block['blockName'] ? '' : $html;
	};
	add_filter( 'render_block', $strip, 10, 2 );
	add_filter( 'post_gallery', 'sc_return_space', 10, 0 );

	$content = apply_filters( 'the_content', get_the_content() ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals -- core hook.

	remove_filter( 'render_block', $strip, 10 );
	remove_filter( 'post_gallery', 'sc_return_space', 10 );

	return $content;
}

/**
 * Short-circuits the classic [gallery] shortcode.
 *
 * @return string
 */
function sc_return_space() {
	return ' ';
}

/**
 * Page hero: full-bleed photo with a dark overlay and centered text.
 *
 * @param array $args {
 *     @type int    $image_id   Attachment ID (wins over $image_file).
 *     @type string $image_file File in assets/img.
 *     @type string $title      Heading text.
 *     @type string $heading    Heading tag. Default h1.
 *     @type string $sub        Subheading (HTML allowed).
 *     @type string $extra      Extra HTML under the subheading.
 *     @type bool   $tall       Full viewport height (home page).
 *     @type bool   $parallax   Subtle scroll parallax (home page only).
 *     @type bool   $overlay    Dark overlay. Default true.
 *     @type string $srcset     Optional srcset for theme images.
 *     @type bool   $search     Show the blog search field under the text.
 * }
 */
function sc_hero( $args ) {
	$args = wp_parse_args(
		$args,
		array(
			'image_id'   => 0,
			'image_file' => '',
			'title'      => '',
			'heading'    => 'h1',
			'sub'        => '',
			'extra'      => '',
			'tall'       => false,
			'parallax'   => false,
			'overlay'    => true,
			'srcset'     => '',
			'search'     => false,
		)
	);

	$classes = array( 'hero' );
	if ( $args['tall'] ) {
		$classes[] = 'hero--tall';
	}
	if ( $args['parallax'] ) {
		$classes[] = 'hero--parallax';
	}
	if ( ! $args['overlay'] ) {
		$classes[] = 'hero--clear';
	}

	$img_attrs = array(
		'class'         => 'hero__img',
		'loading'       => 'eager',
		'fetchpriority' => 'high',
		'sizes'         => '100vw',
		'alt'           => '',
	);
	if ( $args['srcset'] ) {
		$img_attrs['srcset'] = $args['srcset'];
	}

	echo '<header class="' . esc_attr( implode( ' ', $classes ) ) . '">';
	echo '<div class="hero__media">';
	if ( $args['image_id'] ) {
		echo wp_get_attachment_image( $args['image_id'], 'sc-hero', false, $img_attrs );
	} elseif ( $args['image_file'] ) {
		echo sc_theme_img( $args['image_file'], '', $img_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper.
	}
	echo '</div>';

	if ( $args['title'] || $args['sub'] || $args['extra'] || $args['search'] ) {
		echo '<div class="hero__body">';
		if ( $args['title'] ) {
			$tag = in_array( $args['heading'], array( 'h1', 'h2', 'p' ), true ) ? $args['heading'] : 'h1';
			echo '<' . $tag . ' class="hero__title">' . wp_kses_post( $args['title'] ) . '</' . $tag . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- whitelisted tag.
		}
		if ( $args['sub'] ) {
			echo '<p class="hero__sub">' . wp_kses_post( $args['sub'] ) . '</p>';
		}
		if ( $args['extra'] ) {
			echo wp_kses_post( $args['extra'] );
		}
		if ( $args['search'] ) {
			get_template_part( 'parts/search-form' );
		}
		echo '</div>';
	}
	echo '</header>';
}

/**
 * Link list for a menu location, falling back to the links the site
 * shipped with, so the header looks right before menus are set up.
 *
 * @param string $location Menu location.
 * @param array  $fallback Label => URL pairs.
 * @param string $class    List class.
 */
function sc_menu( $location, $fallback, $class = 'nav__list' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	$current = trailingslashit( home_url( add_query_arg( array() ) ) );
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $fallback as $label => $url ) {
		$is_current = trailingslashit( home_url( $url ) ) === $current;
		printf(
			'<li class="menu-item%3$s"><a href="%1$s"%4$s>%2$s</a></li>',
			esc_url( home_url( $url ) ),
			esc_html( $label ),
			$is_current ? ' current-menu-item' : '',
			$is_current ? ' aria-current="page"' : ''
		);
	}
	echo '</ul>';
}

/**
 * The booking band shown above the footer on several pages.
 *
 * @param array $args Optional heading, text, url, label, image.
 */
function sc_booking_band( $args = array() ) {
	get_template_part( 'parts/booking-band', null, $args );
}

/**
 * Small divider used between sections.
 */
function sc_divider() {
	echo '<hr class="divider" aria-hidden="true">';
}

/**
 * Blog pagination: "Older posts · 2 / 5 · Newer posts".
 * Shared by the blog page and search results so they look the same.
 *
 * @param WP_Query $query Query being paginated.
 * @param int      $paged Current page.
 * @param string   $label Accessible label.
 */
function sc_blog_pagination( $query, $paged, $label = '' ) {
	if ( $query->max_num_pages < 2 ) {
		return;
	}
	$label = $label ? $label : __( 'Blog pages', 'sodaandcookies' );
	?>
	<nav class="pagination" aria-label="<?php echo esc_attr( $label ); ?>">
		<div class="pagination__prev"><?php next_posts_link( __( 'Older posts', 'sodaandcookies' ), $query->max_num_pages ); ?></div>
		<div class="pagination__count"><?php echo esc_html( $paged . ' / ' . $query->max_num_pages ); ?></div>
		<div class="pagination__next"><?php previous_posts_link( __( 'Newer posts', 'sodaandcookies' ) ); ?></div>
	</nav>
	<?php
}

/**
 * Search: blog posts only, 12 per page like the blog.
 *
 * @param WP_Query $query Main query.
 */
function sc_search_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', 'post' );
		$query->set( 'posts_per_page', 12 );
		$query->set( 'ignore_sticky_posts', true );
	}
}
add_action( 'pre_get_posts', 'sc_search_query' );
