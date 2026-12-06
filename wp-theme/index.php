<?php
/**
 * Fallback for archives, search results and anything without its own template.
 *
 * @package sodaandcookies
 */

get_header();

if ( is_search() ) {
	/* translators: %s: search terms */
	$sc_title = sprintf( __( 'Results for “%s”', 'sodaandcookies' ), get_search_query() );
} elseif ( is_archive() ) {
	$sc_title = get_the_archive_title();
} else {
	$sc_title = __( 'The Blog', 'sodaandcookies' );
}

sc_hero(
	array(
		'image_file' => 'blog.webp',
		'title'      => esc_html( wp_strip_all_tags( $sc_title ) ),
		'sub'        => is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : __( 'A collection of sights and experiences', 'sodaandcookies' ),
	)
);
?>

<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="tiles tiles--3 tiles--gap post-grid">
				<?php
				$sc_i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part( 'parts/post-card', null, array( 'index' => $sc_i++ ) );
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( 'Newer posts', 'sodaandcookies' ),
					'next_text' => __( 'Older posts', 'sodaandcookies' ),
				)
			);
			?>
		<?php else : ?>
			<?php get_template_part( 'parts/empty' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
