<?php

/**
 * Class for registering a new settings page under Settings.
 */

 class WPDocs_All_CPT_Options_Page{


    /**
     * Construct of the declared class
     */

    public function __construct() {

        //This action is used to Crete a menu Page
		add_action( 'admin_menu', array( $this, 'wpdocs_register_all_cpt_menu_page' ));
        
        //This action is used to enqueue Script and stylesheet to backend
        add_action('admin_enqueue_scripts', array( $this, "all_cpt_plugin_admin_scripts"), 20);
        
        //This action is used to enqueue Script and stylesheet in the Frontend
        add_action('wp_enqueue_scripts', array( $this, "all_cpt_plugin_user_scripts"), 20);

        // This action is used to run the ajax function to generate shortcode
        add_action('wp_ajax_generate_shortcode_for_post', array($this, 'generate_shortcode_for_post_callback'));
        add_action('wp_ajax_nopriv_generate_shortcode_for_post', array($this, 'generate_shortcode_for_post_callback'));
        
        // This shortcode is used to add shortcode
        add_shortcode('grid_product_slider', array( $this, 'grid_product_slider_callback'));
        
        add_action('wp_ajax_load_posts_by_ajax', array($this, 'load_posts_by_ajax_callback'));
        add_action('wp_ajax_nopriv_load_posts_by_ajax', array($this, 'load_posts_by_ajax_callback'));

        // This Action is used to fetch the parent catgeory of post_type using Ajax
        add_action('wp_ajax_get_categories_for_post_type', array($this, 'get_categories_for_post_type_callback'));
        add_action('wp_ajax_get_child_categories', array($this, 'get_child_categories_callback'));

        // This Action is used to filter the data using Ajax
        add_action('wp_ajax_nopriv_filter_grid_data', array($this, 'filter_grid_data_callback'));
        add_action('wp_ajax_filter_grid_data', array($this, 'filter_grid_data_callback'));

        add_action('wp_ajax_nopriv_MCP_fetch_custom_meta_field', array($this, 'MCP_fetch_custom_meta_field_callback'));
        add_action('wp_ajax_MCP_fetch_custom_meta_field', array($this, 'MCP_fetch_custom_meta_field_callback'));
	}


    /**
     * functon is used to create a Menu Page 
     */

    public function wpdocs_register_all_cpt_menu_page(){
        add_menu_page(  
            __( 'All CPT Options', 'textdomain' ),
            'ALL CPT',
            'manage_options',
            'all_cpt_option_page',
            array( $this, 'all_cpt_option_page'),
           'dashicons-products',
            99,
        );
    }

    /**
     * This is callback Function of Menu Page to print Filter Form
     */ 

    public function all_cpt_option_page(){
        $cpt_post_array = get_post_types();
        $excluded_post_types = array('acf-field', 'acf-field-group', 'attachment', 'page', 'style', 'font','wp_post_global','wp_navigation','wp_font_family','wp_global_styles', 'wp_font_face');
        if( file_exists(ALL_CPT_PLUGIN_DIR.'includes/all_cpt_filter_form.php')){
            require_once( ALL_CPT_PLUGIN_DIR.'includes/all_cpt_filter_form.php');
        }
        else{
            echo " all_cpt_filter_form File not found";
            die();
        }

        display_filter_form();
        //MCP_fetch_custom_meta_field_callback();
        //display_cpt();
    }


    /**
     * This function is Used to display the data of the post after the filtertion
     *
     * @return void
     */

    public function cpt_view_post(){
        if(file_exists(ALL_CPT_PLUGIN_DIR.'/includes/cpt_view_plugin.php')){
            require_once(ALL_CPT_PLUGIN_DIR.'/includes/cpt_view_plugin.php');
        }
        else{
            echo "view File is Missing";
        }
    }


    /**
     * This function is used to enqueue script and stylesheet of the plugin at admin site
     *
     * @return void
     */

    public function all_cpt_plugin_admin_scripts(){
        global $pagenow;

        if ($pagenow == 'admin.php' && isset($_GET['page']) && $_GET['page'] == 'all_cpt_option_page') {
            
            // Enqueue StyleSheet
           wp_enqueue_style('all_cpt_plugin_style', plugin_dir_url( __FILE__ ) .'assets/css/admin_style.css', time(), true);

            // Enqueue Script
            wp_enqueue_script('jquery', 'https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js', array('jquery'), null, true);
            wp_enqueue_script('validate', 'https://cdnjs.cloudflare.com/ajax/libs/validate-js/2.0.1/validate.js', array('jquery'), null, true);
            wp_enqueue_script('validate-min', 'https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js', array('jquery'), null, true);
            wp_enqueue_script('all_cpt_js', plugin_dir_url( __FILE__ ) .'assets/js/all_cpt_js.js', array('jquery'), null, true);
            wp_localize_script('all_cpt_js', 'cpt_ajax_object', array('ajax_url' => admin_url('admin-ajax.php')));
        }
        
    }


    /**
     * This function will enqueue the script and stylesheet on the frontend site
     *
     * @return void
     */

    public function all_cpt_plugin_user_scripts($hook){
        // Enqueue Script
        wp_enqueue_script('user-validate-min', 'https://cdn.jsdelivr.net/jquery.validation/1.16.0/jquery.validate.min.js', array('jquery'), null, true);
        // Enqueue Style
        if ( has_shortcode( get_post()->post_content, 'grid_product_slider' ) ) {
            wp_enqueue_style('grid-slider-shortcode-style', plugin_dir_url( __FILE__ ).'assets/css/user_style.css', true);
            wp_enqueue_script('all_cpt_user_js', plugin_dir_url( __FILE__ ) .'assets/js/all_cpt_user_js.js', array('jquery'), null, false);
            wp_localize_script('all_cpt_user_js', 'cpt_ajax_user_object', array('ajax_url' => admin_url('admin-ajax.php')));
        }
    }


    /**
     * This is callback Function to generate the shortcode for Admin
     *
     * @return void
     */
    public function generate_shortcode_for_post_callback() {
        if(isset($_POST)){
            
            $post_type = isset($_POST['post_type']) ? sanitize_text_field($_POST['post_type']) : 'post';
            $posts_per_page = isset($_POST['posts_per_page']) ? intval($_POST['posts_per_page']) : 10;
            $product_title = isset($_POST['product_title']) ? sanitize_text_field($_POST['product_title']) : 'true';
            $featured_image = isset($_POST['featured_image']) ? sanitize_text_field($_POST['featured_image']) : 'true';
            $publish_date = isset($_POST['publish_date']) ? sanitize_text_field($_POST['publish_date']) : 'true';
            $product_category = isset($_POST['product_category']) ? sanitize_text_field($_POST['product_category']) : 'true';
            $product_tag = isset($_POST['product_tag']) ? sanitize_text_field($_POST['product_tag']) : 'true';
            $product_excerpt = isset($_POST['product_excerpt']) ? sanitize_text_field($_POST['product_excerpt']) : 'true';
            $author = isset($_POST['product_author']) ? sanitize_text_field($_POST['product_author']) : 'true';
            $orderBy = isset($_POST['product_orderby']) ? sanitize_text_field($_POST['product_orderby']) : 'date';
            $order = isset($_POST['product_order']) ? sanitize_text_field($_POST['product_order']) : 'date';
            $primary_color =  isset($_POST['primary_color']) ? sanitize_text_field($_POST['primary_color']) : '#007';
            $secondary_color = isset($_POST['secondary_color']) ? sanitize_text_field($_POST['secondary_color']) : '003';
            $pagination_method = isset($_POST['pagination_type']) ? sanitize_text_field($_POST['pagination_type']) : 'ajax';

            $shortcodeParameter ='';
            if( !empty($orderBy)):
                $shortcodeParameter .= 'orderby="'.$orderBy.'" ';
            endif;
            if( !empty($order)):
                $shortcodeParameter .= 'order="'.$order.'" ';
            endif;
            if( $product_title == 'true'):
                $shortcodeParameter .=  'product_title="'.$product_title.'" ';
            endif;
            if( $featured_image == 'true'):
                $shortcodeParameter .=  'featured_image="'.$featured_image.'" ';
            endif;
            if( $publish_date == 'true'):
                $shortcodeParameter .=   'publish_date="'.$publish_date.'" ';
            endif;
            if( $product_category == 'true'):
                $shortcodeParameter .=   'category="'.$product_category.'" ';
            endif;
            if( $product_tag == 'true'):
                $shortcodeParameter .=    'tag="'.$product_tag.'" ';
            endif;
            if( $product_excerpt == 'true'):
                $shortcodeParameter .=  'excerpt="'.$product_excerpt.'" ';
            endif;
            if( $author == 'true'):
                $shortcodeParameter .=  'author="'.$author.'" ';
            endif;
            if(!empty($pagination_method)):
                $shortcodeParameter .= 'pagination="'.$pagination_method.'" ';
            endif;
            
            $shortcodeParameter .= 'primary_color = "'.$primary_color.'" ';
            $shortcodeParameter .=  'secondary_color="'.$secondary_color.'" ';

            $shortcode_name = "[grid_product_slider post_type='".$post_type."' posts_per_page='".$posts_per_page."' ".$shortcodeParameter."]";

            $array_result = array(
                'success' => true, // Indicate success
                'name' => $shortcode_name,  
            );

            header('Content-Type: application/json');
            echo json_encode($array_result);
            die();
        }   
    }

    /**
     * This function will return all the catgeory of particular post_type
     *
     * @param [type] $postType
     * @return void
     */
    function get_categories_for_post_type_callback($postType) {
        $parent_category = get_object_taxonomies($postType);

		foreach ($parent_category as $string) {
            if (strpos($string, 'cat') !== false) {
                if (strpos($string, 'category') !== false) {
                    $category_name = $string ;
                }
                else{
                    $category_name = $string ;
                }
            }
        }
        $categories = get_terms(array(
            'taxonomy' => $category_name,
            'post_type' => $postType,
            'parent' => 0,
            'hide_empty' => false
        ));
        $response = array();
        foreach ($categories as $category) {
            $response[] = array(
                'name' => $category->name,    
                'slug' => $category->slug     
            );
        }
        
        return $response;
    } 

    /**
     * This Function will return all the tags of a paticlar post_type
     *
     * @param [type] $postType
     * @return void
     */
    function get_tags_for_post_type_callback($postType) {
        $parent_tag = get_object_taxonomies($postType);
        foreach ($parent_tag as $value) {
            if (strpos($value, 'tag') !== false) {
                $tag_name =  $value; // Output: product_tag
                break;
            }
        }
        $tags = get_terms(array(
            'taxonomy' => $tag_name,
            'post_type' => $postType,
            'parent' => 0,
            'hide_empty' => false
        ));
        $response = array();
        foreach ($tags as $tag) {
            $response[] = array(
                'name' => $tag->name,    
                'slug' => $tag->slug     
            );
        }
        
        return $response;
    } 

    /**
     * This function will print the first 10 words of post_excerpt
     *
     * @param [type] $s
     * @return void
     */
    public function print_first_10_words($s) {
        $words = explode(' ', $s);
        if (count($words) > 10) {
            $first_10_words = array_slice($words, 0, 10);
            echo implode(' ', $first_10_words).'...';
        } else {
            echo $s;
        }
    }
    

    /**
     * Function to Add shortcode for post
     *
     * @param [type] $atts
     * @return void
     */
    public function grid_product_slider_callback($atts) {
        ob_clean();
        
        $atts = shortcode_atts(array(
            'post_type'                 => '',
            'posts_per_page'            => '',
            'orderby'                   => '',
            'order'                     => '',
            'product_title'             => '',
            'featured_image'            => '',
            'publish_date'              => '',
            'category'                  => '',
            'tag'                       => '',
            'excerpt'                   => '',
            'author'                    => '',
            'primary_color'             => '',
            'secondary_color'           => '',
            'pagination'         => '',
        ), $atts);
        
        set_query_var('grid_slider_atts', $atts);
        ob_start();
       
        $atts = get_query_var('grid_slider_atts', array());
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $post_type = isset($atts['post_type']) ? $atts['post_type'] : 'post';
        $posts_per_page = isset($atts['posts_per_page']) ? $atts['posts_per_page'] : 8;
        $product_title = isset($atts['product_title']) && $atts['product_title'] !== '' ? $atts['product_title'] : 'true';
        $featured_image = isset($atts['featured_image']) && $atts['featured_image'] !== '' ? $atts['featured_image'] : 'true';
        $publish_date = isset($atts['publish_date']) && $atts['publish_date'] !== '' ? $atts['publish_date'] : '';
        $show_category =  isset($atts['category']) && $atts['category'] !== '' ? $atts['category'] : '';
        $show_tag =  isset($atts['tag']) && $atts['tag'] !== '' ? $atts['tag'] : '';
        $excerpt =  isset($atts['excerpt']) && $atts['excerpt'] !== '' ? $atts['excerpt'] : '';
        $author = isset($atts['author']) && $atts['author'] !== '' ? $atts['author'] : '';
        $orderBy =  isset($atts['orderby']) && $atts['orderby'] !== '' ? $atts['orderby'] : 'date';
        $order = isset($atts['order']) && $atts['order'] !== '' ? $atts['order'] : 'DESC';
        $primary_color = isset($atts['primary_color']) && $atts['primary_color'] !== '' ? $atts['primary_color'] : '';
        $secondary_color =  isset($atts['secondary_color']) && $atts['secondary_color'] !== '' ? $atts['secondary_color'] : '';
        $pagination_method = isset($atts['pagination']) && $atts['pagination'] !== '' ? $atts['pagination'] : '';

        $args = array(
            'post_type' => $post_type,
            'orderby'   => $orderBy,
            'order'     => $order,
            'posts_per_page' => $posts_per_page,
            'paged' => $paged,
        );
        $query = new WP_Query($args);
        $total_post = $query->found_posts;
        ?>
        <div class= "<?php echo All_CPT_Plugin;?>_search-form">
            <form>
                <input type="text" name="product-search-form" id="product-search-form" placeholder="Search Your product">
            </form>
        </div>
        <div class= "<?php echo All_CPT_Plugin;?>_section grid-post-slider" data-atts='<?php echo json_encode($atts); ?>'>
            <div class= "<?php echo All_CPT_Plugin;?>_col-left">
                <?php 
                $this->MCP_product_display( $query, $post_type, $product_title, $featured_image, $publish_date, $show_category, $show_tag, $excerpt, $author, $primary_color, $secondary_color,'F j Y','' );
                
                if($pagination_method == 'loadmore' && $total_post>$posts_per_page):
                    echo '<div class= "'.All_CPT_Plugin.'_load_more_post"><span>Load More</span></div>';
                else:
                    echo '<div class= "'.All_CPT_Plugin.'_pagination">';
                    echo paginate_links(array(
                        'format' => '?paged=%#%',
                        'current' => max(1, $paged),
                        'total' => $query->max_num_pages,


                        'prev_text' => __('Previous'),
                        'next_text' => __('Next'),
                    ));
                    echo '</div>';
                endif;
                ?>  
            </div>
            <?php  $this->filter_form($post_type,$primary_color, $secondary_color);?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * This function is a call back function to do filtration on product List
     *./
     * @return void
     */
    public function filter_grid_data_callback() {
       
        $category = isset($_POST['category_name']) ? $_POST['category_name'] : '';
        $paged = isset($_POST['paged']) ? intval($_POST['paged']) : 1;
        $searchValue = isset($_POST['search']) ?  sanitize_text_field($_POST['search']) : '';
        $post_type = isset($_POST['atts']['post_type']) ? $_POST['atts']['post_type'] : '';
        $posts_per_page = isset($_POST['atts']['posts_per_page']) ? $_POST['atts']['posts_per_page'] : '';
        $orderby = isset($_POST['atts']['orderby']) ? $_POST['atts']['orderby'] : '';
        $order = isset($_POST['atts']['order']) ? $_POST['atts']['order'] : '';
        $product_title = isset($_POST['atts']['product_title']) ? $_POST['atts']['product_title'] : '';
        $featured_image = isset($_POST['atts']['featured_image']) ? $_POST['atts']['featured_image'] : '';
        $publish_date = isset($_POST['atts']['publish_date']) ? $_POST['atts']['publish_date'] : '';
        $show_category = isset($_POST['atts']['category']) ? $_POST['atts']['category'] : '';
        $show_tag = isset($_POST['atts']['tag']) ? $_POST['atts']['tag'] : '';
        $excerpt = isset($_POST['atts']['excerpt']) ? $_POST['atts']['excerpt'] : '';
        $author = isset($_POST['atts']['author']) ? $_POST['atts']['author'] : '';
        $date_format = isset($_POST['atts']['date_format']) ? $_POST['atts']['date_format'] : 'F j, Y';
        $primary_color = isset($_POST['atts']['primary_color']) ? $_POST['atts']['primary_color'] : '';
        $secondary_color =  isset($_POST['atts']['secondary_color']) ? $_POST['atts']['secondary_color'] : '';
        $pagination_method = isset($_POST['atts']['pagination']) ? $_POST['atts']['pagination'] : '';
        $template_id = isset($_POST['atts']['template']) ? $_POST['atts']['template'] : '';
        $loadmore_button_text = isset($_POST['atts']['loadmore_button_text']) ? $_POST['atts']['loadmore_button_text'] : 'Load More';
        $loadmore_button_icon = isset($_POST['atts']['loadmore_button_icon']) ? $_POST['atts']['loadmore_button_icon'] : '';
        
        $taxonomies_name =  get_object_taxonomies($post_type);
        foreach ($taxonomies_name as $string) {
            if (strpos($string, 'cat') !== false) {
                if (strpos($string, 'category') !== false) {
                    $taxonomy = $string ;
                }
                else{
                    $taxonomy = $string ;
                }
            }
        }
        
        if(empty($category)){
            $categories = $this->get_categories_for_post_type_callback($post_type);
            $category = array_column($categories, 'slug');
        }
  		
        $tax_query = array(
            array(
                'taxonomy' => $taxonomy,
                'field'    => 'slug',
                'terms'    => $category,
            ),
        );
	
        $args = array(
            'post_type' => $post_type,
            'orderby'   => $orderby,
            'order'     => $order,
            'posts_per_page' => $posts_per_page,
            'paged' => $paged,
            's' => $searchValue,  
        );
        
      	if (!empty($tax_query) && !empty($tax_query[0]['terms'])) {
			$args['tax_query'] = $tax_query;
		}
        
        $query = new WP_Query($args);
        $total_post = $query->found_posts;
    
        if(!empty($template_id)):
            echo '<div class="'.All_CPT_Plugin.'_post_section">';
            if ($query->have_posts()):
                while ($query->have_posts()) : $query->the_post();
                    $shortcode = '[elementor-template id="'.$template_id.'"]';
                    echo do_shortcode($shortcode);
                endwhile;
            endif;
            echo '</div>';
        else:
            $this->MCP_product_display( $query, $post_type, $product_title, $featured_image, $publish_date, $show_category, $show_tag, $excerpt, $author, $primary_color, $secondary_color, $date_format,$template_id );
        endif;
    
        if($pagination_method == 'loadmore' && $total_post > $posts_per_page):

            echo '<div class="MCP_load_more_post" style="display:inline-flex;align-items:center;">';
                echo '<span>'.$loadmore_button_text.'</span>';
                if(!empty($loadmore_button_icon)):
                    ?>
                    <span style="width:1em;"><?php \Elementor\Icons_Manager::render_icon( $loadmore_button_icon, [ 'aria-hidden' => 'true' ] );?></span>
                    <?php
                endif;
            echo '</div>';

        else:
            echo '<div class="'.All_CPT_Plugin.'_pagination" style="display:inline-flex;align-items:center;">';
            echo paginate_links(array(
                'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'format' => '?paged=%#%',
                'current' => max(1, $paged),
                'total' => $query->max_num_pages,
                'prev_text' => __('Previous'),
                'next_text' => __('Next'),
            ));
            echo '</div>';
        endif;
        
        wp_die();
    }

    /**
     * This Function is used to display the  product list on the frondend Site
     *
     * @param [type] $query
     * @param [type] $product_title
     * @param [type] $featured_image
     * @param [type] $publish_date
     * @param [type] $show_category
     * @param [type] $show_tag
     * @param [type] $excerpt
     * @param [type] $author
     * @param [type] $primary_color
     * @param [type] $secondary_color
     * @return void
     */
    public function MCP_product_display( $query, $post_type , $product_title, $featured_image, $publish_date, $show_category, $show_tag, $excerpt, $author, $primary_color, $secondary_color, $date_format, $template_id ){
        ?>
        <div class= "<?php echo All_CPT_Plugin;?>_post_section">
            <?php
            
            if($query->have_posts()):
                while ($query->have_posts()):
                    $query->the_post();
                    $data_title = get_the_title();
                    $data_image = get_the_post_thumbnail();
                    $data_date = get_the_date($date_format);
                    $data_author = get_the_author();
                    $category_name = ''; 
                    $tag_name = '';
                    $excerpt_length = get_the_excerpt();
                   
                    if($post_type == 'product'):
                        $p_category = get_the_terms( get_the_id(), 'product_cat');
                        $p_tag = wp_get_post_terms( get_the_id(), 'product_tag' );
                    else:
                        $p_category = get_the_category();
                        $p_tag = get_the_tags();
                    endif;
                    
                    
                    if($p_category){
                        $category_count = count($p_category);
                        foreach($p_category as $index => $category){
                            $category_name .= $category->name;
                            if($index < $category_count - 1){
                                $category_name .= ', ';
                            }
                        }
                    }
                    
                    if($p_tag){
                        $tag_count = count($p_tag);
                        foreach($p_tag as $index => $tag){
                            $tag_name .= $tag->name;
                            if($index < $tag_count - 1){
                                $tag_name .= ', ';
                            }
                        }
                    }
                    if(!empty($template_id)):
                        echo do_shortcode("[$template_id]");
                    else:
                    ?>
                    <div class= "<?php echo All_CPT_Plugin;?>_post_block">
                        <div class= "<?php echo All_CPT_Plugin;?>_post_item">
                            <?php  if (($featured_image == 'true' && !empty($data_image) || $featured_image == 'yes') || empty($template_id)== 1):?>
                                <div class= "<?php echo All_CPT_Plugin;?>_post_image">
                                    <?php echo $data_image?>
                                </div>
                            <?php endif;?>
                            
                            <div class = "<?php echo All_CPT_Plugin;?>_post_content">
                                <?php if($publish_date == "true" || empty($template_id)) :?>
                                    <p class="<?php echo All_CPT_Plugin;?>_product_date" style="color:<?php echo $secondary_color;?>"><?php echo $data_date;?></p>
                                <?php endif;?>
                                <?php if(($author == "true" && !empty($data_author) || empty($template_id)) == 1):?>
                                    <p class="<?php echo All_CPT_Plugin;?>_product_author" style="color:<?php echo $secondary_color;?>"><?php echo  $data_author; ?></p>
                                <?php endif;?>
                                
                                <?php if(($product_title == "true" && !empty($data_title) || empty($template_id)) == 1):?>
                                    <h3 class="<?php echo All_CPT_Plugin;?>_product_title" style="color:<?php echo $primary_color;?>"><?php echo $data_title;?></h3>
                                <?php endif;?>
                                
                                <?php if($excerpt == "true" && !empty($excerpt_length) || empty($template_id)):?>
                                    <p class="<?php echo All_CPT_Plugin;?>_product_excerpt" style="color:<?php echo $secondary_color;?>"><?php $content = get_the_content(); echo wp_trim_words($content, '4', '...');?></p>
                                <?php endif;?>
                                
                                <?php if(($show_tag == "true" && !empty($tag_name) || empty($template_id)) == 1):?>
                                    <p class="<?php echo All_CPT_Plugin;?>_product_tag" style="color:<?php echo $secondary_color;?>"><?php echo $tag_name; ?></p>
                                <?php endif;?>
                                
                                <?php if(($show_category == "true") && !empty($category_name) || empty($template_id) == 1):?>
                                    <p class="<?php echo All_CPT_Plugin;?>_product_category" style="color:<?php echo $secondary_color;?>"><?php echo $category_name; ?></p>
                                <?php endif;?>

                                <a href="<?php echo get_the_permalink();?>" class="<?php echo  All_CPT_Plugin;?>_product_link" style="color:<?php echo $primary_color;?>">
                                    <span>Read Blog</span>
                                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M4.99529 1.66998C4.74568 1.41998 4.36665 1.44918 4.14846 1.73494C3.93049 2.02094 3.95598 2.45524 4.20537 2.70525L8.48916 6.99989L4.20515 11.2948C3.95554 11.5448 3.93027 11.9791 4.14824 12.2648C4.36643 12.5508 4.74546 12.58 4.99507 12.33L9.79499 7.51752C9.92529 7.3871 10 7.19828 10 6.99989C10 6.80149 9.92529 6.61292 9.79499 6.48225L4.99529 1.66998Z" fill="black"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                    endif;
                endwhile;
            else:
                echo 'No Post Found';
            endif;
            wp_reset_postdata();
            ?>  
        </div>
        <?php
    }
   
    /**
     * This is Function is used to Display the the Filter Form using Category
     *
     * @param [type] $post_type
     * @param [type] $primary_color
     * @param [type] $secondary_color
     * @return void
     */
    public function filter_form( $post_type, $primary_color, $secondary_color){
        ?>
        <div class='<?php echo All_CPT_Plugin;?>_filter-section'>
            <form class="<?php echo All_CPT_Plugin;?>_product_filtered_form accordion-item">
                <?php
                    echo '<input type="hidden" value="'.$post_type.'" name="post_type" id="postType">';
                    
                    $taxonomies_name =  get_object_taxonomies($post_type);
                    foreach ($taxonomies_name as $string) {
                        if (strpos($string, 'cat') !== false) {
                            $taxonomy = $string ;
                        }
                    }
                    $post_type_category = get_terms([
                        'taxonomy' => $taxonomy,
                    ]);
					
                    $parent_categories = array();
                    $child_categories = array();

                    foreach ($post_type_category as $pty) {
                        if ($pty->parent == 0) {
                            $parent_categories[] = $pty;
                        } else {
                            $child_categories[$pty->parent][] = $pty;
                        }
                    }
                    foreach ($parent_categories as $parent_category) {
                        ?>
                        <div class="accordion-item-header <?php echo All_CPT_Plugin;?>_parent-category" data-parent-id="<?php echo $parent_category->term_id;?>"  style="color:<?php echo $primary_color;?>">
                        <input type="checkbox" name="filter_parent_category[]" class="filter_parent_category" value="<?php $this->category_name_fomatting($parent_category->name); ?>">
                            <p  style="color:<?php echo $primary_color;?>" class="<?php echo All_CPT_Plugin;?>_parent_category_name"><?php echo ucfirst($parent_category->name);?></p>
                        </input>
                        </div>
                        <div class="accordion-item-body <?php echo All_CPT_Plugin;?>_child_categories">
                            <div class="accordion-item-body-content <?php echo All_CPT_Plugin;?>_child_categories"  style="color:<?php echo $primary_color;?>">
                                <?php
                                    if (isset($child_categories[$parent_category->term_id])) {
                                        foreach ($child_categories[$parent_category->term_id] as $child_category) {
                                            echo '<p class="'.All_CPT_Plugin.'_child-category" style="color:'.$secondary_color.';"><input type="checkbox" value="' . $this->category_name_fomatting($child_category->name) . '" name="filter_child_class[]"><span>' . $child_category->name . '</span></input></p>';
                                        }
                                    }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                ?>
            </form>
        </div>
        <?php
    }
    
    private function category_name_fomatting($name){
        $input = $name;
        $output = strtolower(str_replace(' ', '_', $input));
        return $output;
    }   
}