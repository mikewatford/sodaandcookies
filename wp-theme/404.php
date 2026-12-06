<?php
/**
 * Not found.
 *
 * @package sodaandcookies
 */

get_header();

sc_hero(
	array(
		'image_file' => '404.webp',
		'title'      => 'Not Found? 🤔',
		'sub'        => 'Interesting…',
	)
);
?>

<section class="section">
	<div class="container text-center">
		<h2>Hmm, well I guess it’s not here.</h2>
		<p><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the start</a></p>
	</div>
</section>

<?php
sc_divider();
get_footer();
