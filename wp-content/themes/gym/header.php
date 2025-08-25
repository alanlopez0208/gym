<!DOCTYPE html>
<html <?php language_attributes() ?>>

<head>
    <meta charset="UTF-8">
    <?php wp_head(); ?>
</head>
<header class="header">
    <div class="contenedor barra-navegacion">
        <div class="logo">
            <a href="<?php echo site_url('/') ?>">
                <img src="<?php echo get_template_directory_uri() ?> /img/logo.svg" alt="Logo de la empresa">
            </a>

        </div>
        <div class="contenedor-menu">
            <?php
            wp_nav_menu(array(
                // theme_location se refiere a los menus que hemos registrado en functions.php
                // en este caso 'menu-principal' es el menu que hemos registrado
                // en functions.php
                'theme_location' => 'menu-principal',
                //Contaier es el contenedor que va a envolver el menu
                // en este caso es un nav, pero puede ser un div o cualquier otro elemento
                'container' => 'nav',
                // class del contenedor que va a envolver el menu
                // en este caso es un nav, pero puede ser un div o cualquier otro elemento
                'container_class' => 'navegacion-principal',
            ));
            ?>
        </div>
    </div>

    <div class="hamburger-menu">
        Menu Hamburgesa
    </div>

    <?php if (is_front_page()) {
        ?>

        <div class="tagline text-center contenedor">
            <h1 class="text-primary">
                <?php the_field('slogan') ?>
            </h1>

            <p>
                <?php the_field('hero_texto') ?>
            </p>
        </div>
    <?php } ?>
</header>