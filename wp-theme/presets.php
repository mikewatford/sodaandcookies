<?php
/**
 * Template Name: Presets
 *
 * Base Layer preset page. Custom field: preset_url (download link).
 *
 * @package sodaandcookies
 */

get_header( 'light' );

while ( have_posts() ) :
	the_post();
	$sc_download = sc_field( 'preset_url' );
	?>

	<article class="page-intro">
		<div class="container">

			<div class="split">
				<div>
					<p class="eyebrow">Lightroom Preset</p>
					<h1 class="display">Base Layer</h1>
					<?php if ( $sc_download ) : ?>
						<a class="btn" href="<?php echo esc_url( $sc_download ); ?>" download>Download</a>
						<p class="presets__meta" style="margin-top: 15px;">Free for personal and client work. Desktop and mobile Lightroom.</p>
					<?php endif; ?>
				</div>
				<div>
					<p>Using other presets, I found the one-click solution doesn’t always work as advertised. I always found myself doing heavy adjustments before getting to something I enjoyed.</p>
					<p>Along the way my process turned into steps, or layers.</p>
					<p>Base Layer, as the name implies, sets a foundation for your editing process. Apply it as a starting point, then continue with your workflow.</p>
				</div>
			</div>

			<div class="compare" data-compare>
				<?php echo sc_theme_img( 'after.webp', __( 'After applying Base Layer', 'sodaandcookies' ), array( 'sizes' => '(min-width: 1140px) 1140px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="compare__before">
					<?php echo sc_theme_img( 'before.webp', __( 'Before, straight out of camera', 'sodaandcookies' ), array( 'sizes' => '(min-width: 1140px) 1140px, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
				<label class="screen-reader-text" for="compare-range"><?php esc_html_e( 'Drag to compare before and after', 'sodaandcookies' ); ?></label>
				<input class="compare__range" id="compare-range" type="range" min="0" max="100" value="50">
				<span class="compare__handle" aria-hidden="true"></span>
			</div>

			<div class="gallery presets__shots" data-gallery aria-label="<?php esc_attr_e( 'Base Layer examples', 'sodaandcookies' ); ?>">
				<?php
				$sc_shots = array(
					'sneakers-bl.webp' => __( 'Sneakers edited with Base Layer', 'sodaandcookies' ),
					'city-bl.webp'     => __( 'City street edited with Base Layer', 'sodaandcookies' ),
					'flower-bl.webp'   => __( 'Flower edited with Base Layer', 'sodaandcookies' ),
				);
				foreach ( $sc_shots as $sc_file => $sc_alt ) {
					printf(
						'<a class="gallery__item" href="%s" data-lightbox>%s</a>',
						esc_url( sc_asset( $sc_file ) ),
						sc_theme_img( $sc_file, $sc_alt, array( 'sizes' => '(min-width: 768px) 33vw, 50vw' ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					);
				}
				?>
			</div>

			<section class="faq" aria-label="<?php esc_attr_e( 'Setup', 'sodaandcookies' ); ?>">
				<details class="faq__item">
					<summary>Install Instructions</summary>
					<div class="faq__answer">
						<ol class="steps">
							<li>Download the file to your desktop computer (not to your phone).</li>
							<li>Open Lightroom and go to the Presets section.</li>
							<li>Click File &gt; Import Profiles &amp; Presets.</li>
							<li>Select the preset file(s) and click Import.</li>
							<li>Restart Lightroom and your preset(s) will be listed in the Presets section.</li>
						</ol>
					</div>
				</details>
				<details class="faq__item">
					<summary>Mobile Setup</summary>
					<div class="faq__answer">
						<p>How do I get these to work on Lightroom CC Mobile? Install the presets on the desktop version of Lightroom CC first, then they will sync to the Lightroom CC mobile app automatically.</p>
					</div>
				</details>
			</section>

			<p class="presets__note">Presets are not to be shared or resold in any manner.</p>
		</div>
	</article>

	<?php
endwhile;

get_footer();
