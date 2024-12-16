jQuery(document).ready(function($) {

    // Array to store the Checked Category
    var selected_category = [];
    
    // Store the value of search  input
    var search_input = '';
    
    //  Get The the input of shortcode
    var atts = $('.MCP_section').attr('data-atts');
    
    // Convert All the Json to Object

    var atts_obj = JSON.parse(atts);
 
    // Click Event for the parent Category to filter Product Data

    $('input[name="filter_parent_category[]"]').on('click', function() {
        var categoryName = $(this).val();
        var isChecked = $(this).prop('checked');
        if (isChecked) {
            if (!selected_category.includes(categoryName)) {
                selected_category.push(categoryName);
            }
        } else {
            var index = selected_category.indexOf(categoryName);
            if (index !== -1) {
                selected_category.splice(index, 1);
            }
            $(this).closest('.accordion-item-header').next('.accordion-item-body').find('input[type="checkbox"]').prop('checked', false);
            var parentId = $(this).closest('.accordion-item-header').data('parent-id');
            $(this).closest('.accordion-item-header').next('.accordion-item-body').find('input[type="checkbox"]').each(function() {
                var childCategoryName = $(this).val();
                var index = selected_category.indexOf(childCategoryName);
                if (index !== -1) {
                    selected_category.splice(index, 1);
                }
            });
        }
        filterData(selected_category, 1, atts_obj, search_input);
    });


    // Click Event For child Catgeory to filter the product data

    $('input[name="filter_child_class[]"]').on('click', function() {
        var categoryName = $(this).val();
        var isChecked = $(this).prop('checked');
        var parentId = $(this).closest('.accordion-item-body').prev('.MCP_parent-category').data('parent-id');
        var parentCategoryName = $('.MCP_parent-category[data-parent-id="' + parentId + '"]').find('input').val();
        var childCategories = $(this).closest('.accordion-item-body').find('input[name="filter_child_class[]"]');
    
        if (isChecked) {
            if (!selected_category.includes(categoryName)) {
                selected_category.push(categoryName);
                if (parentCategoryName && selected_category.includes(parentCategoryName)) {
                    var index = selected_category.indexOf(parentCategoryName);
                    if (index !== -1) {
                        selected_category.splice(index, 1);
                    }
                }
            }
        } else {
            var index = selected_category.indexOf(categoryName);
            if (index !== -1) {
                selected_category.splice(index, 1);
            }
            var allChildUnchecked = true;
            childCategories.each(function() {
                if ($(this).prop('checked')) {
                    allChildUnchecked = false;
                    return false;
                }
            });
            if (allChildUnchecked && !selected_category.includes(parentCategoryName)) {
                selected_category.push(parentCategoryName);
            }
        }
        
        filterData(selected_category, 1, atts_obj, search_input);
    });


    // Filter function all call the  filterData function with the selected category and other parameters form php using Ajax

    function filterData(selected_category, page, atts_obj, search_input) {
        $.ajax({
            type: 'post',
            url: cpt_ajax_user_object.ajax_url,
            data: {
                action: 'filter_grid_data',
                category_name: selected_category,
                paged: page,
                search : search_input,
                atts : atts_obj
            },
            datatype: 'html',
            success: function(response) {
                $('.MCP_col-left').html(response);            
            }
        });
    };


    // This is used to fetch the search input from Seach Form

    $('#product-search-form').on('input', function() {
        search_input = $(this).val();
        filterData(selected_category, 1, atts_obj, search_input);
    });

    
    // This Code is used to do pagination using ajax
    if(atts_obj.pagination == 'ajax'){
        $(document).on('click', '.MCP_pagination a', function(e) {
            e.preventDefault();
            var page = $(this).attr('href').split('paged=')[1]; 
            filterData(selected_category, page, atts_obj);
        });
    }
    
    if(atts_obj.pagination == 'loadmore'){
        $(document).on('click', '.MCP_load_more_post', function(e) {
            var posts_per_page = Number(atts_obj.posts_per_page);
            posts_per_page += 2;
            atts_obj.posts_per_page = posts_per_page.toString();
            console.log(atts_obj);
            filterData(selected_category, '', atts_obj);
        });
    }
    
    // This code is used to display the parent child Category Drop Down
    const accordionItemHeaders = document.querySelectorAll(".accordion-item-header");
    accordionItemHeaders.forEach(accordionItemHeader => {
        accordionItemHeader.addEventListener("click", event => {
            accordionItemHeader.classList.toggle("active");
            const accordionItemBody = accordionItemHeader.nextElementSibling;
            if(accordionItemHeader.classList.contains("active")) {
            accordionItemBody.style.maxHeight = accordionItemBody.scrollHeight + "px";
            }
            else {
            accordionItemBody.style.maxHeight = 0;
            }
        });
    });
});