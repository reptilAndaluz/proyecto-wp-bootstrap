<?php
/**
 * Plugin Name:       Burgos-Recipes
 * Plugin URI:        https://burgorecipes.org/plugins/burgosrecipes
 * Description:       Plugin que crea un custom post type con la estructura para definir las recetas
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Adrian Burgos Tomé
 * Author URI:        https://portfolio.burgoslabs.es
 * License:           GPL v2 o posterior
 * License URI:       https://gnu.org
 * Text Domain:       Burgos-Recipes
 * Domain Path:       /languages
 */


/* segunda patada a los hackers */

defined('ABSPATH') or die('lo siento no tienes lengua para escribir un quijote, y no podras tenerlo JAMAS, a lo mucho, podras acceder a un traductor inteligente que te permita oler la superficie, no puedes ver mi codigo');

class Recipes{
    
    function __construct(){
        //inicializar los shortcodes

    }

    function burgos_execute_actions(){
        //ejecuta acciones

        // Resgistramos el CPT de recetas
        add_action('init', array($this, 'burgos_register_recipes'));
        // crear una metabox

        add_action('add_meta_boxes', array($this, 'burgos_recipes_meta_box'));

    }

    //Funcion de callback para registrar CPT
    function burgos_register_recipes(){
        
        /**
         * nada de caracteres especiales
         * nada de subguiones
         * nada de numeros
         * solo minusculas
         * nombre identificativo
         */

        // Establecer los paneles a usar en el CPT
        $supports = array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'author',
            'comments',
            // 'custom-fields'
        );

        $labels = array( // Establece la nueva taxonomía para el back-end de nuestro custom post type
            'name' =>          _x('Recipes', 'plural'),
            'singular_name' => _x('Recipe', 'singular'),
            'name_admin_bar' =>_x('Recipes', 'admin bar'),
            'menu_name' =>     _x('Recipes', 'admin menu'),
            'add_new' =>       _x('Add new', 'add new'),
            'add_new_item' => __('Add new Recipe'),
            'all_items' => __('All Recipes'),
            'new_item' => __('Add New Recipe'),
            'search_items' => __('Search Recipes'),
            'not_found' => __('No recipes found'),
            'view_item' => __('View Recipe'),
        );

        $args = array(
            'supports'=>  $supports, //Activa los paneles
            'labels'=> $labels, // Cambiamos los labels para el admin area
            'label' => 'Recipes', 
            'rewrite' => array('slug' => 'burgo-recipe'), // Definimos el slug
            'public' => true, // Lo hacemos publico -> accesible a traves de la web
            'has_archive' => true, // Aparecen los CPT en las busquedas
            'hierarchical' => false, // No usar post derivados de este
            'show_in_menu' => true, // Muestra la opcion de recetas en el admin-area
            'menu_position' => 5, // Establecemos el orden
            'menu_icon' => 'dashicons-food', // Establecemos un icono para esa opcion
            'show_in_rest' => true, // Usamos el editor gutëmberg
        );
        register_post_type('burgo-recipe', $args); // Registramos el CPT


        

    }

    //vCrea metabox en todas las pantallas donde deban aparecer
    function burgos_recipes_meta_box($screens){

        //Filtramos todas lass pantallas y nos quedamos solo con aquellas en las que aparezcaa
        $screens = array('burgo-recipe');
        foreach( $screens as $screen){
            //              id atributo             titulo                  callback                                   pantalla contexto    prioridad
            add_meta_box( 'burgos-recipes-metabox', 'Bar Racuda Recipes', array($this, 'burgos_recipes_custom_fields'), $screen, 'advanced', 'default' );
        }
    }

    // Funcion ue dibuja los custom post fields en la metabox

    function burgos_recipes_custom_fields($post ){
        // Establecer un mecanismo de seguridad para evitar inyecciones de código con un campo nonce
        wp_nonce_field( __FILE__, 'burgos-recipes-nonce'); // nombre del script y nombre del campo nonce

        // Harvesting 
        $pax = get_post_meta( $post->ID, 'burgos-recipes-pax', true);

        $time = get_post_meta( $post->ID, 'burgos-recipes-time', true);

        $course = get_post_meta( $post->ID, 'burgos-recipes-course', true);

        $origin = get_post_meta( $post->ID, 'burgos-recipes-origin', true);

        $difficulty = get_post_meta( $post->ID, 'burgos-recipes-difficulty', true);

        $calories = get_post_meta( $post->ID, 'burgos-recipes-calories', true);

        $rating = get_post_meta( $post->ID, 'burgos-recipes-rating', true);


        // $ingredients = get_post_meta( $post->ID, 'burgos-recipes-ingredients', true);

        //Dibujamos los campos con las etiquetas HTML de form

        ?>
            <div class="recipes-metabox">
                <div class="zona-1">
                    <div class="burgos-field">
                        <label for="burgos-recipes-pax">Pax:</label>
                        <input type="number" name="burgos-recipes-pax" id="burgos-recipes-pax" value="<?php echo $pax ?>">
                    </div>
                    <div class="burgos-field">
                        <label for="burgos-recipes-time">Time:</label>
                        <input type="number" name="burgos-recipes-time" id="burgos-recipes-time" value="<?php echo $time ?>">
                    </div>
                    <div class="burgos-field">
                        <label for="burgos-recipes-course">Course:</label>
                        <input type="number" name="burgos-recipes-course" id="burgos-recipes-course" value="<?php echo $course ?>">
                    </div>
                    <div class="burgos-field">
                        <label for="burgos-recipes-origin">origin:</label>
                        <input type="number" name="burgos-recipes-origin" id="burgos-recipes-origin" value="<?php echo $origin ?>">
                    </div>
                    <div class="burgos-field">
                        <label for="burgos-recipes-difficulty">Difficulty:</label>
                        <input type="number" name="burgos-recipes-difficulty" id="burgos-recipes-difficulty" value="<?php echo $difficulty ?>">
                    </div>
                    <div class="burgos-field">
                        <label for="burgos-recipes-calories">Calories:</label>
                        <input type="number" name="burgos-recipes-calories" id="burgos-recipes-calories" value="<?php echo $calories?>">
                    </div>
                    <div class="burgos-field">
                        <label for="burgos-recipes-rating">Rating:</label>
                        <input type="number" name="burgos-recipes-rating" id="burgos-recipes-rating" value="<?php echo $rating ?>">
                    </div>
                </div>
                <div class="zona-2">

                </div>
            </div>

        <?php

    }
}

if(class_exists('Recipes')){
    $recipe = new Recipes();
    $recipe->burgos_execute_actions();
}