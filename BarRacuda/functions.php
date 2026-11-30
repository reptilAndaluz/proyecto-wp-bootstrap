<?php

//add theme support
add_theme_support( 'post-thumbnails' );
    
    function my_theme_scripts() {
        // Anexar la hoja de estilos principal
        wp_enqueue_style( 'style', get_stylesheet_uri() );
        // Anexar todas las hojas de estilo restantes
        wp_enqueue_style( 'plugins', get_template_directory_uri().'/assets/css/plugins.min.css');
        wp_enqueue_style( 'template', get_template_directory_uri().'/assets/css/template.css');
        wp_enqueue_style( 'bootstrap', get_template_directory_uri().'/assets/css/bootstrap.min.css');
        wp_enqueue_style('dashicons'); // set de iconos de wordpress
        // Anexar los ficheros de JS
        //wp_enqueue_script('masonry');

        wp_register_script( 'plugins-js', get_template_directory_uri().'/assets/js/plugins.min.js', null, null, true );
        wp_enqueue_script( 'plugins-js' );
        
        wp_register_script( 'custom-js', get_template_directory_uri().'/assets/js/custom.min.js', null, null, true);
        wp_enqueue_script( 'custom-js' ); 
        
        wp_register_script( 'jquery-js', get_template_directory_uri().'/assets/js/jquery.min.js', null, null, false);
        wp_enqueue_script( 'jquery-js' ); 
        
        wp_register_script( 'bootstrap-js', get_template_directory_uri().'/assets/js/bootstrap.min.js', null, null, true);
        wp_enqueue_script( 'bootstrap-js' ); 
        
        wp_register_script( 'popper-js', get_template_directory_uri().'/assets/js/popper.min.js', array( 'jquery-js' ), null, true);
        wp_enqueue_script( 'popper-js' ); 
    }
    add_action('wp_enqueue_scripts', 'my_theme_scripts');

    /**
    * Retrieve a page object giving its title
    * @param $title    String  Page title
    * @return $page    object  Page object
    */

    function get_page_object( $title ){

        $args = array(
            'title' => $title,       // Page title
            'post_type' => 'page',   // Only pages type post
            'post_per_page' => 1,    // Only one tupla
            'post-status' => 'publish', // Only the published pages
        );

        $query = new WP_Query( $args );

        if ( !empty($query->post) ) {
            $page = $query->post;
        } else {
            $page = numll;
        }

        return $page;
    }

    /*
    *Limit the excerpt length depending on template
    * @return custom number of words
    */

    function custom_excerpt(){
        if (is_front_page()){
            return 20;
        }

        return 30;

}
    add_filter('excerpt_length', 'custom_excerpt');

    /*
    *  Register the widget area in sidebar
    */

    function my_theme_widget_area(){
        $args = array(
            'name' => 'Sidebar Widget' ,
            'id' => 'sidebar-widget', /* valor del atributo id de la caja que crea wp para el widget*/
            'description' => 'Widget area for the sidebar',
            'before_widget' => '<article class="widget">',
            'after_widget' => '</article>',
        );
        register_sidebar( $args );

    }
    add_action('widgets_init' , 'my_theme_widget_area');
    

    /**
     * Retrieve a list with the blog tags
     * @return $tags_list String Blog tag list
     */

    function get_tags_list($limit = 25){
        $tags_list = '';

        $args = array(
            'number' => $limit,
            'orderBy' => 'count',
            'order' => 'DESC',

        );

        $tags= get_tags($args); //obtenemos todos los tags del blog - Coleccion de objetos tipo tag

        foreach ($tags as $tag){
            $tags_list .= '<li><a href="'.get_tag_link($tag->term_id).'">'. $tag->name .'</a></li>'; // hacer que aparezca el numero de cada tag
        }
        return $tags_list;
    }

    /**
     * Retrieve post nummber of visits
     * @param   $post_id         Integer     Post ID
     * @return  $num_visits      Integer     Post number of visits
    */

    function get_num_visits($post_id){
        $num_visits = 0;

        if( get_post_meta( $post_id, 'num_visits', true ) ){
            $num_visits = get_post_meta( $post_id, 'num_visits', true );
        }

        return $num_visits;
    }

    /**
     * Retrieve post nummber of visits
     * @param   $post_id         Integer     Post ID
    */

    function set_num_visits( $post_id ){
        if( get_post_meta( $post_id, 'num_visits', true ) ){
            $num_visits = get_post_meta( $post_id, 'num_visits', true );
            $num_visits= $num_visits ++;
            update_post_meta($post_id, 'num_visits', $num_visits);
        }else{
            $num_visits = 1;
            add_post_meta($post_id, 'num_visits', $num_visits);
        }
    }