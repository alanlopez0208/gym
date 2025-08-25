<?php
if (!defined('ABSPATH'))
    die();


class Gym_Classes_Widget extends WP_Widget
{

    function __construct()
    {
        parent::__construct(
            'gym_classes_widget', // Base ID
            esc_html__('Gym Classes Widget', 'gym'), // Name
            array('description' => esc_html__('Widget para mostrar las clases del gimnasio', domain: 'gym'), )
        );
    }

    public function widget($args, $instance)
    {
        ?>
        <ul class="clases-sidebar">
            <?php
            $args = array('post_type' => 'gym_clases', 'posts_per_page' => $instance['cantidad']);
            $clases = new WP_Query($args);
            while ($clases->have_posts()) {
                $clases->the_post();
                ?>
                <li>
                    <div class="imagen">
                        <?php the_post_thumbnail('thumbail'); ?>
                    </div>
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

    public function form($instance)
    {
        $cantidad = !empty($instance['cantidad']) ? $instance['cantidad'] : esc_html('¿Cuantas clases deseas mostras?');
        ?>

        <p>
            <label for="<?php echo esc_attr($this->get_field_id('cantidad')) ?>">
                <?php esc_attr_e('¿Cuantas clases deseas mostrar?') ?>

                <input class="widefat" type="number" id="<?php echo esc_attr($this->get_field_id('cantidad')) ?>"
                    name="<?php echo esc_attr($this->get_field_name('cantidad')) ?>"
                    value="<?php echo esc_attr($cantidad) ?>" />

            </label>

        </p>
        <?php

    }

    public function update($new_instance, $old_instance)
    {

        $instance = array();
        $instance['cantidad'] = (!empty($new_instance['cantidad'])) ? sanitize_text_field($new_instance['cantidad']) : '';

        return $instance;
    }


}

function gym_register_widgets()
{
    register_widget('Gym_Classes_Widget');
}


add_action('widgets_init', 'gym_register_widgets');
?>