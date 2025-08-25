<?php
/**
 * Template Name: Galeria
 * 
 * 
 */

get_header();
?>
<main class="contenedor seccion">

    <?php
    while (have_posts()):
        the_post();
        the_title('<h1 class="text-center text-primary">', '</h1>');

        //obtener la galeria
        $galeria = get_post_galleries(get_the_ID(), false);

        //obtener los ids en un array
        $galeria_images_id = explode(",", $galeria[0]['ids']);

        ?>

        <ul class="galeria-imagenes">
            <?php
            foreach ($galeria_images_id as $id) {
                $imagen = wp_get_attachment_image_src($id, 'large')[0];
                $imagen_full = wp_get_attachment_image_src($id, 'full')[0];
                ?>
                <li>
                    <a data-lightbox="roadtrip" href="<?php echo $imagen_full ?>">
                        <img src="<?php echo $imagen ?>" alt="">
                    </a>
                </li>
                <?php
            }

            ?>
        </ul>
        <?php


    endwhile;
    ?>

</main>

<?php get_footer()

    ?>