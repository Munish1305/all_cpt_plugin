
<?php

use Elementor\Controls_Manager;
use \Elementor\Group_Control_Background;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}


if( file_exists(ALL_CPT_PLUGIN_DIR.'/includes/all-cpt-function.php')){
    require_once ( ALL_CPT_PLUGIN_DIR. '/includes/all-cpt-function.php' );
}
else{
    echo 'All CPT plugin function file is missing';
    wp_die();
}

class Elementor_display_post_with_filter extends \Elementor\Widget_Base{

    public function get_name(){
        return 'display_post_with_filter';
    }

    public function get_title(){
        return esc_html('Post Filter', 'textdomain');
    }

    public function get_icon(){
        return 'eicon-bullet-list';
    }

    public function get_categories(){
        return array('basic');
    }

    public function get_keyword(){
        return array('post', 'filter', 'display', 'product');
    }

    protected function _register_controls() {
        
        // Post Filter Form Controls Start
        $this->start_controls_section(
            'post_filter_form',
            [
                'label' => esc_html__(  'Post Filter Form', 'textdomain' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        // Select Post Type
        $this->add_control(
            'post_type',
            [
                'label' => esc_html__(  'Post Type', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_post_types(),
                'default' => esc_html__( 'post', 'textdomain' ),
            ]
        );
        
        // Select Post Per Page
        $this->add_control(
            'posts_per_page',
            [
                'label' => esc_html__(  'Posts per Page', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 30,
                'step' => 1,
                'default' => 10,
            ]
        );
        
        // Select Template Field
        $this->add_control(
            'select_post_template',
            [
                'label' =>   esc_html__(  'Select Post Template', 'textdomain' ),
                'type' =>  \Elementor\Controls_Manager::SELECT,
                'options' => $this->get_elementor_templates(),
                'default' => '',
            ]
        );
        // Display Filter Form Control
        $this->add_control(
			'show_filter',
			[
				'label' => esc_html__( 'Show Filter', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'textdomain' ),
				'label_off' => esc_html__( 'Hide', 'textdomain' ),
				'return_value' => esc_html__( 'yes', 'textdomain'),
				'default' => esc_html__( 'yes', 'textdomain'),
			]
		);
        
        $this->add_control(
			'cpt_search_form',
			[
				'label' => esc_html__( 'Search Form', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'textdomain' ),
				'label_off' => esc_html__( 'Hide', 'textdomain' ),
				'return_value' => esc_html__( 'yes', 'textdomain'),
				'default' => esc_html__( 'yes', 'textdomain'),
			]
		);
        $this-> end_controls_section();

        // Post Filter Form Controls End

        //=========================================================================================================

        // Post Order Controls Start

        $this->start_controls_section(
            'post_query',
            [
                'label' =>  esc_html__( 'Query', 'textdomain' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Order By
        $this->add_control(
            'post_orderby',
            [
                'label' => esc_html__(  'Order By', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'date' => esc_html__(  'Date', 'textdomain' ),
                    'title' => esc_html__(  'Title', 'textdomain' ),
                    'price' => esc_html__(  'Price', 'textdomain' ),
                    'popularity' => esc_html__(  'Popularity', 'textdomain' ),
                    'rating' => esc_html__(  'Rating', 'textdomain' ),
                    'rand' => esc_html__(  'Random', 'textdomain' ),
                    'menu_order' => esc_html__(  'Menu Order', 'textdomain' ),
                ],
                'default' => esc_html__( 'date', 'textdomain'),
            ]
        );

        // Order Of Post
        $this->add_control(
            'post_order',
            [
                'label' => esc_html__(  'Order', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'DESC' => esc_html__(  'Descending', 'textdomain' ),
                    'ASC' => esc_html__(  'Ascending', 'textdomain' ),
                ],
                'default' => esc_html__( 'DESC', 'textdomain'),
            ]
        );

        $this->end_controls_section();

        // Post Order Controls End

        //=========================================================================================================
                
        // Pagination Controls Start

        $this->start_controls_section(
            'post_pagination',
            [
                'label' => esc_html__( 'Pagination', 'textdomain'),
                'tab' =>  \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Do pagination using AJAX or not
        $this->add_control(
            'pagination_method',
            [
                'label' => esc_html__(  'Load Type', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'reload' =>  esc_html__(  'Page Reload', 'textdomain' ),
                    'ajax'  => esc_html__( 'Ajax', 'textdomain'),
                    'loadmore' => esc_html__( 'Load More', 'textdomain'),
                ],
                
                'default' => esc_html( 'pagereload', 'textdomain'),
            ]
        );

        // Select Pagination format or Not
        $this->add_control(
            'grid_post_pagination',
            [
                'label' => esc_html__(  'Pagination', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'options' => [
                    'none' =>  esc_html__(  'None', 'textdomain' ),
                    'numbers'  => esc_html__( 'Numbers', 'textdomain'),
                    'prevandnext'=> esc_html__( 'Prev and Next', 'textdomain'),
                    'numprevandnext' => esc_html__( 'Number + Prev And Next', 'textdomain'),
                ],
                'condition' => [
                    'pagination_method' => [
                        'reload',
                        'ajax',
                    ],
                ],
                'default' => esc_html__( 'numbers', 'textdomain'),
            ]
        );

        $this->add_control(
            'pagination_loadMore_text',
            [
                'label' => esc_html__(  'Text', 'textdomain'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'condition' => [
                    'pagination_method' => [
                        'loadmore'
                    ],
                ],
                'default' => esc_html__('Load More'),
            ]
        );

        $this->add_control(
            'pagination_loadMore_icon',
            [
				'label' => esc_html__( 'Icon', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::ICONS,
				'condition' => [
                    'pagination_method' => [
                        'loadmore'
                    ],
                ],
			]
        );

        $this->add_control(
            'pagination_loadMore_iconposition',
            [
                'label' => esc_html__('Icon Postion', 'textdomain'),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'row-reverse' => [
                        'title' => esc_html__(  'start', 'textdomian' ),
                        'icon' => 'eicon-order-start',
                    ],
                    'row' => [
                        'title' => esc_html__(  'End', 'textdomian' ),
                        'icon' => 'eicon-order-end',
                    ],  
                ],
                'condition' => [
                    'pagination_method' => [
                        'loadmore'
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_load_more_post' => 'displa    y: flex;flex-direction: {{VALUE}};',
                ]
            ]
        );

        $this->add_control(
            'pagination_loadMore_iconspacing',
            [
                'label' => esc_html__('Icon Spacing', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'condition' => [
                    'pagination_method' => [
                        'loadmore'
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_load_more_post' => 'column-gap: {{SIZE}}{{UNIT}};',
                ]
            ]
        );
         $this->end_controls_section();

        // Pagination Controls End

        //=========================================================================================================
       
        // Post section Controls Start

        $this->start_controls_section(
            'post_section_section',
            [
                'label' =>  esc_html__(  'Post Section', 'textdomain' ),
                'tab' =>  \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Post Section Display Type
        $this->add_control(
            'post_section_display_control',
            [
                'label' => esc_html__( 'Display', 'textdomain' ),
                'type' =>  \Elementor\Controls_Manager::SELECT,
                'options'=>[
                    'flex' => esc_html__(  'Flexbox', 'textdomain' ),
                    'grid' => esc_html__(  'Grid', 'textdomain' ),
                ],
                'default' => 'flex',
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'display: {{VALUE}};',
                ]
            ]
        );

        // Post Section Flex  Direction
        $this->add_responsive_control(
            'post_section_flex_direction',
            [
                'label' => esc_html__(  'Direction', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'row' => [
                        'title' => esc_html__(  'Row - Horizontal', 'textdomian' ),
                        'icon' => 'eicon-arrow-right',
                    ],
                    'column' => [
                        'title' => esc_html__(  'Column - Vertical', 'textdomian' ),
                        'icon' => 'eicon-arrow-down',
                    ],
                    'row-reverse' => [
                        'title' => esc_html__(  'Row - Reversed', 'textdomian' ),
                        'icon' => 'eicon-arrow-left',
                    ],
                    'column-reverse' => [
                        'title' => esc_html__(  'Column - Reversed', 'textdomian' ),
                        'icon' => 'eicon-arrow-up',
                    ],
                ],
                'default' => 'row',  
                'condition' => [
                    'post_section_display_control' => 'flex'
                ],    
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        // Post Section Justify Content Vertical
        $this->add_control(
            'post_section_justify_content_vertical',
            [
                'label' => esc_html__(  'Justify Content', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__(  'Start', 'textdomain' ),
                        'icon' => 'eicon-align-start-v',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'textdomain' ),
                        'icon' => 'eicon-align-center-h',
                    ],
                    'flex-end' => [
                        'title' => esc_html__(  'End', 'textdomain' ),
                        'icon' => 'eicon-align-end-v',
                    ],
                    'space-between' => [
                        'title' => esc_html__(  'Space Between', 'textdomain' ),
                        'icon' => 'eicon-justify-space-between-v',
                    ],
                    'space-around' => [
                        'title' => esc_html__(  'Space Around', 'textdomain' ),
                        'icon' => 'eicon-justify-space-around-v',
                    ],
                    'space-evenly' => [
                        'title' => esc_html__(  'Space Evenly', 'textdomain' ),
                        'icon' => 'eicon-justify-space-evenly-v',
                    ],
                ],
                'default' => 'center',
                'condition' => [
                    'post_section_flex_direction' => [
                        'column',
                        'column-reverse'
                    ],
                    'post_section_display_control' => 'flex'

                ], 
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'display: flex; justify-content: {{VALUE}};',
                ],
            ]
        );
        
        // Post Section Justify Content Horizontal
        $this->add_control(
            'post_section_justify_content_hortizontal',
            [
                'label' => esc_html__(  'Justify Content', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__(  'Start', 'textdomain' ),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'textdomain' ),
                        'icon' => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__(  'End', 'textdomain' ),
                        'icon' => 'eicon-h-align-right',
                    ],
                    'space-between' => [
                        'title' => esc_html__(  'Space Between', 'textdomain' ),
                        'icon' => 'eicon-justify-space-between-h',
                    ],
                    'space-around' => [
                        'title' => esc_html__(  'Space Around', 'textdomain' ),
                        'icon' => 'eicon-justify-space-around-h',
                    ],
                    'space-evenly' => [
                        'title' => esc_html__(  'Space Evenly', 'textdomain' ),
                        'icon' => 'eicon-justify-space-evenly-h',
                    ],
                ],
                'default' => 'center',
                'condition' => [
                    'post_section_flex_direction' => [
                        'row',
                        'row-reverse'
                    ],
                    'post_section_display_control' => 'flex',
                ], 
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'display: flex; justify-content: {{VALUE}};',
                ],
            ]
        );

        // Section of Width
        $this->add_responsive_control(
            'post_section_width_control',
            [
                'label' => esc_html__( 'Width', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_responsive_control(
            'post_section_flex_wrap',
            [
                'label' => esc_html__(  'Wrap', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'wrap' => [
                        'title' => esc_html__(  'wrap', 'textdomian' ),
                        'icon' => 'eicon-wrap',
                    ],
                    'nowrap' => [
                        'title' => esc_html__(  'nowrap', 'textdomian' ),
                        'icon' => 'eicon-nowrap',
                    ],
                    
                ],
                'default' => 'row',
                
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        // Post Section Row Gap Control
        $this->add_responsive_control(
            'post_section_flex_row_gap',
            [
                'label' => esc_html__(  'Row Gap', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'row-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Post Section Col Gap Control
        $this->add_responsive_control(
            'post_section_flex_col_gap',
            [
                'label' => esc_html__(  'Column Gap', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'column-gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        // Post Section Padding Control
        $this->add_responsive_control(
            'post_section_padding',
            [
                'label' => esc_html__(  'Padding', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Post Section Margin Control
        $this->add_responsive_control(
            'post_section_margin',
            [
                'label' => esc_html__(  'Margin', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw','custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Post Section Background Control
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'section_background',
                'label' => esc_html__(  'Background', 'plugin-domain' ),
                'types' => [ 'classic', 'gradient', 'video' ],
                'selector' => '{{WRAPPER}} .MCP_section',
            ]
        );
        
        // Post Section Border Control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'section_border',
                'label' => esc_html__(  'Border', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_section',
            ]
        );
        
        // Post Section Border Radius Control
        $this->add_responsive_control(
            'section_border_radius',
            [
                'label' => esc_html__(  'Border Radius', 'plugin-domain' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_section' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        // Post Section Box Shadow Control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'section_box_shadow',
                'label' => esc_html__(  'Box Shadow', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_section',
            ]
        );

        $this->end_controls_section();

        // Post section Controls End
    
        //=========================================================================================================
        
        // Post Container Controls Start

        $this->start_controls_section(
            'post_container_section',
            [
                'label' =>  esc_html__(  'Post Container', 'textdomain' ),
                'tab' =>  \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Post Container Display Type
        $this->add_control(
            'post_container_display_control',
            [
                'label' => esc_html__( 'Display', 'textdomain' ),
                'type' =>  \Elementor\Controls_Manager::SELECT,
                'options'=>[
                    'flex' => esc_html__(  'Flexbox', 'textdomain' ),
                    'grid' => esc_html__(  'Grid', 'textdomain' ),
                ],
                'default' => 'flex',
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'display: {{VALUE}};',
                ]
            ]
        );

        // Post Container Flex  Direction
        $this->add_responsive_control(
            'post_container_flex_direction',
            [
                'label' => esc_html__(  'Direction', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'row' => [
                        'title' => esc_html__(  'Row - Horizontal', 'textdomian' ),
                        'icon' => 'eicon-arrow-right',
                    ],
                    'column' => [
                        'title' => esc_html__(  'Column - Vertical', 'textdomian' ),
                        'icon' => 'eicon-arrow-down',
                    ],
                    'row-reverse' => [
                        'title' => esc_html__(  'Row - Reversed', 'textdomian' ),
                        'icon' => 'eicon-arrow-left',
                    ],
                    'column-reverse' => [
                        'title' => esc_html__(  'Column - Reversed', 'textdomian' ),
                        'icon' => 'eicon-arrow-up',
                    ],
                ],
                'default' => 'row',  
                'condition' => [
                    'post_container_display_control' => 'flex'
                ],    
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        // Post Section Justify Content Vertical
        $this->add_control(
            'post_container_justify_content_vertical',
            [
                'label' => esc_html__(  'Justify Content', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__(  'Start', 'textdomain' ),
                        'icon' => 'eicon-align-start-v',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'textdomain' ),
                        'icon' => 'eicon-align-center-h',
                    ],
                    'flex-end' => [
                        'title' => esc_html__(  'End', 'textdomain' ),
                        'icon' => 'eicon-align-end-v',
                    ],
                    'space-between' => [
                        'title' => esc_html__(  'Space Between', 'textdomain' ),
                        'icon' => 'eicon-justify-space-between-v',
                    ],
                    'space-around' => [
                        'title' => esc_html__(  'Space Around', 'textdomain' ),
                        'icon' => 'eicon-justify-space-around-v',
                    ],
                    'space-evenly' => [
                        'title' => esc_html__(  'Space Evenly', 'textdomain' ),
                        'icon' => 'eicon-justify-space-evenly-v',
                    ],
                ],
                'default' => 'center',
                'condition' => [
                    'post_section_flex_direction' => [
                        'column',
                        'column-reverse'
                    ],
                    'post_container_display_control' => 'flex'

                ], 
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'display: flex; justify-content: {{VALUE}};',
                ],
            ]
        );
        
        // Post container Justify Content Horizontal
        $this->add_control(
            'post_container_justify_content_hortizontal',
            [
                'label' => esc_html__(  'Justify Content', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__(  'Start', 'textdomain' ),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'textdomain' ),
                        'icon' => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__(  'End', 'textdomain' ),
                        'icon' => 'eicon-h-align-right',
                    ],
                    'space-between' => [
                        'title' => esc_html__(  'Space Between', 'textdomain' ),
                        'icon' => 'eicon-justify-space-between-h',
                    ],
                    'space-around' => [
                        'title' => esc_html__(  'Space Around', 'textdomain' ),
                        'icon' => 'eicon-justify-space-around-h',
                    ],
                    'space-evenly' => [
                        'title' => esc_html__(  'Space Evenly', 'textdomain' ),
                        'icon' => 'eicon-justify-space-evenly-h',
                    ],
                ],
                'default' => 'center',
                'condition' => [
                    'post_container_flex_direction' => [
                        'row',
                        'row-reverse'
                    ],
                    'post_container_display_control' => 'flex',
                ], 
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'display: flex; justify-content: {{VALUE}};',
                ],
            ]
        );

        // Post Container Grid template
        $this->add_responsive_control(
            'container_grid_columns',
            [
                'label' => esc_html__(  'Columns', 'textdomian' ),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 6,
                'step' => 1,
                'default' => 3,
                'condition' => [
                    'post_container_display_control' => 'grid',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'grid-template-columns: repeat({{SIZE}},  1fr);',
                ],
            ]
        );

        // Post Container Grid Row Gap
        $this->add_control(
            'container_grid_row_gap',
            [
                'label' => esc_html__( 'Row Gap', 'elementor-list-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'condition' =>[
                    'post_container_display_control' => 'grid',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'grid-row-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        // Post Container Column Gap
        $this->add_responsive_control(
            'container_grid_column_gap',
            [
                'label' => esc_html__( 'Column Gap', 'elementor-list-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'condition' =>[
                    'post_container_display_control' => 'grid',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'grid-column-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        // Post Container Grid Row Gap
        $this->add_control(
            'container_flex_row_gap',
            [
                'label' => esc_html__( 'Row Gap', 'elementor-list-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'condition' =>[
                    'post_container_display_control' => 'flex',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'row-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        // Post Container Column Gap
        $this->add_responsive_control(
            'container_flex_column_gap',
            [
                'label' => esc_html__( 'Column Gap', 'elementor-list-widget' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'size' => 10,
                    'unit' => 'px',
                ],
                'condition' =>[
                    'post_container_display_control' => 'flex',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'column-gap: {{SIZE}}{{UNIT}}',
                ],
            ]
        );

        $this->add_responsive_control(
            'post_container_flex_wrap',
            [
                'label' => esc_html__(  'Wrap', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'wrap' => [
                        'title' => esc_html__(  'wrap', 'textdomian' ),
                        'icon' => 'eicon-wrap',
                    ],
                    'nowrap' => [
                        'title' => esc_html__(  'nowrap', 'textdomian' ),
                        'icon' => 'eicon-nowrap',
                    ],
                    
                ],
                'default' => 'row',
                
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        // Post Contanier Width
        $this->add_responsive_control(
            'post_container_width_control',
            [
                'label' => esc_html__( 'Width', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_control(
            'post_container_justify_content',
            [
                'label' => esc_html__(  'Justify Content', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__(  'Start', 'textdomain' ),
                        'icon' => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'textdomain' ),
                        'icon' => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__(  'End', 'textdomain' ),
                        'icon' => 'eicon-h-align-right',
                    ],
                    'space-between' => [
                        'title' => esc_html__(  'Space Between', 'textdomain' ),
                        'icon' => 'eicon-justify-space-between-h',
                    ],
                    'space-around' => [
                        'title' => esc_html__(  'Space Around', 'textdomain' ),
                        'icon' => 'eicon-justify-space-around-h',
                    ],
                    'space-evenly' => [
                        'title' => esc_html__(  'Space Evenly', 'textdomain' ),
                        'icon' => 'eicon-justify-space-evenly-h',
                    ],
                ],
                'default' => 'center',
                'condition' => [
                    'post_container_display_control' => 'grid'
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        // Post Container Padding Control
        $this->add_responsive_control(
            'post_container_padding',
            [
                'label' => esc_html__(  'Padding', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Post Container Margin Control
        $this->add_responsive_control(
            'post_container_margin',
            [
                'label' => esc_html__(  'Margin', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_section' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'container_background',
                'label' => esc_html__(  'Background', 'plugin-domain' ),
                'types' => [ 'classic', 'gradient', 'video' ],
                'selector' => '{{WRAPPER}} .MCP_post_item',
            ]
        );
        
        // Border Control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'container_border',
                'label' => esc_html__(  'Border', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_post_item',
            ]
        );
        
        // Border Radius Control
        $this->add_responsive_control(
            'container_border_radius',
            [
                'label' => esc_html__(  'Border Radius', 'plugin-domain' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        // Box Shadow Control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'container_box_shadow',
                'label' => esc_html__(  'Box Shadow', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_post_item',
            ]
        );
        
        // Alignment Control
        $this->add_responsive_control(
            'container_alignment',
            [
                'label' => esc_html__(  'Alignment', 'plugin-domain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__(  'Left', 'plugin-domain' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'plugin-domain' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__(  'Right', 'plugin-domain' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Post Block Controls End

        //=========================================================================================================
        
        // Post Item Block Style section Start

        $this->start_controls_section(
            'post_item_block',
            [
                'label' => esc_html__( 'Post Item Block', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'select_post_template' => '', // Only show if select_post_template is not empty
                ],
            ],
            
        );

        // Post Item Width
        $this->add_responsive_control(
            'post_item_width_control',
            [
                'label' => esc_html__( 'Width', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Category Padding Control
        $this->add_responsive_control(
            'post_block_item_padding',
            [
                'label' => esc_html__(  'Padding', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Category Margin Control
        $this->add_responsive_control(
            'post_block_item_margin',
            [
                'label' => esc_html__(  'Margin', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'margin' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        // Post Block Flex  Direction
        $this->add_responsive_control(
            'post_item_flex_direction',
            [
                'label' => esc_html__(  'Direction', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'row' => [
                        'title' => esc_html__(  'Row - Horizontal', 'textdomian' ),
                        'icon' => 'eicon-arrow-right',
                    ],
                    'column' => [
                        'title' => esc_html__(  'Column - Vertical', 'textdomian' ),
                        'icon' => 'eicon-arrow-down',
                    ],
                    'row-reverse' => [
                        'title' => esc_html__(  'Row - Reversed', 'textdomian' ),
                        'icon' => 'eicon-arrow-left',
                    ],
                    'cplumn-reverse' => [
                        'title' => esc_html__(  'Column - Reversed', 'textdomian' ),
                        'icon' => 'eicon-arrow-up',
                    ],
                ],
                'default' => 'row',
                
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'flex-direction: {{VALUE}};',
                ],
            ]
        );

        // Flex wrap Control for Post Item Block
        $this->add_responsive_control(
            'post_item_flex_wrap',
            [
                'label' => esc_html__(  'Wrap', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'wrap' => [
                        'title' => esc_html__(  'wrap', 'textdomian' ),
                        'icon' => 'eicon-wrap',
                    ],
                    'nowrap' => [
                        'title' => esc_html__(  'nowrap', 'textdomian' ),
                        'icon' => 'eicon-nowrap',
                    ],
                    
                ],
                'default' => 'row',
                
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'flex-wrap: {{VALUE}};',
                ],
            ]
        );

        // Control to set the Background of post item Container
        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'post_item_background',
                'label' => esc_html__(  'Background', 'plugin-domain' ),
                'types' => [ 'classic', 'gradient', 'video' ],
                'selector' => '{{WRAPPER}} .MCP_post_item',
            ]
        );
        
        // Post Item Border Control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'post_item_border',
                'label' => esc_html__(  'Border', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_post_item',
            ]
        );
        
        // Post Item Border Radius Control
        $this->add_responsive_control(
            'post_item_border_radius',
            [
                'label' => esc_html__(  'Border Radius', 'plugin-domain' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        
        // Post Item Box Shadow Control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'post_item_box_shadow',
                'label' => esc_html__(  'Box Shadow', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_post_item',
            ]
        );
        // Post Item Alignment Control
        $this->add_responsive_control(
            'post_item_alignment',
            [
                'label' => esc_html__(  'Alignment', 'plugin-domain' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__(  'Left', 'plugin-domain' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'plugin-domain' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__(  'Right', 'plugin-domain' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'center',
                'selectors' => [
                    '{{WRAPPER}} .MCP_post_item' => 'text-align: {{VALUE}};',
                ],
            ]
        );
        
        $this->end_controls_section();

        // Post Item Block Style section End
         
        //=========================================================================================================
        
        // Search Form Control Style
        $this->start_controls_section(
            'search_form_field',
            [
                'label' => esc_html__( 'Search Form', 'textdomain'),
                'tab' =>  \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'cpt_search_form' => 'yes'
                ]
            ]
         );

        // Typography Control for Search Form

         $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'search_value_typography',
				'selector' => '{{WRAPPER}} .MCP_form_field',
			]
         );

        // width Control for searh Form
        $this->add_responsive_control(
            'search_form_field_control',
            [
                'label' => esc_html__( 'Width', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 100,
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_form_field' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        // Padding Control
        $this->add_responsive_control(
            'search_form_field_padding',
            [
                'label' => esc_html__(  'Padding', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_form_field' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Margin Control
        $this->add_responsive_control(
            'search_form_field_margin',
            [
                'label' => esc_html__(  'Margin', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_form_field' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Form Field Color
        $this->add_control(
            'search_form_field_color',
            [
                'label' => esc_html__(  'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .MCP_form_field' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Form Field Background Color Control
        $this->add_control(
            'search_form_field_background_color',
            [
                'label' => esc_html__(  'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .MCP_form_field' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'search_form_border',
                'label' => esc_html__( 'Border', 'textdomain'),
                'selector' => '{{WRAPPER}} .MCP_form_field',
            ]
        );

        // Border Radius Control
        $this->add_responsive_control(
            'searc_form_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .MCP_form_field' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
      
        // Form Field Box Shadow Control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'search_form_fieldbox_shadow',
                'label' => esc_html__(  'Box Shadow', 'plugin-domain' ),
                'selector' => '{{WRAPPER}} .MCP_form_field',
            ]
        );

        $this->end_controls_section();

        //=========================================================================================================

        $this->start_controls_section(
            'pagination_control_section',
            [
                'label' =>  esc_html__(  'Pagination', 'textdomain' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );
        // Load More Button Width
        $this->add_control(
            'pagination_loadmore_button_width',
            [
                'label' => esc_html__( 'Button Width', 'textdomain'),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_load_more_post' => 'width: {{SIZE}}{{UNIT}};',
                ],
                'condition' => [
                    'pagination_method' => [
                        'loadmore'
                    ],
                ],
            ]
        );

        // Pagination Alignment
        $this->add_responsive_control(
            'pagination_block_alignment',
            [
                'label' => esc_html__(  'Alignment', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__(  'Left', 'textdomian' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__(  'Center', 'textdomian' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__(  'Right', 'textdomian' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'justify' => esc_html__(  'Justify', 'textdomian' ),
                        'icon' => 'eicon-text-align-justify',
                    ],
                ],
                'default' => 'left',
                'desktop_default' => 'left',
                'tablet_default' => 'center',
                'mobile_default' => 'center',
                'condition' => [
                    'grid_post_pagination' => [
                        'numbers',
                        'prevandnext',
                        'numprevandnext',
                        
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_pagination' => 'text-align: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post' => 'text-align: {{VALUE}};',
                ],
            ]
        );
       

        $this->start_controls_tabs(
            'pagination_style_tab',
        );

        $this->start_controls_tab(
            'pagination_normal_section',
            [
                'label' => esc_html__( 'Normal', 'textdomain'),
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'pagination_normal_typography',
				'selector' => '{{WRAPPER}} .page-numbers',
                'selector' => '{{WRAPPER}} .MCP_load_more_post',
			]
        );

        // Padding Control
        $this->add_responsive_control(
            'pagination_normal_padding',
            [
                'label' => esc_html__(  'Padding', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .page-numbers' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .MCP_load_more_post' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Margin Control
        $this->add_responsive_control(
            'pagination_normal_margin',
            [
                'label' => esc_html__(  'Margin', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .page-numbers' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .MCP_load_more_post' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Color Control
        $this->add_control(
            'pagination_normal_color',
            [
                'label' => esc_html__(  'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-numbers' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        // Title Background Color Control
        $this->add_control(
            'pagination_normal_background_color',
            [
                'label' => esc_html__(  'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-numbers' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post' => 'background-color: {{VALUE}};',
                ],
            ]
        );
        
        // Color Control
        $this->add_control(
            'pagination_curent_normal_color',
            [
                'label' => esc_html__(  'Current page text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .current' => 'color: {{VALUE}};',
                ],
                'condition' => [
                    'pagination_method' => [
                        'pagereload',
                        'ajax',
                        
                    ],
                ],
            ]
        );

        // Current page Background Color Control
        $this->add_control(
            'pagination_current_background_color',
            [
                'label' => esc_html__(  'Currnet Page Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .current' => 'background-color: {{VALUE}};',
                ],
                'condition' => [
                    'pagination_method' => [
                        'pagereload',
                        'ajax',
                        
                    ],
                ],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'pagination_button_border',
                'label' => esc_html__( 'Image Border', 'textdomain'),
                'selector' => '{{WRAPPER}} .page-numbers',
                'selector' => '{{WRAPPER}} .MCP_load_more_post',
            ]
        );
        $this->add_responsive_control(
            'pagination_button_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'unit' =>'px',
                    'value' => '4',
                ],
                'selectors' => [
                    '{{WRAPPER}} .page-numbers' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .MCP_load_more_post' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
      
        $this->end_controls_tab();

        $this->start_controls_tab(
            'pagination_hover_section',
            [
                'label' => esc_html__( 'Hover', 'textdomain'),
            ]
        );
        

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'pagination_hover_border',
                'label' => esc_html__( 'Image Border', 'textdomain'),
                'selector' => '{{WRAPPER}} .page-numbers:hover',
                'selector' => '{{WRAPPER}} .MCP_load_more_post:hover',
            ]
        );
        // Color Control
        $this->add_control(
            'pagination_hover_color',
            [
                'label' => esc_html__(  'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-numbers:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post:hover span' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post:hover svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        // Title Background Color Control
        $this->add_control(
            'pagination_hover_background_color',
            [
                'label' => esc_html__(  'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .page-numbers:hover' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .MCP_load_more_post:hover' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Image Border Radius Control
        $this->add_responsive_control(
            'pagination_hover_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'selectors' => [
                    '{{WRAPPER}} .page-numbers:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .MCP_load_more_post:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Image Box Shadow Control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'pagination_hover_box_shadow',
                'label' => esc_html__( 'Image Box Shadow', 'textdomain'),
                'selector' => '{{WRAPPER}} .page-numbers:hover',
                'selector' => '{{WRAPPER}} MCP_load_more_post:hover',
            ]
        );

    

        $this->end_controls_tab();

        $this->end_controls_tabs();

        $this->end_controls_section();

        // Pagination Style Control Ends

        //================================================================================================

        // Filter Section Style Control Start

        $this->start_controls_section(
            'filter_section_style',
            [
                'label' =>  esc_html__( 'Filter Section', 'textdomain'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_filter' => 'yes'
                ]
            ]
        );

        // Field Section Width Control
        $this->add_responsive_control(
            'filter_section_width',
            [
                'label' => esc_html__( 'Width', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        // Field Section Height Control
        $this->add_responsive_control(
            'filter_section_height',
            [
                'label' => esc_html__( 'Height', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vh', 'custom' ], // Allow both pixel and percentage inputs
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1200,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 30,
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        // Field Section Padding Control
        $this->add_responsive_control(
            'filter_section_padding',
            [
                'label' => esc_html__(  'Padding', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        // Filter Section Margin Control
        $this->add_responsive_control(
            'filter_section_margin',
            [
                'label' => esc_html__(  'Margin', 'textdomian' ),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em', 'rem', 'vw', 'custom' ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'Parent_category_typography',
                'label' =>  esc_html__(  'Parent Category Typography', 'textdomian' ),
				'selector' => '{{WRAPPER}} .MCP_parent_category_name',
			]
         );
         $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
			[
				'name' => 'child_category_typography',
                'label' =>  esc_html__(  'Child Category Typography', 'textdomian' ),
				'selector' => '{{WRAPPER}} .MCP_child-category',
			]
         );
        // Form Field Color
        $this->add_control(
            'filter_section_color',
            [
                'label' => esc_html__(  'Text Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#000',
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'color: {{VALUE}};',
                ],
            ]
        );

        // Form Field Background Color Control
        $this->add_control(
            'filter_section_background_color',
            [
                'label' => esc_html__(  'Background Color', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '#fff',
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // Filter Section Border Group Control
        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'filter_section_border',
                'label' => esc_html__( 'Border', 'textdomain'),
                'selector' => '{{WRAPPER}} .MCP_product_filtered_form',
            ]
        );

        // Border Radius Control
        $this->add_responsive_control(
            'filter_section_border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'textdomain'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'unit' =>'px',
                    'value' => '4',
                ],
                'selectors' => [
                    '{{WRAPPER}} .MCP_product_filtered_form' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
      
        // Form Field Box Shadow Control
        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'filter_section_fieldbox_shadow',
                'label' => esc_html__(  'Box Shadow', 'plugin-domain' ),
                'default' => [
                    'horizontal' => '0',    
                    'vertical' => '2',      
                    'blur' => '5',          
                    'spread' => '0',        
                    'color' => 'rgba(0, 0, 0, 0.25)',
                    'position' => 'normal',
                ],
                'selector' => '{{WRAPPER}} .MCP_product_filtered_form',
            ]
        );

        $this->end_controls_section();

        // Filter Section Style Control End
    }

    protected function render() {

        $settings = $this->get_settings_for_display();
        $post_type = $settings['post_type'];
        $posts_per_page = $settings['posts_per_page'];
        $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
        $orderby = $this->get_settings('post_orderby');
        $order = $this->get_settings('post_order');
        $grid_post_pagination = $settings['grid_post_pagination'];
        $show_filter = $settings['show_filter'];
        $show_search_form = $settings['cpt_search_form'];
        $pagination_method = $settings['pagination_method'];
        $grid_post_pagination = $settings['grid_post_pagination'];
        $loadmore_button_text = $settings['pagination_loadMore_text'];
        $loadmore_button_icon = $settings['pagination_loadMore_icon'];
        $template_id = $settings['select_post_template'];
        $format = '';
        $previous = '';
        $next = '';
        
        // Display Search Form
        if($show_search_form == 'yes'):
            $this-> cpt_search_form();
        endif;
        
        $args = array(
            'post_type' => $post_type,
            'posts_per_page' => $posts_per_page,
            'paged' => $paged,
            'orderby' => $orderby,
            'order' => $order,
        );
        $atts = array();

        if(!empty($post_type)):
            $atts['post_type'] = $post_type;
        endif;

        if(!empty($posts_per_page)):
            $atts['posts_per_page'] = $posts_per_page;
        endif;
         
        if(!empty($orderby)):
            $atts['orderby'] = $orderby;
        endif;

        if(!empty($order)):
            $atts['order'] = $order;
        endif;

        if(!empty($template_id)):
            $atts['template'] = $template_id;
        endif;

        if(!empty($pagination_method)):
            $atts['pagination'] = $pagination_method;
        endif;

        if(!empty($grid_post_pagination)):
            $atts['grid_post_pagination'] = $grid_post_pagination;
        endif;

        if(!empty($loadmore_button_text)):
            $atts['loadmore_button_text'] = $loadmore_button_text;
        endif;

        if(!empty($loadmore_button_icon)):
            $atts['loadmore_button_icon'] = $loadmore_button_icon;
        endif;
       
        // Convert the category array into string
        if($p_category){
            $category_count = count($p_category);
            foreach($p_category as $index => $category){
                $category_name .= $category->name;
                if($index < $category_count - 1){
                    $category_name .= ', ';
                }
            }
        }
        
        // Convert the tag array into string
        if($p_tag){
            $tag_count = count($p_tag);
            foreach($p_tag as $index => $tag){
                $tag_name .= $tag->name;
                if($index < $tag_count - 1){
                    $tag_name .= ', ';
                }
            }
        }
        $query = new \WP_Query($args);
        ?>
        
        <div class="<?php echo All_CPT_Plugin;?>_section grid-post-slider" data-atts='<?php echo json_encode($atts); ?>'>
            <div class="<?php echo All_CPT_Plugin;?>_col-left"  <?php if($show_filter != 'yes'){ echo ''; }?>>
                <div class="<?php echo All_CPT_Plugin;?>_post_section">
                    <?php
                    if ($query->have_posts()):
                        while ($query->have_posts()) : $query->the_post();
                        if(!empty($template_id)):
                            $shortcode = '[elementor-template id="'.$template_id.'"]';
                            echo do_shortcode($shortcode);
                        else:
                            ?>
                            <div class="<?php echo All_CPT_Plugin;?>_post_item">
                                <div class= "<?php echo All_CPT_Plugin;?>_post_image">
                                    <?php echo get_the_post_thumbnail();?>
                                </div>
                                <div class = "<?php echo All_CPT_Plugin;?>_post_content">
                                    <div class = "<?php echo All_CPT_Plugin;?>_post_content">
                                        <p class="<?php echo All_CPT_Plugin;?>_product_date"><?php echo get_the_date('F j Y');?></p>
                                        <p class="<?php echo All_CPT_Plugin;?>_product_author"><?php echo  get_the_author(); ?></p>
                                        <h3 class="<?php echo All_CPT_Plugin;?>_product_title" ><?php echo get_the_title();?></h3>
                                        <p class="<?php echo All_CPT_Plugin;?>_product_excerpt" ><?php $content = get_the_content(); echo wp_trim_words($content, '4', '...');?></p>
                                        <p class="<?php echo All_CPT_Plugin;?>_product_tag" ><?php echo $tag_name; ?></p>
                                        <p class="<?php echo All_CPT_Plugin;?>_product_category" ><?php echo $category_name; ?></p>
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
                        endwhile; ?>
                    <?php else: ?>
                        <p><?php _e('No posts found', 'textdomain'); ?></p>
                    <?php endif; ?>
                </div>
                <?php
                    if ($grid_post_pagination == 'numbers'):
                        $format = '?paged=%#%';
                        $previous = false;
                        $next = false;
                        $prev_next = false;
                    elseif ($grid_post_pagination == 'prevandnext'):
                        $format = '';
                        $previous = esc_html__( 'Previous');
                        $next = esc_html__( 'Next');
                        $prev_next = true;
                    elseif ($grid_post_pagination == 'numprevandnext'):
                        $format = '?paged=%#%';
                        $previous = esc_html__( 'Previous');
                        $next = esc_html__( 'Next');
                        $prev_next = true;
                    endif;
                ?>
                <?php 
                if($grid_post_pagination != "none" && $pagination_method !== "loadmore"):
                    echo '<div class="'.All_CPT_Plugin.'_pagination">';
                    echo paginate_links(array(
                            'format' => $format,
                            'current' => max(1, $paged),
                            'total' => $query->max_num_pages,
                            'type' => array(),
                            'prev_text' => $previous,
                            'next_text' => $next,
                            'prev_next' => $prev_next,
                            'screen_text_reader'=> esc_html__(  'Post Navigation'),
                        ));
                    echo '</div>';
                else:
                    ?>
                    <div class="MCP_load_more_post" style="display:flex;align-items:center;">
                        <span><?php echo $loadmore_button_text;?></span>
                        <span style="width:1em;"><?php \Elementor\Icons_Manager::render_icon( $settings['pagination_loadMore_icon'], [ 'aria-hidden' => 'true' ] ); ?></span>
                    </div>
                    <?php
                endif;?>
            </div>
            <?php if($show_filter == 'yes'):?>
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
                                <div class="accordion-item-header <?php echo All_CPT_Plugin;?>_parent-category" data-parent-id="<?php echo $parent_category->term_id;?>">
                                <input type="checkbox" name="filter_parent_category[]" class="filter_parent_category" value="<?php echo $parent_category->name ?>">
                                    <p class="<?php echo All_CPT_Plugin;?>_parent_category_name"><?php echo ucfirst($parent_category->name);?></p>
                                </input>
                                </div>
                                <div class="accordion-item-body <?php echo All_CPT_Plugin;?>_child_categories">
                                    <div class="accordion-item-body-content <?php echo All_CPT_Plugin;?>_child_categories">
                                        <?php
                                            if (isset($child_categories[$parent_category->term_id])) {
                                                foreach ($child_categories[$parent_category->term_id] as $child_category) {
                                                    echo '<p class="'.All_CPT_Plugin.'_child-category"><input type="checkbox" value="' . ucfirst($child_category->name) . '" name="filter_child_class[]"><span>' . ucfirst($child_category->name) . '</span></input></p>';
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
            <?php endif;?>
        </div>
        <?php
      
        wp_reset_postdata();
    }
    
    // To fetch all The Post tpe of the Project
    protected function get_post_types() {
        $post_types = get_post_types(array('public' => true), 'objects');
        $options = array();

        foreach ($post_types as $post_type) {
            $post_type_name = strtolower($post_type->labels->singular_name);
            if(($post_type_name == 'page' || $post_type_name == 'media' || $post_type_name == 'template' || $post_type_name == 'floating element') == 0){
                $options[$post_type->name] = $post_type_name;
            }
        }

        return $options;
    }

    // To return the limit description of particular post type
    private function print_first_10_words($s) {
        $words = explode(' ', $s);
        
        if (count($words) > 10) {
            $first_10_words = array_slice($words, 0, 10);
            echo implode(' ', $first_10_words).'...';
        } 
        else {
            echo $s;
        }
    }

    // Product Search Form
    private function cpt_search_form(){
        ?>
        <div class= "<?php echo All_CPT_Plugin;?>_search-form">
            <form>
                <input type="text" name="product-search-form" id="product-search-form" placeholder="Search Your product" class="<?php echo All_CPT_Plugin;?>_form_field">
            </form>
        </div>
        <?php
    }
    
    // Fetch all The Elementor Template
    private function get_elementor_templates() {
        $templates = \Elementor\Plugin::$instance->templates_manager->get_source( 'local' )->get_items();
        $object = array();
        foreach ($templates as $template) {
            $object[$template['template_id']] = $template['title'];
        }
        return $object;
    }
    
}
