<?php
/**
 * Default page (privacy policy and other simple pages).
 *
 * @package sodaandcookies
 */

get_header( 'light' );

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'page-intro section' ); ?>>
		<div class="container">
			<h1 class="text-center"><?php the_title(); ?></h1>
			<div class="prose">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

sc_divider();
get_footer();
