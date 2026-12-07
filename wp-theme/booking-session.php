<?php
/**
 * Template Name: Booking Session
 *
 * Sessions page: intro, pricing, process, booking band, FAQ.
 * FAQ comes from custom fields faq1-question / faq1-answer and up.
 *
 * Booking: put the FluentBooking block or shortcode in the page content.
 * When the content is filled, it renders in a #book section and every
 * "Schedule" button scrolls there. Empty content falls back to Pixieset.
 *
 * @package sodaandcookies
 */

get_header( 'light' );

while ( have_posts() ) :
	the_post();

	$sc_has_booking = '' !== trim( get_the_content() );
	$sc_book_url    = $sc_has_booking ? '#book' : 'https://soda-and-cookies.pixieset.com/booking/portraits';
	?>

	<article class="page-intro">
		<div class="container">

			<div class="split">
				<div>
					<h1 class="display">BOOK A SESSION</h1>
					<?php if ( $sc_has_booking ) : ?>
						<a class="btn" href="#book">Schedule</a>
					<?php else : ?>
						<a class="btn external" href="<?php echo esc_url( $sc_book_url ); ?>" rel="noopener">Schedule</a>
					<?php endif; ?>
				</div>
				<p>Glad to have you here and excited for the chance to help you create impressive moments through your portraits. Please explore below for pricing, what to expect and FAQ.<br><br>Please don’t hesitate to reach out with any questions or concerns.</p>
			</div>

			<section class="sessions__price" aria-labelledby="price-title">
				<p class="eyebrow">Investment</p>
				<h2 id="price-title" class="display">Pricing - $200</h2>
				<div class="sessions__strip">
					<?php
					$sc_strip = array(
						'booking-photos.webp'   => '15 photos',
						'booking-time.webp'     => '60 minutes',
						'booking-location.webp' => 'One location',
						'booking-looks.webp'    => 'One look',
					);
					foreach ( $sc_strip as $sc_file => $sc_alt ) {
						echo sc_theme_img( $sc_file, $sc_alt, array( 'sizes' => '(min-width: 1140px) 270px, (min-width: 600px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</section>

			<section class="split sessions__price" aria-labelledby="process-title">
				<div>
					<p class="eyebrow">Process</p>
					<h2 id="process-title" class="display">Working Together</h2>
				</div>
				<div>
					<p>I am excited to work with you and provide a unique, high-quality experience during your photo session. To ensure a successful shoot, please see the following expectations and process:</p>
					<ol class="steps">
						<?php if ( $sc_has_booking ) : ?>
							<li>Pick a date and time in the calendar below. When you book, you’ll agree to the <a href="<?php echo esc_url( home_url( '/session-agreement/' ) ); ?>">session agreement</a> and pay a 25% deposit to hold your spot. A copy of the agreement comes with your confirmation email. Don’t see a time that works? <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Reach out</a> and we’ll find one.</li>
						<?php else : ?>
							<li>Before the photoshoot, we will discuss the desired location, date, and time for the shoot. After these details have been confirmed, a contract outlining all expectations of both parties must be signed along with a 25% deposit to secure your booking.</li>
						<?php endif; ?>
						<li>Please arrive at the designated photoshoot location on time - no more than 15 minutes late or a $30 late fee will be charged. If the photoshoot is located outside of a 20-mile radius from San Jose, CA, an additional travel fee ranging from $20-50 will also apply.</li>
						<li>I will provide professional and friendly service throughout our session to make sure that you feel comfortable and that your vision for the photos comes to life! After taking some dope photos of you, the images will be delivered through a private online gallery sent directly to the email address you provide.</li>
					</ol>
				</div>
			</section>

			<?php if ( $sc_has_booking ) : ?>
				<section id="book" class="sessions__price sessions__book" aria-labelledby="book-title">
					<p class="eyebrow">Schedule</p>
					<h2 id="book-title" class="display">Pick a Time</h2>
					<div class="sessions__calendar">
						<?php the_content(); ?>
					</div>
					<p class="sessions__fallback">Don’t see a time that works? <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Reach out</a> and we’ll find one.</p>
				</section>
			<?php endif; ?>
		</div>
	</article>

	<?php
	sc_booking_band(
		array(
			'heading' => 'Thank you for choosing me as your photographer!<br>I look forward to working with you soon!',
			'text'    => '',
			'url'     => $sc_book_url,
			'image'   => 'photographer-router.webp',
			'center'  => true,
		)
	);
	?>

	<div class="container">
		<?php get_template_part( 'parts/faq' ); ?>
	</div>

	<?php
endwhile;

get_footer();
