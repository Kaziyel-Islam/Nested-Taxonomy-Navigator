<?php

namespace Kaz_Ntn_Elementor_Widgets\Widgets;

if ( ! defined( 'ABSPATH' ) ) exit;

use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;

class Ntn_Widget extends Widget_Base {

    public function get_name() {
        return 'kaz_ntn_widget';
    }

    public function get_title() {
        return __( 'Nested Taxonomy Navigator', NTN_TEXTDOMAIN );
    }

    public function get_icon() {
        return 'eicon-posts-grid';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {
        // =========================
        // Query Section
        // =========================
        $this->start_controls_section(
            'section_query',
            [ 'label' => __( 'Query Settings', NTN_TEXTDOMAIN ) ]
        );

        // Taxonomy Select
        $this->add_control(
            'taxonomy',
            [
                'label' => __( 'Select Taxonomy', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::SELECT,
                'options' => $this->get_taxonomy_options(),
                'default' => 'category',
            ]
        );

        // Nested Depth
        $this->add_control(
            'nested_depth',
            [
                'label' => __( 'Nested Depth', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 5,
                'step' => 1,
                'default' => 0,
                'description' => __( '0 = only parent terms, 1 = include 1 level of children, etc.', NTN_TEXTDOMAIN ),
            ]
        );

     $this->start_controls_tabs('terms_tabs');

        // Include Terms Tab
        $this->start_controls_tab('include_tab', ['label' => 'Include Terms']);
            $this->add_control(
                'include_terms',
                [
                    'label' => __( 'Include Terms (IDs comma-separated)', NTN_TEXTDOMAIN ),
                    'type' => Controls_Manager::TEXTAREA,
                    'rows' => 2,
                    'default' => '',
                ]
            );
        $this->end_controls_tab();

        // Exclude Terms Tab
        $this->start_controls_tab('exclude_tab', ['label' => 'Exclude Terms']);
            $this->add_control(
                'exclude_terms',
                [
                    'label' => __( 'Exclude Terms (IDs comma-separated)', NTN_TEXTDOMAIN ),
                    'type' => Controls_Manager::TEXTAREA,
                    'rows' => 2,
                    'default' => '',
                ]
            );
        $this->end_controls_tab();

    $this->end_controls_tabs();

        // Show Count
        $this->add_control(
            'show_count',
            [
                'label' => __( 'Show Post/Product Count', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );
    
        // Hide Empty Terms
        $this->add_control(
            'hide_empty',
            [
                'label' => __( 'Hide Empty Terms', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => 'Yes',
                'label_off' => 'No',
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        // Order by
        $this->add_control(
            'orderby',
            [
                'label' => __( 'Order By', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'name' => 'Name',
                    'slug' => 'Slug',
                    'count' => 'Count',
                    'id' => 'ID',
                ],
                'default' => 'name',
            ]
        );

        // Order
        $this->add_control(
            'order',
            [
                'label' => __( 'Order', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'ASC' => 'Ascending',
                    'DESC' => 'Descending',
                ],
                'default' => 'ASC',
            ]
        );

        // Limit
        $this->add_control(
            'limit',
            [
                'label' => __( 'Limit Terms', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
                'default' => 0,
                'description' => __( '0 = show all', NTN_TEXTDOMAIN ),
            ]
        );

        // Offset
        $this->add_control(
            'offset',
            [
                'label' => __( 'Offset Terms', NTN_TEXTDOMAIN ),
                'type' => Controls_Manager::NUMBER,
                'min' => 0,
                'step' => 1,
                'default' => 0,
            ]
        );

        $this->end_controls_section();

// =========================
// Layout Section (Responsive)
// =========================
    $this->start_controls_section(
        'section_layout',
        [ 'label' => __( 'Layout Settings', NTN_TEXTDOMAIN ) ]
    );

    // Grid Columns (Responsive)
    $this->add_responsive_control(
        'gridd_columns',
        [
            'label' => __( 'Grid Columns', NTN_TEXTDOMAIN ),
            'type' => Controls_Manager::NUMBER,
            'min' => 1,
            'max' => 10,
            'default' => 3,
            'tablet_default' => 2,
            'mobile_default' => 1,
        ]
    );

    // Item Width
    $this->add_responsive_control(
        'item_width',
        [
            'label' => __( 'Item Width', NTN_TEXTDOMAIN ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ '%', 'px' ],
            'default' => [ 'size' => 100, 'unit' => '%' ],
            'range' => [
                '%' => [ 'min' => 10, 'max' => 100 ],
                'px' => [ 'min' => 50, 'max' => 600 ],
            ],
        ]
    );

    // Item Height
    $this->add_responsive_control(
        'item_height',
        [
            'label' => __( 'Item Height', NTN_TEXTDOMAIN ),
            'type' => Controls_Manager::SLIDER,
            'size_units' => [ 'px', '%' ],
            'default' => [ 'size' => null, 'unit' => 'px' ],
            'range' => [
                'px' => [ 'min' => 50, 'max' => 600 ],
            ],
        ]
    );

    // Horizontal Alignment (Responsive)
    $this->add_responsive_control(
        'content_alignment',
        [
            'label' => __( 'Horizontal Alignment', NTN_TEXTDOMAIN ),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => [ 'title' => __( 'Left', NTN_TEXTDOMAIN ), 'icon' => 'eicon-h-align-left' ],
                'center'     => [ 'title' => __( 'Center', NTN_TEXTDOMAIN ), 'icon' => 'eicon-h-align-center' ],
                'flex-end'   => [ 'title' => __( 'Right', NTN_TEXTDOMAIN ), 'icon' => 'eicon-h-align-right' ],
            ],
            'default' => 'center',
        ]
    );

    // Vertical Alignment (Responsive)
    $this->add_responsive_control(
        'vertical_alignment',
        [
            'label' => __( 'Vertical Alignment', NTN_TEXTDOMAIN ),
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'flex-start' => [ 'title' => __( 'Top', NTN_TEXTDOMAIN ), 'icon' => 'eicon-v-align-top' ],
                'center'     => [ 'title' => __( 'Middle', NTN_TEXTDOMAIN ), 'icon' => 'eicon-v-align-middle' ],
                'flex-end'   => [ 'title' => __( 'Bottom', NTN_TEXTDOMAIN ), 'icon' => 'eicon-v-align-bottom' ],
            ],
            'default' => 'center',
        ]
    );

    $this->end_controls_section();

    // images

    $this->start_controls_section(

    'section_images',
    [
        'label' => __( 'Images', NTN_TEXTDOMAIN ),
        'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
    ]
    );

    $this->add_control(
    'show_image',
    [
        'label' => __( 'Show Image', NTN_TEXTDOMAIN),
        'type' => \Elementor\Controls_Manager::SWITCHER,
        'label_on' => __( 'Yes', NTN_TEXTDOMAIN),
        'label_off' => __( 'No', NTN_TEXTDOMAIN ),
        'default' => 'no',
    ]
    );

    $this->add_control(
        'termm_image',
        [
            'label' => __( 'Dynamic Term Image', NTN_TEXTDOMAIN),
            'type' => \Elementor\Controls_Manager::MEDIA,
            'dynamic' => [
                'active' => true,
            ],
            'condition' => [
                'show_image' => 'yes',
            ],
        ]
    );


    $this->add_control(
        'image_as_bg',
        [
            'label' => __( 'Image as Background?', NTN_TEXTDOMAIN),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'label_on' => __( 'Yes', NTN_TEXTDOMAIN ),
            'label_off' => __( 'No', NTN_TEXTDOMAIN ),
            'default' => 'no',
            'condition' => [
                'show_image' => 'yes',
            ],
        ]
    );



    $this->end_controls_section();


    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Get top-level terms
        $args = [
            'taxonomy' => $settings['taxonomy'],
            'parent' => 0,
            'hide_empty' => $settings['hide_empty'] === 'yes' ? true : false,
            'orderby' => $settings['orderby'],
            'order' => $settings['order'],
        ];

        if ( ! empty( $settings['include_terms'] ) ) {
            $args['include'] = array_map('trim', explode(',', $settings['include_terms']));
        }

        if ( ! empty( $settings['exclude_terms'] ) ) {
            $args['exclude'] = array_map('trim', explode(',', $settings['exclude_terms']));
        }

        if ( ! empty( $settings['limit'] ) ) {
            $args['number'] = intval( $settings['limit'] );
        }

        if ( ! empty( $settings['offset'] ) ) {
            $args['offset'] = intval( $settings['offset'] );
        }

        $terms = get_terms( $args );

        $grid_columns = $settings['gridd_columns'] ?: 3;

        $grid_style = 'display:grid;grid-gap:20px;';

        $grid_style .= 'grid-template-columns:repeat(' . intval($grid_columns) . ', 1fr);';

        $item_width = isset($settings['item_width']['size']) ? $settings['item_width']['size'] . $settings['item_width']['unit'] : '100%';
        $item_height = isset($settings['item_height']['size']) ? $settings['item_height']['size'] . $settings['item_height']['unit'] : 'auto';

        $justify = $settings['content_alignment'] ?: 'center';
        $align = $settings['vertical_alignment'] ?: 'center';

        $item_style = 'width:' . esc_attr($item_width) . ';height:' . esc_attr($item_height) . ';';
        $item_style .= 'display:flex;justify-content:' . esc_attr($justify) . ';align-items:' . esc_attr($align) . ';text-align:center;';

        if ( $settings['show_image'] === 'yes' ) {

            if (!empty($settings['termm_image']['id'])) {
                $image_url = wp_get_attachment_url($settings['termm_image']['id']);
            } elseif (!empty($settings['termm_image']['url'])) {
                $image_url = $settings['termm_image']['url'];
            }
        }


        echo '<div class="ntn-widget">';


        if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
            echo '<ul class="NTN_TEXTDOMAIN-terms" style="' . esc_attr($grid_style) . ' ">';
            foreach ( $terms as $term ) {

                 $count_display = ($settings['show_count'] === 'yes') ? ' (' . intval($term->count) . ')' : '';

                  // Default: static image from control
                  
                    if ( ! empty( $settings['termm_image']['id'] ) ) {
                        $image_url = wp_get_attachment_url( $settings['termm_image']['id'] );
                    } elseif ( ! empty( $settings['termm_image']['url'] ) ) {
                        $image_url = $settings['termm_image']['url'];
                    }

                    // If dynamic tag is active, evaluate it for this term
                    if ( isset( $settings['termm_image']['__dynamic__'] ) && $settings['termm_image']['__dynamic__'] ) {
                        $image_url = ElementorPlugin::$instance->dynamic_tags->get_dynamic_value(
                            $settings['termm_image'],
                            [ 'term' => $term ] // pass current term context
                        );
                    }

                echo '<li style="' . $item_style . '">';
                        echo '<a href="' . esc_url(get_term_link($term)) . '">';
                        if ( $settings['image_as_bg'] === 'yes' && $image_url ) {
                            echo '<div class="ntn-term-image" style="background-image:url(' . esc_url($image_url) . '); background-size:cover">';
                            echo '<div class="ntn-term-text" style="display:flex; justify-content:center; align-items:center;">' . esc_html($term->name . $count_display) . '</div>';
                            echo '</div>';

                        }else{
                            echo '<div class="ntn-term-image"><img style="width:100%" src="' . esc_url($image_url) . '" alt="' . esc_attr($term->name) . '"></div>';
                            echo '<div class="ntn-term-text" style="display:flex; justify-content:center; align-items:center;">' . esc_html($term->name . $count_display) . '</div>';
                        };

                        echo '</a>';
                      echo '</li>';

            }
            echo '</ul>';
        } else {
            echo '<p>' . esc_html__( 'No terms found.', NTN_TEXTDOMAIN ) . '</p>';
        }

        echo '</div>';
    }

    protected function get_taxonomy_options() {
        $taxonomies = get_taxonomies( [ 'public' => true ], 'objects' );
        $options = [];
        foreach ( $taxonomies as $tax ) {
            $options[ $tax->name ] = $tax->label;
        }
        return $options;
    }






}
