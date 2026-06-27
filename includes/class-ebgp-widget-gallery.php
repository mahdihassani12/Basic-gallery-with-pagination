<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class EBGP_Widget_Gallery extends \Elementor\Widget_Base {
    public function get_name() {
        return 'ebgp_basic_gallery_pagination';
    }

    public function get_title() {
        return esc_html__( 'Basic Gallery Pagination', 'ebgp' );
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return [ 'basic' ];
    }

    public function get_keywords() {
        return [ 'gallery', 'image', 'pagination', 'basic gallery' ];
    }

    public function get_style_depends() {
        return [ 'ebgp-gallery' ];
    }

    public function get_script_depends() {
        return [ 'ebgp-gallery' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_gallery',
            [ 'label' => esc_html__( 'Image Gallery', 'ebgp' ) ]
        );

        $this->add_control(
            'gallery',
            [
                'label'   => esc_html__( 'Add Images', 'ebgp' ),
                'type'    => \Elementor\Controls_Manager::GALLERY,
                'default' => [],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Image_Size::get_type(),
            [
                'name'    => 'thumbnail',
                'exclude' => [ 'custom' ],
                'include' => [],
                'default' => 'medium_large',
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label'   => esc_html__( 'Columns', 'ebgp' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '4',
                'tablet_default' => '3',
                'mobile_default' => '2',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                    '7' => '7',
                    '8' => '8',
                ],
                'selectors' => [
                    '{{WRAPPER}} .ebgp-gallery__grid' => '--ebgp-columns: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link_to',
            [
                'label'   => esc_html__( 'Link', 'ebgp' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'file',
                'options' => [
                    'file' => esc_html__( 'Media File', 'ebgp' ),
                    'none' => esc_html__( 'None', 'ebgp' ),
                ],
            ]
        );

        $this->add_control(
            'open_lightbox',
            [
                'label'        => esc_html__( 'Lightbox', 'ebgp' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Yes', 'ebgp' ),
                'label_off'    => esc_html__( 'No', 'ebgp' ),
                'return_value' => 'yes',
                'default'      => 'yes',
                'condition'    => [ 'link_to' => 'file' ],
            ]
        );

        $this->add_control(
            'image_title',
            [
                'label'   => esc_html__( 'Caption', 'ebgp' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => '',
                'options' => [
                    ''        => esc_html__( 'None', 'ebgp' ),
                    'caption' => esc_html__( 'Attachment Caption', 'ebgp' ),
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_pagination',
            [ 'label' => esc_html__( 'Pagination', 'ebgp' ) ]
        );

        $this->add_control(
            'items_per_page',
            [
                'label'       => esc_html__( 'Items Per Page', 'ebgp' ),
                'type'        => \Elementor\Controls_Manager::NUMBER,
                'min'         => 1,
                'max'         => 100,
                'step'        => 1,
                'default'     => 20,
                'description' => esc_html__( 'Only this number of images is rendered on first load.', 'ebgp' ),
            ]
        );

        $this->add_control(
            'pagination_position',
            [
                'label'   => esc_html__( 'Position', 'ebgp' ),
                'type'    => \Elementor\Controls_Manager::SELECT,
                'default' => 'center',
                'options' => [
                    'left'   => esc_html__( 'Left', 'ebgp' ),
                    'center' => esc_html__( 'Center', 'ebgp' ),
                    'right'  => esc_html__( 'Right', 'ebgp' ),
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__( 'Gallery', 'ebgp' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => esc_html__( 'Gap', 'ebgp' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
                'default' => [ 'size' => 10, 'unit' => 'px' ],
                'selectors' => [
                    '{{WRAPPER}} .ebgp-gallery__grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => esc_html__( 'Border Radius', 'ebgp' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [ 'min' => 0, 'max' => 100 ],
                    '%'  => [ 'min' => 0, 'max' => 50 ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .ebgp-gallery__image' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_pagination_style',
            [
                'label' => esc_html__( 'Pagination', 'ebgp' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'pagination_gap',
            [
                'label' => esc_html__( 'Top Spacing', 'ebgp' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [ 'px' => [ 'min' => 0, 'max' => 80 ] ],
                'default' => [ 'size' => 20, 'unit' => 'px' ],
                'selectors' => [
                    '{{WRAPPER}} .ebgp-gallery__pagination' => 'margin-top: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'pagination_active_color',
            [
                'label' => esc_html__( 'Active Color', 'ebgp' ),
                'type' => \Elementor\Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .ebgp-gallery__page.is-active' => 'background-color: {{VALUE}}; border-color: {{VALUE}}; color: #fff;',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $gallery = ! empty( $settings['gallery'] ) && is_array( $settings['gallery'] ) ? $settings['gallery'] : [];
        $ids = [];

        foreach ( $gallery as $image ) {
            if ( ! empty( $image['id'] ) ) {
                $ids[] = absint( $image['id'] );
            }
        }

        if ( empty( $ids ) ) {
            if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                echo '<p>' . esc_html__( 'Please add images to the gallery.', 'ebgp' ) . '</p>';
            }
            return;
        }

        $per_page = ! empty( $settings['items_per_page'] ) ? max( 1, absint( $settings['items_per_page'] ) ) : 20;
        $first_page_ids = array_slice( $ids, 0, $per_page );
        $total_pages = (int) ceil( count( $ids ) / $per_page );
        $image_size = ! empty( $settings['thumbnail_size'] ) ? sanitize_key( $settings['thumbnail_size'] ) : 'medium_large';
        $link_to = ! empty( $settings['link_to'] ) ? sanitize_key( $settings['link_to'] ) : 'file';
        $open_lightbox = ! empty( $settings['open_lightbox'] ) ? sanitize_key( $settings['open_lightbox'] ) : 'no';
        $image_title = ! empty( $settings['image_title'] ) ? sanitize_key( $settings['image_title'] ) : '';
        $position = ! empty( $settings['pagination_position'] ) ? sanitize_key( $settings['pagination_position'] ) : 'center';
        $gallery_uid = 'ebgp-' . esc_attr( $this->get_id() );

        $wrapper_attrs = [
            'class' => 'ebgp-gallery ebgp-gallery--pagination-' . $position,
            'data-ids' => wp_json_encode( $ids ),
            'data-per-page' => $per_page,
            'data-total-pages' => $total_pages,
            'data-image-size' => $image_size,
            'data-link-to' => $link_to,
            'data-open-lightbox' => $open_lightbox,
            'data-image-title' => $image_title,
        ];

        echo '<div';
        foreach ( $wrapper_attrs as $key => $value ) {
            echo ' ' . esc_attr( $key ) . "='" . esc_attr( $value ) . "'";
        }
        echo '>';

        echo '<div class="ebgp-gallery__grid" aria-live="polite">';
        echo EBGP_Plugin::render_gallery_items( $first_page_ids, [
            'image_size'    => $image_size,
            'link_to'       => $link_to,
            'open_lightbox' => $open_lightbox,
            'gallery_id'    => $gallery_uid,
            'image_title'   => $image_title,
        ] );
        echo '</div>';

        if ( $total_pages > 1 ) {
            echo '<nav class="ebgp-gallery__pagination" aria-label="' . esc_attr__( 'Gallery pagination', 'ebgp' ) . '">';
            for ( $i = 1; $i <= $total_pages; $i++ ) {
                $active = 1 === $i ? ' is-active' : '';
                echo '<button type="button" class="ebgp-gallery__page' . esc_attr( $active ) . '" data-page="' . esc_attr( $i ) . '" aria-label="' . esc_attr( sprintf( __( 'Page %d', 'ebgp' ), $i ) ) . '">' . esc_html( $i ) . '</button>';
            }
            echo '</nav>';
        }

        echo '</div>';
    }
}
