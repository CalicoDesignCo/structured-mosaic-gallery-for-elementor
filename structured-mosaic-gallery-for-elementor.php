<?php
/**
 * Plugin Name: Structured Mosaic Gallery for Elementor
 * Description: Adds a geometric mosaic gallery widget to Elementor with batch image upload, layout presets, responsive columns, structured image ratios, captions, lightbox, hover effects, and global image borders.
 * Version: 1.7.0
 * Plugin URI: https://github.com/CalicoDesignCo/structured-mosaic-gallery-for-elementor
 * Update URI: https://github.com/CalicoDesignCo/structured-mosaic-gallery-for-elementor
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Calico Design
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: structured-mosaic-gallery
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'SMGFE_VERSION', '1.7.0' );
define( 'SMGFE_PATH', plugin_dir_path( __FILE__ ) );
define( 'SMGFE_URL', plugin_dir_url( __FILE__ ) );

require_once SMGFE_PATH . 'includes/class-smgfe-updater.php';
SMGFE_Updater::register( __FILE__ );

final class SMGFE_Plugin {

    public function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    public function init() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'missing_elementor_notice' ] );
            return;
        }

        add_action( 'wp_enqueue_scripts', [ $this, 'register_assets' ] );
        add_action( 'elementor/widgets/register', [ $this, 'register_widget' ] );
    }

    public function missing_elementor_notice() {
        echo '<div class="notice notice-warning"><p><strong>Structured Mosaic Gallery for Elementor</strong> requires Elementor to be installed and active.</p></div>';
    }

    public function register_assets() {
        wp_register_style(
            'smgfe-style',
            SMGFE_URL . 'assets/css/structured-mosaic-gallery.css',
            [],
            SMGFE_VERSION
        );

        wp_register_script(
            'smgfe-script',
            SMGFE_URL . 'assets/js/structured-mosaic-gallery.js',
            [],
            SMGFE_VERSION,
            true
        );
    }

    public function register_widget( $widgets_manager ) {
        require_once SMGFE_PATH . 'includes/widget.php';
        $widgets_manager->register( new SMGFE_Structured_Mosaic_Gallery_Widget() );
    }
}

new SMGFE_Plugin();
