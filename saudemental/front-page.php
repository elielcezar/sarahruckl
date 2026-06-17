<?php
/*
Template Name: Homepage Custom
*/
//the content of page.php and now you can do what you want.
?>

<?php get_header(); ?>

<div class="main">

  <section id="home">
    <img src="<?php the_field('banner'); ?>" alt="" class="desktop">
    <img src="<?php the_field('banner_mobile'); ?>" alt="" class="mobile">
  </section>

  <section id="tratamentos">

    <div class="container">

      <?php
      $loop = new WP_Query(array(
        'post_type' => 'tratamento',
        'posts_per_page' => 50,
      ));
      if ($loop->have_posts()) :
        while ($loop->have_posts()) : $loop->the_post();
      ?>
          <div class="tratamento">
            <div class="content">
              <h2><?php the_title(); ?></h2>
              <p><?php echo get_field('chamada'); ?></p>
              <a href="<?php the_permalink(); ?>" class="btn">Leia mais <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
      <?php endwhile;
      endif;
      wp_reset_postdata();
      ?>

    </div>


  </section>

  <section id="about">
    <div class="container">
      <div class="col-1">
        <img src="<?php echo esc_url(get_field('banner', 863)); ?>" alt="" class="desktop">
        <img src="<?php echo esc_url(get_field('banner_mobile', 863)); ?>" alt="" class="mobile">
      </div>
      <div class="col-2">
        <?php
        $about_page = get_post(863);
        if ($about_page) :
        ?>
          <h2><?php echo esc_html(get_the_title($about_page)); ?></h2>
          <?php echo apply_filters('the_content', $about_page->post_content); ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php
  get_template_part('template-parts/contact');
  get_template_part('template-parts/map');
  ?>


</div>

<?php get_footer(); ?>