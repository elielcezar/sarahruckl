<?php get_header(); ?>

<div class="main">

  <header>
    <h1><?php the_title(); ?></h1>
  </header>

  <div class="container">
    <section id="content">
      <?php the_content(); ?>
    </section>
    <section id="about">
      <div class="container">
        <div class="col-1">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/img/sarah.jpg" alt="">
        </div>
        <div class="col-2">
          <h2>Saiba quem pode te ajudar</h2>
          <h3>Dra. Sarah Cristina Zanghellini Rückl<br />CRM-PR 22.950<br />RQE 14.431</h3>
          <p>A doutora Sarah Cristina Zanghellini Rückl é medica há 20 anos e atua como psiquiatra há 17 anos. Possui pós-graduação em psicologia clínica pela PUC-PR e doutorado pela Universidade de Heidelberg na Alemanha. Além disso, é especialista em psicoterapia do tipo EMDR (Eyes Movement Desensitization and Reprocessing). </p>
          <p>Atualmente atua como professora da Universidade Federal do Paraná na graduação e pós-graduação em Saúde da Mulher.</p>
        </div>
      </div>
    </section>

    <?php
      get_template_part('template-parts/contact');
      get_template_part('template-parts/map');
    ?>
  </div>

</div>

<?php get_footer(); ?>