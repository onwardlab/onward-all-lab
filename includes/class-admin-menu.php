<?php
/**
 * Admin Menu Class
 *
 * @package OnwardLab
 */

namespace OnwardLab;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Admin Menu Class
 */
class Admin_Menu {

    /**
     * Initialize the class
     *
     * @return void
     */
    public function init() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
    }

    /**
     * Register admin menu
     *
     * @return void
     */
    public function register_menu() {
        // Add top level menu
        add_menu_page(
            __( 'Lab', 'onward-lab' ),
            __( 'Lab', 'onward-lab' ),
            'manage_options',
            'onward-lab',
            [ $this, 'render_intro_page' ],
            $this->get_menu_icon(),
            30
        );

        // Add intro submenu
        add_submenu_page(
            'onward-lab',
            __( 'Intro', 'onward-lab' ),
            __( 'Intro', 'onward-lab' ),
            'manage_options',
            'onward-lab',
            [ $this, 'render_intro_page' ]
        );

        // Add settings submenu
        add_submenu_page(
            'onward-lab',
            __( 'Settings', 'onward-lab' ),
            __( 'Settings', 'onward-lab' ),
            'manage_options',
            'onward-lab-settings',
            [ $this, 'render_settings_page' ]
        );
    }

    /**
     * Get menu icon SVG
     *
     * @return string SVG icon
     */
    private function get_menu_icon() {
        // Simple flash/bolt SVG icon
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
            <path fill="currentColor" d="M13 3v7h5.586L11 17.586V10H5.414L13 3z"/>
        </svg>';
        
        return 'data:image/svg+xml;base64,' . base64_encode( $svg );
    }

    /**
     * Render intro page
     *
     * @return void
     */
    public function render_intro_page() {
        if ( ! current_user_can_manage() ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <div class="card">
                <h2><?php esc_html_e( 'Welcome to Onward Lab', 'onward-lab' ); ?></h2>
                <p><?php esc_html_e( 'Onward Lab is a WordPress plugin that provides conditional settings and CDN loading capabilities.', 'onward-lab' ); ?></p>
                <p><?php esc_html_e( 'With this plugin, you can:', 'onward-lab' ); ?></p>
                <ul style="list-style-type: disc; margin-left: 20px;">
                    <li><?php esc_html_e( 'Enable or disable all functionality with a master switch', 'onward-lab' ); ?></li>
                    <li><?php esc_html_e( 'Choose between jQuery or Lenis mode', 'onward-lab' ); ?></li>
                    <li><?php esc_html_e( 'Configure selectors, events, and messages for each mode', 'onward-lab' ); ?></li>
                </ul>
                <p><?php esc_html_e( 'To get started, visit the Settings page to configure the plugin.', 'onward-lab' ); ?></p>
                <p>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=onward-lab-settings' ) ); ?>" class="button button-primary">
                        <?php esc_html_e( 'Go to Settings', 'onward-lab' ); ?>
                    </a>
                </p>
            </div>
        </div>
        <?php
    }

    /**
     * Render settings page
     *
     * @return void
     */
    public function render_settings_page() {
        if ( ! current_user_can_manage() ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields( 'onward_lab_settings' );
                do_settings_sections( 'onward_lab_settings' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}

