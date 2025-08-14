<?php
/**
 * Onward Lab
 *
 * @package           OnwardLab
 * @author            OnwardLab
 * @copyright         2023 OnwardLab
 * @license           MIT
 *
 * @wordpress-plugin
 * Plugin Name:       Onward Lab
 * Plugin URI:        https://github.com/onwardlab/onward-all-lab
 * Description:       A WordPress plugin with conditional settings and CDN loading.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      8.0
 * Author:            OnwardLab
 * Author URI:        https://github.com/onwardlab
 * Text Domain:       onward-lab
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'ONWARD_LAB_VERSION', '1.0.0' );
define( 'ONWARD_LAB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'ONWARD_LAB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'ONWARD_LAB_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Include required files
require_once ONWARD_LAB_PLUGIN_DIR . 'includes/helpers.php';
require_once ONWARD_LAB_PLUGIN_DIR . 'includes/class-admin-menu.php';
require_once ONWARD_LAB_PLUGIN_DIR . 'includes/class-settings.php';
require_once ONWARD_LAB_PLUGIN_DIR . 'includes/class-frontend.php';

// Register activation hook
register_activation_hook( __FILE__, 'OnwardLab\activate_plugin' );

/**
 * Plugin activation function.
 *
 * Sets up default options if they don't exist.
 *
 * @since 1.0.0
 * @return void
 */
function activate_plugin() {
    // Set default options if they don't exist
    if ( false === get_option( 'onward_lab_settings' ) ) {
        $default_settings = [
            'master_enable' => false,
            'mode'          => 'null',
            'selector_jq'   => '.my-button',
            'event_jq'      => 'click',
            'message_jq'    => 'Button clicked!',
            'selector_lenis' => '.my-button',
            'event_lenis'    => 'click',
            'message_lenis'  => 'Button clicked!',
        ];
        
        update_option( 'onward_lab_settings', $default_settings );
    }
}

/**
 * Initialize the plugin.
 *
 * @since 1.0.0
 * @return void
 */
function init() {
    // Initialize admin menu
    $admin_menu = new \OnwardLab\Admin_Menu();
    $admin_menu->init();
    
    // Initialize settings
    $settings = new \OnwardLab\Settings();
    $settings->init();
    
    // Initialize frontend
    $frontend = new \OnwardLab\Frontend();
    $frontend->init();
    
    // Load text domain
    load_plugin_textdomain( 'onward-lab', false, dirname( ONWARD_LAB_PLUGIN_BASENAME ) . '/languages' );
}

// Initialize the plugin
add_action( 'plugins_loaded', 'OnwardLab\init' );

