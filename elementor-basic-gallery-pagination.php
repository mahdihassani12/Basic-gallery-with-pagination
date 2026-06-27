<?php
/**
 * Plugin Name: Elementor Basic Gallery Pagination
 * Description: Adds an Elementor Basic Gallery-style widget with real pagination. Only the first page images render/load initially.
 * Version: 1.0.0
 * Author: Mahdi Hassani
 * Text Domain: ebgp
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class EBGP_Plugin {
    const VERSION = '1.0.0';
    const SLUG = 'elementor-basic-gallery-pagination';

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
        add_action( 'wp_ajax_ebgp_gallery_page', [ $this, 'ajax_gallery_page' ] );
        add_action( 'wp_ajax_nopriv_ebgp_gallery_page', [ $this, 'ajax_gallery_page' ] );
    }

    public function init() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'missing_elementor_notice' ] );
            return;
        }

        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );
        add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_assets' ] );
        add_action( 'elementor/frontend/after_register_styles', [ $this, 'register_assets' ] );
    }

    public function missing_elementor_notice() {
        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'Elementor Basic Gallery Pagination requires Elementor to be installed and active.', 'ebgp' ) . '</p></div>';
    }

    public function register_assets() {
        wp_register_style(
            'ebgp-gallery',
            plugins_url( 'assets/css/gallery.css', __FILE__ ),
            [],
            self::VERSION
        );

        wp_register_script(
            'ebgp-gallery',
            plugins_url( 'assets/js/gallery.js', __FILE__ ),
            [ 'jquery' ],
            self::VERSION,
            true
        );

        wp_localize_script(
            'ebgp-gallery',
            'EBGPGallery',
            [
                'ajaxUrl' => admin_url( 'admin-ajax.php' ),
                'nonce'   => wp_create_nonce( 'ebgp_gallery_nonce' ),
            ]
        );
    }

    public function register_widgets( $widgets_manager ) {
        require_once __DIR__ . '/includes/class-ebgp-widget-gallery.php';
        $widgets_manager->register( new \EBGP_Widget_Gallery() );
    }

    public static function render_gallery_items( $ids, $args = [] ) {
        $defaults = [
            'image_size'     => 'medium_large',
            'link_to'        => 'file',
            'open_lightbox'  => 'yes',
            'gallery_id'     => 'ebgp-gallery',
            'image_title'    => '',
        ];
        $args = wp_parse_args( $args, $defaults );

        $html = '';
        foreach ( $ids as $id ) {
            $id = absint( $id );
            if ( ! $id ) {
                continue;
            }

            $image = wp_get_attachment_image( $id, $args['image_size'], false, [
                'class'   => 'ebgp-gallery__image',
                'loading' => 'lazy',
            ] );

            if ( ! $image ) {
                continue;
            }

            $caption = '';
            if ( 'caption' === $args['image_title'] ) {
                $caption_text = wp_get_attachment_caption( $id );
                if ( $caption_text ) {
                    $caption = '<figcaption class="ebgp-gallery__caption">' . esc_html( $caption_text ) . '</figcaption>';
                }
            }

            $item_inner = $image . $caption;

            if ( 'file' === $args['link_to'] ) {
                $url = wp_get_attachment_image_url( $id, 'full' );
                if ( $url ) {
                    $lightbox_attrs = '';
                    if ( 'yes' === $args['open_lightbox'] ) {
                        $lightbox_attrs = ' data-elementor-open-lightbox="yes" data-elementor-lightbox-slideshow="' . esc_attr( $args['gallery_id'] ) . '"';
                    }
                    $item_inner = '<a class="ebgp-gallery__link" href="' . esc_url( $url ) . '"' . $lightbox_attrs . '>' . $item_inner . '</a>';
                }
            }

            $html .= '<figure class="ebgp-gallery__item">' . $item_inner . '</figure>';
        }

        return $html;
    }

    public function ajax_gallery_page() {
        check_ajax_referer( 'ebgp_gallery_nonce', 'nonce' );

        $ids = isset( $_POST['ids'] ) ? (array) $_POST['ids'] : [];
        $ids = array_values( array_filter( array_map( 'absint', $ids ) ) );

        $page     = isset( $_POST['page'] ) ? max( 1, absint( $_POST['page'] ) ) : 1;
        $per_page = isset( $_POST['perPage'] ) ? max( 1, min( 100, absint( $_POST['perPage'] ) ) ) : 20;
        $offset   = ( $page - 1 ) * $per_page;
        $page_ids = array_slice( $ids, $offset, $per_page );

        $allowed_sizes = get_intermediate_image_sizes();
        $allowed_sizes[] = 'full';
        $image_size = isset( $_POST['imageSize'] ) ? sanitize_key( wp_unslash( $_POST['imageSize'] ) ) : 'medium_large';
        if ( ! in_array( $image_size, $allowed_sizes, true ) ) {
            $image_size = 'medium_large';
        }

        $link_to = isset( $_POST['linkTo'] ) ? sanitize_key( wp_unslash( $_POST['linkTo'] ) ) : 'file';
        if ( ! in_array( $link_to, [ 'file', 'none' ], true ) ) {
            $link_to = 'file';
        }

        $open_lightbox = isset( $_POST['openLightbox'] ) && 'yes' === sanitize_key( wp_unslash( $_POST['openLightbox'] ) ) ? 'yes' : 'no';
        $image_title = isset( $_POST['imageTitle'] ) ? sanitize_key( wp_unslash( $_POST['imageTitle'] ) ) : '';
        if ( ! in_array( $image_title, [ '', 'caption' ], true ) ) {
            $image_title = '';
        }

        wp_send_json_success( [
            'html' => self::render_gallery_items( $page_ids, [
                'image_size'    => $image_size,
                'link_to'       => $link_to,
                'open_lightbox' => $open_lightbox,
                'gallery_id'    => 'ebgp-' . md5( implode( ',', $ids ) ),
                'image_title'   => $image_title,
            ] ),
        ] );
    }
}

EBGP_Plugin::instance();
