<?php

/**
 * This Function is used to display the filter form to generate  the filter query.
 *
 * @return void
 */
function get_posts_types() {
    $args = array(
        'public' => true, 
    );
    $post_types = get_post_types($args, 'objects');
    $options = array();

    foreach ($post_types as $post_type) {
        $post_type_name = strtolower($post_type->labels->singular_name);
        if(($post_type_name == 'page' || $post_type_name == 'media' || $post_type_name == 'template' || $post_type_name == 'floating element') == 0){
            $options[$post_type->name] = $post_type_name;
        }
    }
    return $options;
}

function display_filter_form(){
    global $wpdb; // Access the global database object

    // Fetch unique post types from the database
    
    // $cpt_post_array = $wpdb->get_col("SELECT DISTINCT post_type FROM $wpdb->posts");
    // $excluded_post_types = array(
        
    //     'page',
    //     'attachment',
    //     'revision',
    //     'nav_menu_item',
    //     'custom_css',
    //     'customize_changeset',
    //     'oembed_cache',
    //     'user_request',
    //     'wp_block',
    //     'wp_template',
    //     'wp_template_part',
    //     'wp_global_styles',
    //     'wp_navigation',
    //     'wp_font_family',
    //     'wp_font_face',
    //     'e-floating-buttons',
    //     'elementor_library',
    //     'acf-taxonomy',
    //     'acf-post-type',
    //     'acf-field-group',
    //     'acf-field',
    //     'product_variation',
    //     'shop_order',
    //     'shop_order_refund',
    //     'shop_coupon',
    //     'shop_order_placehold',
    //     'patterns_ai_data'
    // );
    $cpt_post = get_posts_types();
   ?>
    <div class="wrap">
        <h1> Display Post with Filtertion Using Ajax</h1>
        <form id="all_cpt_filter_form" class="<?php echo All_CPT_Plugin;?>_all_cpt_filter">

            <table class="form-table">
            
                <tbody>
                
                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="post_type"><strong>Select Post</strong></label></td>
                        <td><select name="post_type" id="post_type">
                            <option value="">--Select an Option--</option>
                            <?php
                                // foreach ($cpt_post_array as $post_type_slug) {
                                    
                                //     if (!in_array($post_type_slug, $excluded_post_types)) {
                                //         $post_type_object = get_post_type_object($post_type_slug);
                                //         $post_type_label = $post_type_object ? $post_type_object->label : $post_type_slug;
                                //         echo "<option value='" . esc_attr($post_type_slug) . "'>" . esc_html($post_type_label) . "</option>";
                                //     }
                                // }
                                foreach($cpt_post as $key => $value):
                                    echo "<option value='" . esc_attr($key) . "'>" . esc_html(ucwords($value)) . "</option>";
                                endforeach;
                            ?>
                        </select></td>
                    </tr>
                    
                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="posts_per_page">Product Per Page</label></td>
                        <td><input type="number" name="posts_per_page" id="posts_per_page" placeholder="Enter value between 1 to 20"></td>
                    </tr>

                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="product_orderby">Order By</label></td>
                        <td>
                            <select name="product_orderby" id="product_orderby">
                                <option value="">--Select Order By--</option>
                                <option value="post_date">Post Date</option>
                                <option value="post_title">Post Title</option>
                            </select>
                        </td>
                    </tr>

                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="product_order">Order</label></td>
                        <td>
                            <select name="product_order" id="product_order">
                                <option value="">--Select Order--</option>
                                <option value="ASC">Ascending</option>
                                <option value="DESC">Descending</option>
                            </select>
                        </td>
                    </tr>
                    
                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td>Display Field</th>
                        <td class="<?php  echo All_CPT_Plugin;?>_display_field">
                            <span><input type="checkbox" name="product_title" id="product_title" checked>Product  Title</span>
                            <span><input type="checkbox" name="featured_image" id="featured_image" checked>Featured Image</span>
                            <span><input type="checkbox" name="publish_date" id="publish_date" checked>Publish Date</span>
                            <span><input type="checkbox" name="product_category" id="product_category" checked>Category</span>
                            <span><input type="checkbox" name="product_tag" id="product_tag" checked>Tags</span>
                            <span><input type="checkbox" name="product_excerpt" id="product_excerpt" checked>Product Excerpt</span>
                            <span><input type="checkbox" name="product_author" id="product_author" checked>Author</span>
                        </td>
                    </tr>
                    
                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="primary_color">Primary Color</label></td>
                        <td>
                            <input type="color" id="primary_color" name="primary_color">
                            <span class="color_value"></span>
                        </td>
                    </tr>

                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="secondary_color">Secondary Color</label></td>
                        <td>
                            <input type="color" id="secondary_color" name="secondary_color">
                            <span class="color_value"></span>
                        </td>
                    </tr>

                    <tr class="<?php echo All_CPT_Plugin;?>_form_control">
                        <td><label for="pagination_type">Pagination</label></td>
                        <td>
                            <select name="pagination_type" id="pagination_type">
                                <option value="reload">Page Reload</option>
                                <option value="ajax">Ajax</option>
                                <option value="loadmore">Load More</option>
                            </select>
                        </td>
                    </tr>
                </tbody>

            </table>
            <p class="submit"><input type="submit" value="Generate Shortcode" id="submit_filter_form" class="button" title="Click to Generate Shortcode"></p>

        </form>

        <div class="<?php echo All_CPT_Plugin;?>_shortcode" style="display:none;">
            <div class="<?php echo All_CPT_Plugin;?>_all_cpt_shortcode" id="generated_shortcode" >
            </div>
            <button id="copy-button" style='display:none;' class="<?php echo All_CPT_Plugin;?>_copy-button" title="Click To Copy ShortCode">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                    <path d="M384 336l-192 0c-8.8 0-16-7.2-16-16l0-256c0-8.8 7.2-16 16-16l140.1 0L400 115.9 400 320c0 8.8-7.2 16-16 16zM192 384l192 0c35.3 0 64-28.7 64-64l0-204.1c0-12.7-5.1-24.9-14.1-33.9L366.1 14.1c-9-9-21.2-14.1-33.9-14.1L192 0c-35.3 0-64 28.7-64 64l0 256c0 35.3 28.7 64 64 64zM64 128c-35.3 0-64 28.7-64 64L0 448c0 35.3 28.7 64 64 64l192 0c35.3 0 64-28.7 64-64l0-32-48 0 0 32c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256c0-8.8 7.2-16 16-16l32 0 0-48-32 0z"/></svg>
            </button>
        </div>
    </div>
<?php
}


function MCP_fetch_custom_meta_field_callback(){
    global $wpdb;

    $post_type = '<p id="get_post_type_id">post</p>';
    $meta_field = array();
    $meta_keys = $wpdb->get_results(
        "SELECT DISTINCT pm.meta_key
         FROM $wpdb->postmeta pm
         INNER JOIN $wpdb->posts p ON pm.post_id = p.ID
         WHERE p.post_type = 'echo $post_type'"
    );
    
    foreach ($meta_keys as $meta_key) {
        $field = $meta_key->meta_key ;
        array_push($meta_field, $field);
    } 

    echo wp_json_encode($meta_field);
}
      