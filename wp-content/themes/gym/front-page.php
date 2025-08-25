<?php
get_header();

?>

<body <?php body_class() ?>>
    <section class="bienvendida seccion contenedor text-center">
        <h2 class="text-primary">
            <?php the_field('encabezado') ?>
        </h2>
        <p>
            <?php the_field('texto_bienvenida') ?>
        </p>
    </section>

    <section class="areas">
        <div class="area">
            <?php
            $area_1 = get_field('area_1');
            ?>
            <img src="<?php echo esc_attr($area_1['imagen']['sizes']['medium']) ?>" alt="">
            <p>
                <?php echo esc_html($area_1['texto']) ?>
            </p>
        </div>
        <div class="area">
            <?php
            $area_4 = get_field('area_4');
            ?>
            <img src="<?php echo esc_attr($area_4['imagen']['sizes']['medium']) ?>" alt="">
            <p>
                <?php echo esc_html($area_4['texto']) ?>
            </p>
        </div>
        <div class="area">
            <?php
            $area_4 = get_field('area_4');
            ?>
            <img src="<?php echo esc_attr($area_4['imagen']['sizes']['medium']) ?>" alt="">
            <p>
                <?php echo esc_html($area_4['texto']) ?>
            </p>
        </div>
        <div class="area">
            <?php
            $area_4 = get_field('area_4');
            ?>
            <img src="<?php echo esc_attr($area_4['imagen']['sizes']['medium']) ?>" alt="">
            <p>
                <?php echo esc_html($area_4['texto']) ?>
            </p>
        </div>
    </section>



    <main class="contenedor seccion">
        <h2 class="text-center text-primary">Nuestras clases</h2>
        <?php gym_lista_clases(2); ?>
        <div class="contenedor-boton">
            <a href="<?php echo esc_url(get_permalink(
                21
            )) ?>" class="boton boton-primario">Ir a todas las clases</a>
        </div>
    </main>

    <section class="contenedor seccion">
        <h2 class="text-center text-primary">Nuestros Instructores</h2>
        <p>Instructores profesionales que te ayudan a lograr tus objetivos</p>

        <?php gym_lista_instructores() ?>
    </section>

    <section class="testimoniales">

        <h2 class="text-center text-primary">Testimonailes</h2>
        <div class="contenedor-testimoniales swiper">
            <?php gym_lista_testimonios() ?>
        </div>

    </section>


    <section class="contenedor seccion">
        <h2 class="text-center text-primary">Nuestro Blog</h2>
        <p>Aprende tips de nuestros instructores expertos</p>

        <ul class="listado-grid">
            <?php
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => 3,
            );


            $blog = new WP_Query($args);
            while ($blog->have_posts()) {
                $blog->the_post();

                get_template_part('template-parts/blog');
            }
            wp_reset_postdata();
            ?>
        </ul>
    </section>


    <?php
    get_footer();
    ?>