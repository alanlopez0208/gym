<?php
/*
 * Template Name: Listado Clases 
 * 
 */
get_header();
?>

<main class="contenedor seccion">
    <?php
    get_template_part('template-parts/pagina');
    ?>
    <?php gym_lista_clases() ?>
</main>

<?php
get_footer();
?>