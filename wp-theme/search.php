<?php
/**
 * Blog search results. Same hero, grid and pagination as the blog page.
 *
 * @package sodaandcookies
 */

global $wp_query;

$sc_paged = max( 1, (int) get_query_var( 'paged' ) );
$sc_terms = get_search_query();
$sc_found = (int) $wp_query->found_posts;

get_header();

sc_hero(
	array(
		'image_file' => 'blog.webp',
		'title'      => 'The Blog',
		'sub'        => $sc_terms
			? sprintf(
				/* translators: 1: number of posts, 2: search terms */
				_n( '%1$s post for “%2$s”', '%1$s posts for “%2$s”', $sc_found, 'sodaandcookies' ),
				number_format_i18n( $sc_found ),
				esc_html( $sc_terms )
			)
			: 'A collection of sights and experiences',
		'search'     => true,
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

			<?php sc_blog_pagination( $wp_query, $sc_paged, __( 'Search result pages', 'sodaandcookies' ) ); ?>
		<?php else : ?>
			<div class="empty">
				<h2><?php esc_html_e( 'Nothing matched that search', 'sodaandcookies' ); ?></h2>
				<p><?php esc_html_e( 'Try a shorter word, a place, or an event name.', 'sodaandcookies' ); ?></p>
				<p><a class="btn" href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Browse all posts', 'sodaandcookies' ); ?></a></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
