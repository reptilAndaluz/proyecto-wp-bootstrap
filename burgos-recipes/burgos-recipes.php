<?php
/**
 * Plugin Name:       Nombre de tu Plugin
 * Plugin URI:        https://burgorecipes.org/plugins/burgosrecipes
 * Description:       Plugin que crea un custom post type con la estructura para definir las recetaas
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

defined('') or die('lo siento no tienes lengua para escribir un quijote, y no podras tenerlo JAMAS, a lo mucho, podras acceder a , no puedes ver mi codigo');

class Recipes{
    function __construct(){
        //inicializar los shortcodes

    }

    function execute_actions(){
        //ejecuta acciones
    }
}
if(class_exists('Recipes')){
    $recipe = new Recipes();
    $recipe->execute_actions();
}