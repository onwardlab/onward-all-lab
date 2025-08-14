<?php
/**
 * Uninstall Onward Lab
 *
 * @package OnwardLab
 */

// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete plugin options
delete_option( 'onward_lab_settings' );

