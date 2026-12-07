<?php
/**
 * Template Name: Blog
 *
 * @package sodaandcookies
 */

$sc_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

$sc_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 12,
		'ignore_sticky_posts' => 1,
		'paged'               => $sc_paged,
	)
);

get_header();

sc_hero(
	array(
		'image_file' => 'blog.webp',
		'title'      => 'The Blog',
		'sub'        => 'A collection of sights and experiences',
		'search'     => true,
	)
);
?>

<section class="section">
	<div class="container">
		<?php if ( $sc_posts->have_posts() ) : ?>
			<div class="tiles tiles--3 tiles--gap post-grid">
				<?php
				$sc_i = 0;
				while ( $sc_posts->have_posts() ) :
					$sc_posts->the_post();
					get_template_part( 'parts/post-card', null, array( 'index' => $sc_i++ ) );
				endwhile;
				?>
			</div>

			<?php sc_blog_pagination( $sc_posts, $sc_paged ); ?>

			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<?php get_template_part( 'parts/empty' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
