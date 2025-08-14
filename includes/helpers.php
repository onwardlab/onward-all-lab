<?php
/**
 * Helper functions for Onward Lab
 *
 * @package OnwardLab
 */

namespace OnwardLab;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get plugin settings
 *
 * @param string $key     Optional. Specific setting key to retrieve.
 * @param mixed  $default Optional. Default value if setting doesn't exist.
 * @return mixed The setting value or all settings.
 */
function get_settings( $key = null, $default = null ) {
    $settings = get_option( 'onward_lab_settings', [] );
    
    if ( null !== $key ) {
        return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
    }
    
    return $settings;
}

/**
 * Check if user has required capability
 *
 * @return bool True if user has capability, false otherwise.
 */
function current_user_can_manage() {
    return current_user_can( 'manage_options' );
}

/**
 * Check if master switch is enabled
 *
 * @return bool True if enabled, false otherwise.
 */
function is_master_enabled() {
    return (bool) get_settings( 'master_enable', false );
}

/**
 * Get current mode
 *
 * @return string Current mode (null, jquery, or lenis).
 */
function get_current_mode() {
    return get_settings( 'mode', 'null' );
}

/**
 * Check if plugin should load on frontend
 *
 * @return bool True if should load, false otherwise.
 */
function should_load_frontend() {
    return is_master_enabled() && 'null' !== get_current_mode();
}

