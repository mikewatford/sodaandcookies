<?php get_header(); ?>

<!-- HEADER -->
<header data-jarallax data-speed=".8" style="background-image: url(<?php bloginfo('template_url'); ?>/img/404.jpg);">
  <div class="pt-10 pb-8 pt-md-15 pb-md-13 bg-black-50">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6 text-center">
          <!-- Heading -->
          <h1 class="display-6 fw-bold text-white">Not Found? 🤔</h1>
          <span class="sub-heading">Interesting...</span>
        </div>
      </div>
    </div>
  </div>
</header>

<section class="py-7 py-md-9">
  <div class="container">
    <div class="row g-2">
      <h2>Hmm, well I guess it is not here.</h2>
		  <p><a href="/home">Back to the start</p>
    </div>
  </div>
</section>

<?php get_template_part( 'inc/divider' ); ?>

<?php get_footer(); ?>