<?php


//includes
require get_template_directory() . '/includes/widgets.php';
require get_template_directory() . '/includes/queries.php';

function gym_menus()
{
    register_nav_menus(array(
        'menu-principal' => __('Menu Principal', domain: 'gym'),
        'menu-footer' => __('Menu Footer', domain: 'gym'),
    ));
}

function gym_styles()
{
    // Estilos
    wp_enqueue_style('normalize', 'https://necolas.github.io/normalize.css/8.0.1/normalize.css', array(), '1.0.0', 'all');
    wp_enqueue_style('fuentes-google', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap', array(), '1.0', 'all');
    wp_enqueue_style('style', get_stylesheet_uri(), array('normalize', 'fuentes-google'), fileatime(get_stylesheet_directory() . '/style.css'), 'all');
    wp_enqueue_style(
        'swiper-css'
        ,
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        array(),
        '11.2.6',
        'all'
    );
    wp_enqueue_style('ligthboxcss', get_template_directory_uri() . '/css/lightbox.min.css', array(), '2.11.5');

    // Scripts
    wp_enqueue_script('jquery'); // Asegúrate que jQuery esté antes si lo necesitas
    wp_enqueue_script(
        'swiper-js'
        ,
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        array(),
        '11.2.6',
        true
    );
    wp_enqueue_script(
        'ligthboxjs',
        get_template_directory_uri() . '/js/lightbox.min.js',
        array('jquery'),
        '2.11.5',
        true
    );

    wp_enqueue_script(
        'scripts'
        ,
        get_template_directory_uri() . '/js/script.js',
        array('swiper-js'),
        '1.0.1',
        true
    );
}


function gym_setup()
{
    //Imagenes destacadas
    add_theme_support('post-thumbnails');
    //Titulos para SEO
    add_theme_support('title-tag');
}


//Definir zona de widgets
function gym_widgets_init()
{
    register_sidebar(array(
        'name' => __('Sidebar', domain: 'gym'),
        'id' => 'sidebar-1',
        'description' => __('Widgets de la barra lateral', domain: 'gym'),
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3 class="text-center text-primary">',
        'after_title' => '</h3>',
    ));
}


//Crear shortcode para el formulario de contacto
function gym_ubicacion_shortcode()
{
    ?>
    <div class="mapa">

        <?php
        if (is_page('contacto')) {
            the_field('ubi');

        } ?>
    </div>

    <h2 class="text-centter text-primary">Formulario de Contacto</h2>
    <?php
    echo do_shortcode('[contact-form-7 id="109e73c" title="Formulario de contacto 1"]');


}

//Imaegenes dinaimcas como BG
function gym_imagenes_dinamicas()
{
    //Obtener el ID dde la pagina
    $front_id = get_option('page_on_front');

    //Obtener la imagen
    $id_imagen = get_field('imagen_hero', $front_id);



    //Obtener la ruta de la imagen
    //$imagen = wp_get_attachment_image_src($id_imagen, 'full')[0];


    //Crear CSS
    //wp_register_style('custom', false);
    //wp_enqueue_style('custom');

    // $imagen_destacada_css = "
    //     body.home .header {
    //         background-image: url($imagen);
    // ";
    //Inyectar CSS
    //wp_add_inline_style('custom', $imagen_destacada_css);

}

add_action('init', 'gym_menus');
add_action('wp_enqueue_scripts', 'gym_styles');
add_action('after_setup_theme', 'gym_setup');
add_action('widgets_init', 'gym_widgets_init');
add_shortcode('gym_ubicacion', 'gym_ubicacion_shortcode');
add_action('init', 'gym_imagenes_dinamicas');
?>