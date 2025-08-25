<?php
get_header();

?>

<body>
    <main class="contenedor seccion">
        <ul class="listado-grid">
            <?php
            while (have_posts()) {
                the_post();
                get_template_part('template-parts/blog');
            }


            ?>
        </ul>
        <?php
        //posts_nav_link();
        the_posts_pagination();
        ?>
    </main>

    <?php
    get_footer();
    ?>