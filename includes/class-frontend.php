<?php
/**
 * Frontend Class
 *
 * @package OnwardLab
 */

namespace OnwardLab;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Frontend Class
 */
class Frontend {

    /**
     * Initialize the class
     *
     * @return void
     */
    public function init() {
        add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
    }

    /**
     * Enqueue scripts
     *
     * @return void
     */
    public function enqueue_scripts() {
        // Only enqueue if master switch is enabled and mode is not null
        if ( ! should_load_frontend() ) {
            return;
        }

        $mode = get_current_mode();
        $settings = get_settings();

        // Handle jQuery mode
        if ( 'jquery' === $mode ) {
            // Enqueue jQuery from CDN
            wp_enqueue_script(
                'onward-lab-jquery',
                'https://code.jquery.com/jquery-3.7.1.min.js',
                [],
                '3.7.1',
                true
            );

            // Enqueue plugin script
            wp_enqueue_script(
                'onward-lab-script',
                ONWARD_LAB_PLUGIN_URL . 'assets/js/onward-lab-script-jquery.js',
                [ 'onward-lab-jquery' ],
                ONWARD_LAB_VERSION,
                true
            );

            // Localize script
            wp_localize_script(
                'onward-lab-script',
                'OnwardLabSettings',
                [
                    'selector' => esc_js( $settings['selector_jq'] ),
                    'event'    => esc_js( $settings['event_jq'] ),
                    'message'  => esc_js( $settings['message_jq'] ),
                ]
            );
        }

        // Handle Lenis mode
        if ( 'lenis' === $mode ) {
            // Enqueue Lenis from CDN
            wp_enqueue_script(
                'onward-lab-lenis',
                'https://unpkg.com/@studio-freight/lenis/bundled/lenis.min.js',
                [],
                '1.0.0', // Version is assumed
                true
            );

            // Enqueue plugin script
            wp_enqueue_script(
                'onward-lab-script',
                ONWARD_LAB_PLUGIN_URL . 'assets/js/onward-lab-script-lenis.js',
                [ 'onward-lab-lenis' ],
                ONWARD_LAB_VERSION,
                true
            );

            // Localize script
            wp_localize_script(
                'onward-lab-script',
                'OnwardLabSettings',
                [
                    'selector' => esc_js( $settings['selector_lenis'] ),
                    'event'    => esc_js( $settings['event_lenis'] ),
                    'message'  => esc_js( $settings['message_lenis'] ),
                ]
            );
        }
    }
}

