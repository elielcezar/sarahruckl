<?php get_header(); ?>

<div class="main">

  <header>
    <h1><?php the_title(); ?></h1>
  </header>

  <div class="container">
    <section id="content">
      <?php the_content(); ?>
    </section>
  </div>

</div>

<?php get_footer(); ?>