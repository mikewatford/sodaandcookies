<?php
/**
 * Template Name: Contact
 *
 * @package sodaandcookies
 */

get_header( 'light' );
?>

<section class="page-intro section">
	<div class="container split">
		<div>
			<p class="eyebrow">Let’s Connect</p>
			<h1 class="display">Contact</h1>
		</div>

		<div>
			<p class="contact__label">Work &amp; Collaboration</p>
			<a class="contact__email" href="mailto:hello@sodaandcookies.com">hello@sodaandcookies.com</a>

			<p class="contact__label">Socials</p>
			<ul class="socials">
				<li><a href="https://www.instagram.com/bodegastaples/" rel="me noopener"><?php echo sc_theme_img( 'ig-contact.png', 'Instagram' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
				<li><a href="https://www.youtube.com/@soda-cookies" rel="me noopener"><?php echo sc_theme_img( 'youtube-contact.png', 'YouTube' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a></li>
			</ul>
		</div>
	</div>
</section>

<?php
sc_divider();
sc_booking_band();
get_footer();
