<?php
/**
 * Plugin Name: All CPT Plugin
 * Description: This Plugin helps you to display all the product of Post Type with search and filteration of product using ajax in your shortcode.
 * Version:     1.1.0
 * Author:      Munish Developer 7Span
 * Author URI:  www.7span.co.in
 * Text Domain: All Cpt
 * Author URI:  https://developers.elementor.com/
 *

 */

 if( !defined( 'ABSPATH' ) ){
	exit;
 }

 define( 'All_CPT_Plugin', 'MCP' );
 define( 'ALL_CPT_PLUGIN_VERSION' , '1.0.1' );
 define( 'ALL_CPT_PLUGIN_FILE', __FILE__  );
 define( 'ALL_CPT_PLUGIN_BASENAME' , plugin_basename( ALL_CPT_PLUGIN_FILE) );
 define( 'ALL_CPT_PLUGIN_URL', plugin_dir_url( ALL_CPT_PLUGIN_FILE ));
 define( 'ALL_CPT_PLUGIN_DIR', plugin_dir_path( ALL_CPT_PLUGIN_FILE ));
 
/**
 * Plugin Activation Function
 *
 * @return void
 */
 function activate_all_cpt_plugin(){
   //code
 }

 /**
  * Plugin Deactivaton Function
  *
  * @return void
  */
 function deactivate_all_cpt_plugin(){
   //code
 }

 //register call back function for plugin activation
 register_activation_hook( __FILE__ , 'activate_all_cpt_plugin');

 //register call back function for plugin deactivaton
 register_deactivation_hook( __FILE__ , 'deactivate_all_cpt_plugin');

  if( file_exists(ALL_CPT_PLUGIN_DIR.'/includes/all-cpt-function.php')){
    require_once ( ALL_CPT_PLUGIN_DIR. '/includes/all-cpt-function.php' );

  }
  else{
    echo 'All CPT plugin function file is missing';
    wp_die();
  }

  function register_dislay_filter_post_widget( $widgets_manager ) {

    require_once( __DIR__ . '/includes/widgets/display-post-filter.php' );
  
    $widgets_manager->register( new \Elementor_display_post_with_filter() );
  
  }
  add_action( 'elementor/widgets/register', 'register_dislay_filter_post_widget' );

/**
 * This is callback Function which call the Main class of All CPT Plugin when plugin is loaded
 *
 * @return void
 */
function all_cpt_activities_callback(){
   $all_cpt = new WPDocs_All_CPT_Options_Page();
}

add_action( 'plugins_loaded','all_cpt_activities_callback');

add_action('elementor/frontend/widget/before_render', function($widget) {
    // Check if the widget is the one you want to load the style for
    if ('display_post_with_filter' === $widget->get_name()) {
        // Enqueue your custom CSS file
        wp_enqueue_style('widget-cpt-style', plugins_url('/includes/assets/css/widget-cpt-style.css', __FILE__), array(), '1.0.0', 'all');
        wp_enqueue_script('widget-cpt', plugins_url('/includes/assets/js/widget-cpt.js', __FILE__), array('jquery'), '1.0.0', true);
        wp_localize_script('widget-cpt', 'cpt_ajax_user_object', array('ajax_url' => admin_url('admin-ajax.php')));
    }
});
?>