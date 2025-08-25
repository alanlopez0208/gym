<?php

function gym_lista_clases($cantidad = -1)
{
    ?>
    <ul class="lisado-grid">
        <?php
        $args = array(
            'post_type' => 'gym_clases',
            'posts_per_page' => $cantidad,
        );

        $clases = new WP_Query($args);
        while ($clases->have_posts()) {
            $clases->the_post();

            ?>
            <li class="card">
                <?php the_post_thumbnail(); ?>
                <div class="contenido">
                    <a href="<?php the_permalink(); ?>">
                        <h3> <?php the_title(); ?></h3>
                    </a>
                    <p><?php the_field('dias_clase') . "-" . the_field('hora_inicio') . " " . the_field('hora_de_finalizacion'); ?>
                    </p>
                </div>
            </li>

            <?php
        }
        wp_reset_postdata();
        ?>

    </ul>
    <?php
}


function gym_lista_instructores($cantidad = -1)
{
    ?>
    <ul class="lisado-grid">
        <?php
        $args = array(
            'post_type' => 'instructores',
            'posts_per_page' => $cantidad,
        );

        $instructores = new WP_Query($args);
        while ($instructores->have_posts()) {
            $instructores->the_post();

            ?>
            <li class="instructor">
                <?php the_post_thumbnail('large'); ?>
                <div class="contenido">
                    <h3> <?php the_title(); ?></h3>
                    <?php the_content(); ?>
                    <div class="especialidad">
                        <?php
                        $especialidades = get_field('especialidad');
                        foreach ($especialidades as $especialidad) {
                            ?>
                            <span class="etiqueta"><?php echo esc_html($especialidad) ?></span>
                            <?php

                        }

                        ?>



                    </div>

            </li>


            <?php
        }
        wp_reset_postdata();
        ?>

    </ul>
    <?php
}


function gym_lista_testimonios($cantidad = -1)
{
    ?>

    <ul class="lisado-testimoniales swiper-wrapper">
        <?php
        $args = array(
            'post_type' => 'testimoniales',
            'posts_per_page' => $cantidad,
        );

        $instructores = new WP_Query($args);
        while ($instructores->have_posts()) {
            $instructores->the_post();

            ?>
            <li class="testimonial text-center swiper-slide">
                <blockquote>
                    <?php the_content(); ?>
                </blockquote>
                <footer class="testimonail-footer">
                    <?php the_post_thumbnail(); ?>
                    <p>
                        <?php the_title() ?>
                    </p>
                </footer>
            </li>


            <?php
        }
        wp_reset_postdata();
        ?>

    </ul>


    <?php
}
?>