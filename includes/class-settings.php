<?php
/**
 * Settings Class
 *
 * @package OnwardLab
 */

namespace OnwardLab;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Settings Class
 */
class Settings {

    /**
     * Initialize the class
     *
     * @return void
     */
    public function init() {
        add_action( 'admin_init', [ $this, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_scripts' ] );
    }

    /**
     * Register settings
     *
     * @return void
     */
    public function register_settings() {
        // Register settings
        register_setting(
            'onward_lab_settings',
            'onward_lab_settings',
            [ $this, 'sanitize_settings' ]
        );

        // Add settings section
        add_settings_section(
            'onward_lab_general_section',
            __( 'General Settings', 'onward-lab' ),
            [ $this, 'render_general_section' ],
            'onward_lab_settings'
        );

        // Add master enable field
        add_settings_field(
            'master_enable',
            __( 'Enable Plugin', 'onward-lab' ),
            [ $this, 'render_master_enable_field' ],
            'onward_lab_settings',
            'onward_lab_general_section'
        );

        // Add mode field
        add_settings_field(
            'mode',
            __( 'Mode', 'onward-lab' ),
            [ $this, 'render_mode_field' ],
            'onward_lab_settings',
            'onward_lab_general_section'
        );

        // Add jQuery fields
        add_settings_field(
            'jquery_fields',
            __( 'jQuery Settings', 'onward-lab' ),
            [ $this, 'render_jquery_fields' ],
            'onward_lab_settings',
            'onward_lab_general_section'
        );

        // Add Lenis fields
        add_settings_field(
            'lenis_fields',
            __( 'Lenis Settings', 'onward-lab' ),
            [ $this, 'render_lenis_fields' ],
            'onward_lab_settings',
            'onward_lab_general_section'
        );
    }

    /**
     * Sanitize settings
     *
     * @param array $input Settings input.
     * @return array Sanitized settings.
     */
    public function sanitize_settings( $input ) {
        $sanitized = [];

        // Sanitize master_enable (boolean)
        $sanitized['master_enable'] = isset( $input['master_enable'] ) ? (bool) $input['master_enable'] : false;

        // Sanitize mode (whitelist)
        $allowed_modes = [ 'null', 'jquery', 'lenis' ];
        $sanitized['mode'] = in_array( $input['mode'], $allowed_modes, true ) ? $input['mode'] : 'null';

        // Sanitize jQuery fields
        $sanitized['selector_jq'] = isset( $input['selector_jq'] ) ? sanitize_text_field( trim( $input['selector_jq'] ) ) : '.my-button';
        $sanitized['event_jq'] = isset( $input['event_jq'] ) ? preg_replace( '/[^a-zA-Z0-9\-:]/', '', trim( $input['event_jq'] ) ) : 'click';
        $sanitized['message_jq'] = isset( $input['message_jq'] ) ? sanitize_text_field( trim( $input['message_jq'] ) ) : 'Button clicked!';

        // Sanitize Lenis fields
        $sanitized['selector_lenis'] = isset( $input['selector_lenis'] ) ? sanitize_text_field( trim( $input['selector_lenis'] ) ) : '.my-button';
        $sanitized['event_lenis'] = isset( $input['event_lenis'] ) ? preg_replace( '/[^a-zA-Z0-9\-:]/', '', trim( $input['event_lenis'] ) ) : 'click';
        $sanitized['message_lenis'] = isset( $input['message_lenis'] ) ? sanitize_text_field( trim( $input['message_lenis'] ) ) : 'Button clicked!';

        return $sanitized;
    }

    /**
     * Render general section
     *
     * @return void
     */
    public function render_general_section() {
        echo '<p>' . esc_html__( 'Configure the plugin settings below.', 'onward-lab' ) . '</p>';
    }

    /**
     * Render master enable field
     *
     * @return void
     */
    public function render_master_enable_field() {
        $settings = get_settings();
        $master_enable = isset( $settings['master_enable'] ) ? $settings['master_enable'] : false;
        ?>
        <label for="onward_lab_master_enable">
            <input type="checkbox" id="onward_lab_master_enable" name="onward_lab_settings[master_enable]" value="1" <?php checked( $master_enable, true ); ?>>
            <?php esc_html_e( 'Enable all plugin functionality', 'onward-lab' ); ?>
        </label>
        <p class="description">
            <?php esc_html_e( 'When disabled, no scripts will be loaded on the frontend.', 'onward-lab' ); ?>
        </p>
        <?php
    }

    /**
     * Render mode field
     *
     * @return void
     */
    public function render_mode_field() {
        $settings = get_settings();
        $mode = isset( $settings['mode'] ) ? $settings['mode'] : 'null';
        ?>
        <div class="onward-lab-mode-field" <?php echo ! is_master_enabled() ? 'style="display:none;"' : ''; ?>>
            <select id="onward_lab_mode" name="onward_lab_settings[mode]">
                <option value="null" <?php selected( $mode, 'null' ); ?>><?php esc_html_e( 'None', 'onward-lab' ); ?></option>
                <option value="jquery" <?php selected( $mode, 'jquery' ); ?>><?php esc_html_e( 'jQuery', 'onward-lab' ); ?></option>
                <option value="lenis" <?php selected( $mode, 'lenis' ); ?>><?php esc_html_e( 'Lenis', 'onward-lab' ); ?></option>
            </select>
            <p class="description">
                <?php esc_html_e( 'Select the mode to use for the plugin.', 'onward-lab' ); ?>
            </p>
        </div>
        <?php
    }

    /**
     * Render jQuery fields
     *
     * @return void
     */
    public function render_jquery_fields() {
        $settings = get_settings();
        $selector_jq = isset( $settings['selector_jq'] ) ? $settings['selector_jq'] : '.my-button';
        $event_jq = isset( $settings['event_jq'] ) ? $settings['event_jq'] : 'click';
        $message_jq = isset( $settings['message_jq'] ) ? $settings['message_jq'] : 'Button clicked!';
        
        $display = is_master_enabled() && 'jquery' === get_current_mode() ? '' : 'style="display:none;"';
        ?>
        <div class="onward-lab-jquery-fields" <?php echo $display; ?>>
            <p>
                <label for="onward_lab_selector_jq"><?php esc_html_e( 'Selector:', 'onward-lab' ); ?></label>
                <input type="text" id="onward_lab_selector_jq" name="onward_lab_settings[selector_jq]" value="<?php echo esc_attr( $selector_jq ); ?>" class="regular-text">
                <p class="description">
                    <?php esc_html_e( 'CSS selector for elements to attach the event to (e.g., .my-button, #my-element).', 'onward-lab' ); ?>
                </p>
            </p>
            
            <p>
                <label for="onward_lab_event_jq"><?php esc_html_e( 'Event:', 'onward-lab' ); ?></label>
                <input type="text" id="onward_lab_event_jq" name="onward_lab_settings[event_jq]" value="<?php echo esc_attr( $event_jq ); ?>" class="regular-text">
                <p class="description">
                    <?php esc_html_e( 'Event name to listen for (e.g., click, mouseover, keyup).', 'onward-lab' ); ?>
                </p>
            </p>
            
            <p>
                <label for="onward_lab_message_jq"><?php esc_html_e( 'Message:', 'onward-lab' ); ?></label>
                <input type="text" id="onward_lab_message_jq" name="onward_lab_settings[message_jq]" value="<?php echo esc_attr( $message_jq ); ?>" class="regular-text">
                <p class="description">
                    <?php esc_html_e( 'Message to display when the event is triggered.', 'onward-lab' ); ?>
                </p>
            </p>
        </div>
        <?php
    }

    /**
     * Render Lenis fields
     *
     * @return void
     */
    public function render_lenis_fields() {
        $settings = get_settings();
        $selector_lenis = isset( $settings['selector_lenis'] ) ? $settings['selector_lenis'] : '.my-button';
        $event_lenis = isset( $settings['event_lenis'] ) ? $settings['event_lenis'] : 'click';
        $message_lenis = isset( $settings['message_lenis'] ) ? $settings['message_lenis'] : 'Button clicked!';
        
        $display = is_master_enabled() && 'lenis' === get_current_mode() ? '' : 'style="display:none;"';
        ?>
        <div class="onward-lab-lenis-fields" <?php echo $display; ?>>
            <p>
                <label for="onward_lab_selector_lenis"><?php esc_html_e( 'Selector:', 'onward-lab' ); ?></label>
                <input type="text" id="onward_lab_selector_lenis" name="onward_lab_settings[selector_lenis]" value="<?php echo esc_attr( $selector_lenis ); ?>" class="regular-text">
                <p class="description">
                    <?php esc_html_e( 'CSS selector for elements to attach the event to (e.g., .my-button, #my-element).', 'onward-lab' ); ?>
                </p>
            </p>
            
            <p>
                <label for="onward_lab_event_lenis"><?php esc_html_e( 'Event:', 'onward-lab' ); ?></label>
                <input type="text" id="onward_lab_event_lenis" name="onward_lab_settings[event_lenis]" value="<?php echo esc_attr( $event_lenis ); ?>" class="regular-text">
                <p class="description">
                    <?php esc_html_e( 'Event name to listen for (e.g., click, mouseover, keyup).', 'onward-lab' ); ?>
                </p>
            </p>
            
            <p>
                <label for="onward_lab_message_lenis"><?php esc_html_e( 'Message:', 'onward-lab' ); ?></label>
                <input type="text" id="onward_lab_message_lenis" name="onward_lab_settings[message_lenis]" value="<?php echo esc_attr( $message_lenis ); ?>" class="regular-text">
                <p class="description">
                    <?php esc_html_e( 'Message to display when the event is triggered.', 'onward-lab' ); ?>
                </p>
            </p>
        </div>
        <?php
    }

    /**
     * Enqueue admin scripts
     *
     * @param string $hook Current admin page.
     * @return void
     */
    public function enqueue_admin_scripts( $hook ) {
        // Only enqueue on our settings page
        if ( 'lab_page_onward-lab-settings' !== $hook ) {
            return;
        }

        // Enqueue admin script
        wp_enqueue_script(
            'onward-lab-admin',
            ONWARD_LAB_PLUGIN_URL . 'assets/js/admin.js',
            [ 'jquery' ],
            ONWARD_LAB_VERSION,
            true
        );
    }
}

