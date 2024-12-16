jQuery(document).ready(function($) {

    // Filter Form validation and submit handler
    $("#all_cpt_filter_form").validate({
        rules: {
            post_type: {
                required: true
            },
            posts_per_page: {
                required: true,
                digits: true,
                min: 1,
            },
            product_orderby: {
                required: false,
            },
            product_order: {
                required: false,
            }
        },
        messages: {
            post_type: {
                required: "Please select a post type"
            },
            posts_per_page: {
                required: "Please enter a number of posts per page",
                digits: "Please enter a valid number",
                min: "Please enter a number greater than 0"
            }
        },

        // Submit Handler of Filter Form
        submitHandler: function(form) {
            
            var formData = {
                post_type: $('#post_type').val(),
                posts_per_page: $('#posts_per_page').val(),
                product_orderby: $('#product_orderby').val(),
                product_order: $('#product_order').val(),
                primary_color : $('#primary_color').val(),
                secondary_color : $('#secondary_color').val(),
                pagination_type : $('#pagination_type').val(),
            };

            formData.product_title = $('#product_title').is(':checked') ? true : false;
            formData.featured_image = $('#featured_image').is(':checked') ? true : false;
            formData.publish_date = $('#publish_date').is(':checked') ? true : false;
            formData.product_category = $('#product_category').is(':checked') ? true : false;
            formData.product_tag = $('#product_tag').is(':checked') ? true : false;
            formData.product_excerpt = $('#product_excerpt').is(':checked') ? true : false;
            formData.product_author = $('#product_author').is(':checked') ? true : false;
            var serializedData = $.param(formData) + '&action=generate_shortcode_for_post'; // Add action as a key-value pair

            $.ajax({
                type: 'post',
                url: cpt_ajax_object.ajax_url,
                data: serializedData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('.MCP_shortcode').css('display', 'flex');
                        $('.MCP_all_cpt_shortcode').html(response.name);
                        $('#copy-button').css('display', 'block')
                    } 
                    else {
                        console.error('AJAX Error: ', response);
                        
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error('AJAX Error: ', textStatus, errorThrown);
                }
            });
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.error('AJAX Error: ', textStatus, errorThrown);
        }
    });

    
    // Display the selected color value on the screen
    
    $('input[type="color"]').on('input', function() {
        var colorValue = $(this).val();
        $(this).next('span.color_value').text('   ' + colorValue);
    });


    // Restricted the user to enter the value between 0 to 21

    const postsPerPageInput = document.getElementById('posts_per_page');
    postsPerPageInput.addEventListener('input', (e) => {
        const value = parseInt(postsPerPageInput.value);
        if (value < 1 || value > 20) {
            postsPerPageInput.value = value > 20 ? 20 : 1;
        }
    });


    //  Add event listener to the copy button to copy the Shortcode using copy icon

    document.getElementById('copy-button').addEventListener('click', function() {
        var shortcode = document.getElementById('generated_shortcode').textContent;
        var textarea = document.createElement('textarea');
        textarea.value = shortcode;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        alert('Shortcode copied to clipboard');
    });
    

});


    // $('#post_type').on('change', function() {
    //     var postType = $(this).val();
    //     $.ajax({
    //         type: 'post',
    //         url: cpt_ajax_object.ajax_url,
    //         data: {
    //             action: 'get_categories_for_post_type',
    //             post_type: postType
    //         },
    //         dataType: 'json',
    //         success: function(response) {
    //             var categoriesHtml = '<div><label>Categories:</label><ul>';
    //             $.each(response, function(index, category) {
    //                 categoriesHtml += '<li><input type="radio" name="category" value="' + category.slug + '">' + category.name + '</li>'; // Updated to use a single name for radio buttons
    //             });
    //             categoriesHtml += '</ul></div>';
    //             $('#categories-container').html(categoriesHtml);
    //             $('#child-categories-container').empty(); // Reset child categories
    //         },
    //         error: function(jqXHR, textStatus, errorThrown) {
    //             console.error('AJAX Error fetching categories: ', textStatus, errorThrown);
    //         }
    //     });
    // });

    // When a category radio button is selected
    // $('#categories-container').on('change', 'input[type="radio"]', function() {
    //     var categoryId = $(this).val();
    //     $.ajax({
    //         type: 'post',
    //         url: cpt_ajax_object.ajax_url,
    //         data: {
    //             action: 'get_child_categories',
    //             category_id: categoryId
    //         },
    //         dataType: 'json',
    //         success: function(response) {
    //             var childCategoriesHtml = '<div><label>Child Categories:</label><ul>';
    //             if (response.success === false) {
    //                 childCategoriesHtml += '<p>' + response.data + '</p>';
    //             } else {
    //                 $.each(response, function(index, category) {
    //                     childCategoriesHtml += '<li><input type="checkbox" name="child_category[]" value="' + category.slug + '">' + category.name + '</li>';
    //                 });
    //             }
    //             childCategoriesHtml += '</ul></div>';
    //             $('#child-categories-container').html(childCategoriesHtml);
    //         },
    //         error: function(jqXHR, textStatus, errorThrown) {
    //             console.error('AJAX Error fetching child categories: ', textStatus, errorThrown);
    //         }
    //     });
    // });
