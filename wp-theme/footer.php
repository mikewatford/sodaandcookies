<?php
/**
 * Site footer.
 *
 * The newsletter signup is gone (it only collected spam). In its place is
 * a short invitation to get in touch.
 *
 * @package sodaandcookies
 */

?>
</main>

<footer class="site-footer">
	<div class="site-footer__inner">

		<a class="site-footer__mark" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo sc_theme_img( 'footer-submark.png', __( 'Soda & Cookies', 'sodaandcookies' ), array( 'width' => 120, 'height' => 120 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</a>

		<nav class="site-footer__links" aria-label="<?php esc_attr_e( 'Footer', 'sodaandcookies' ); ?>">
			<?php
			sc_menu(
				'footer',
				array(
					'Blog'           => '/blog/',
					'Portfolio'      => '/portfolio/',
					'About'          => '/about/',
					'Book a Session' => '/sessions/',
					'Contact'        => '/contact/',
					'Presets'        => '/presets/',
				),
				'site-footer__list'
			);
			?>
			<ul class="site-footer__list">
				<li><a href="https://www.instagram.com/bodegastaples/" rel="me noopener">Instagram</a></li>
				<li><a href="https://www.youtube.com/@soda-cookies" rel="me noopener">YouTube</a></li>
			</ul>
		</nav>

		<div class="site-footer__cta">
			<h2 class="site-footer__heading"><?php esc_html_e( 'Have a project in mind?', 'sodaandcookies' ); ?></h2>
			<p><?php esc_html_e( 'Portraits, food, events and product across the Bay Area.', 'sodaandcookies' ); ?></p>
			<a class="btn btn--light" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get in touch', 'sodaandcookies' ); ?></a>
		</div>

	</div>

	<div class="site-footer__legal">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> SODA &amp; COOKIES. <?php esc_html_e( 'All rights reserved.', 'sodaandcookies' ); ?></p>
		<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy & Disclosure Policy', 'sodaandcookies' ); ?></a>
	</div>
</footer>

<dialog class="lightbox" data-lightbox-dialog aria-label="<?php esc_attr_e( 'Image viewer', 'sodaandcookies' ); ?>">
	<button class="lightbox__close" type="button" data-lightbox-close><span class="screen-reader-text"><?php esc_html_e( 'Close', 'sodaandcookies' ); ?></span></button>
	<button class="lightbox__nav lightbox__nav--prev" type="button" data-lightbox-prev><span class="screen-reader-text"><?php esc_html_e( 'Previous image', 'sodaandcookies' ); ?></span></button>
	<figure class="lightbox__figure">
		<img class="lightbox__img" src="data:," alt="" data-lightbox-img>
		<figcaption class="lightbox__caption" data-lightbox-caption></figcaption>
	</figure>
	<button class="lightbox__nav lightbox__nav--next" type="button" data-lightbox-next><span class="screen-reader-text"><?php esc_html_e( 'Next image', 'sodaandcookies' ); ?></span></button>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
