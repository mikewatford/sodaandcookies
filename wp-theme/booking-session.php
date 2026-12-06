<?php

/*
Template Name: Booking Session
*/

?>

<?php get_header('light'); ?>

<!-- ARTICLE -->
<article class="pt-10 pt-md-12 base-layer">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-6">
            <h1 class="display-2 mb-4">BOOK A SESSION</h1>
            <a href="https://soda-and-cookies.pixieset.com/booking/portraits">
              <div>Schedule <img src="<?php bloginfo('template_url'); ?>/img/external-arrow.svg" style="width:20px; height:10px;"></div>
            </a>
          </div>

          <div class="col-lg-6">
            <p>
              Glad to have you here and excited for the chance to help you create impressive moments through your portriats. Please explore below for pricing, what to expect and FAQ. <br><br>Please don't hesitate to reach out with any questions or concerns.
            </p>
          </div>
        </div>

        <div class="spacer"></div>
        
        <div class="row justify-content-center">
          <div class="col-lg">
            <h6 class="text-xs text-primary">INVESTMENT</h6>
            <h1 class="display-2 mb-4"> Pricing - $200</h1>
          </div>
        </div>
        
        <div class="row justify-content-center">
          <div class="col-sm" style="padding-top: 20px;">
            <img src="<?php bloginfo('template_url'); ?>/img/booking-photos.jpg" style="height: 350px;">
          </div>
          <div class="col-sm" style="padding-top: 20px;">
            <img src="<?php bloginfo('template_url'); ?>/img/booking-time.jpg" style="height: 350px;">
          </div>
          <div class="col-sm" style="padding-top: 20px;">
            <img src="<?php bloginfo('template_url'); ?>/img/booking-location.jpg" style="height: 350px;">
          </div>
          <div class="col-sm" style="padding-top: 20px;">
            <img src="<?php bloginfo('template_url'); ?>/img/booking-looks.jpg" style="height: 350px;">
          </div>
        </div>
        
        <div class="spacer"></div>

        <div class="row justify-content-center">
          <div class="col-lg-6">
            <h6 class="text-xs text-primary">Process</h6>
            <h1 class="display-2 mb-4">Working Together</h1>
          </div>

          <div class="col-lg-6">
            <p>
              I am excited to work with you and provide a unique, high-quality experience during your photo session. To ensure a successful shoot, please see the following expectations and process:
              <br><br>
              1. Before the photoshoot, we will discuss the desired location, date, and time for the shoot. After these details have been confirmed, a contract outlining all expectations of both parties must be signed along with a 25% deposit to secure your booking. 
              <br><br>
              2. Please arrive at the designated photoshoot location on time - no more than 15 minutes late or a $30 late fee will be charged. If the photoshoot is located outside of a 20-mile radius from San Jose, CA, an additional travel fee ranging from $20-50 will also apply.
              <br><br>
              3. I will provide professional and friendly service throughout our session to make sure that you feel comfortable and that your vision for the photos comes to life! After taking some dope photos of you, the images will be delivered via a personalized Pixieset gallery sent directly an email address you provide. 
            </p>
          </div>
        </div>

        <div class="spacer"></div>

        <section class="pt-7 pt-md-9">
          <div class="event-lg collapse show booking-inc bg-cover" style="background-image:linear-gradient(rgba(0, 0, 0, 0.527),rgba(0, 0, 0, 0.5)) , url(<?php bloginfo('template_url'); ?>/img/photographer-router.jpg); ?>);">
            <div class="bg-black-50">
              <div class="container">
                <div class="row py-10">
                  <div class="col-lg-8 center text-center">
                    <h2 class="mb-3 text-white">Thank you for choosing me as your photographer! <br>I look forward to working with you soon!</h2>
                    <a class="cta-button center" href="https://soda-and-cookies.pixieset.com/booking/portraits" style="display: block;">Book a Session</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        
        <div class="row">
          <div class="col-12">
            <div class="accordion-body">
              <div class="accordion">
              <h1 class="display-2 mb-4">Frequently Asked Questions</h1>
                <hr>
                <div class="container">
                  <div class="label"><?php the_field('faq1-question'); ?></div>
                  <div class="content" style="width:580px;">
                    <?php the_field('faq1-answer'); ?>
                    </div>
                </div><!-- container -->

                <hr>
                <div class="container">
                  <div class="label"><?php the_field('faq2-question'); ?></div>
                  <div class="content" style="width:580px;">
                    <?php the_field('faq2-answer'); ?>
                    </div>
                </div><!-- container -->

                <hr>
                <div class="container">
                  <div class="label"><?php the_field('faq3-question'); ?></div>
                  <div class="content" style="width:580px;">
                    <?php the_field('faq3-answer'); ?> 
                    </div>
                </div><!-- container -->

                <hr>
                <div class="container">
                  <div class="label"><?php the_field('faq4-question'); ?></div>
                    <div class="content" style="width:580px;">
                    <?php the_field('faq4-answer'); ?>
                    </div>
                </div><!-- container -->

                <hr>
                <div class="container">
                  <div class="label"><?php the_field('faq5-question'); ?></div>
                  <div class="content" style="width:580px;">
                    <?php the_field('faq5-answer'); ?>
                    </div>
                </div><!-- container -->

                <hr>
                <div class="container">
                  <div class="label"><?php the_field('faq6-question'); ?></div>
                  <div class="content" style="width:580px;">
                    <?php the_field('faq6-answer'); ?>
                    </div>
                </div><!-- container -->
                <hr>

              </div>
            </div>
          </div>
        </div>


  </div>
</article>

<?php get_footer('sessions'); ?>