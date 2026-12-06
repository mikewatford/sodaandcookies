<?php

/*
Template Name: Contact
*/

?>

<?php get_header('light'); ?>

<div class="spacer"></div>

<!-- CONTACT -->
<section class="py-7 py-md-9">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-sm-6">
        <!-- Preheading -->
        <h6 class="text-xs text-primary">
          LET'S CONNECT
        </h6>
        
        <!-- Heading -->
        <h1 class="display-2 mb-4">
          CONTACT
        </h1>
      </div>

      <div class="col-sm-6">
        <p>
          WORK &amp; COLLABORATION<br>
          hello@sodaandcookies.com
        </p>
        <p>SOCIALS</p>
        <a href="https://www.instagram.com/bodegastaples/"><img src="<?php bloginfo('template_url'); ?>/img/ig-contact.png" style="width: 30px; height: 30px;"></a>
        <a href="https://www.youtube.com/@soda-cookies"><img src="<?php bloginfo('template_url'); ?>/img/youtube-contact.png" style="width: 40px; height: 40px;"></a>
      </div>
    </div>

  </div>
</section>

<?php get_template_part( 'inc/divider' ); ?>

<?php get_template_part( 'inc/booking' ); ?>

<?php get_footer(); ?>