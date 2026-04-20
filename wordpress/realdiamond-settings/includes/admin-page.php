<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add admin menu page
 */
function rdss_add_admin_menu() {
    add_menu_page(
        'Realdiamond Settings',
        'Studio Settings',
        'manage_options',
        'rdss-settings',
        'rdss_settings_page_html',
        'dashicons-admin-generic',
        25
    );
}
add_action('admin_menu', 'rdss_add_admin_menu');

/**
 * Register setting
 */
function rdss_register_settings() {
    register_setting(
        'rdss_settings_group',
        'rdss_company_name',
        array(
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => ''
        )
    );

    add_settings_section(
        'rdss_main_section',
        'Company Information',
        '__return_false',
        'rdss-settings'
    );

    add_settings_field(
        'rdss_company_name',
        'Company Name',
        'rdss_company_name_field_callback',
        'rdss-settings',
        'rdss_main_section'
    );
}
add_action('admin_init', 'rdss_register_settings');

/**
 * Field callback
 */
function rdss_company_name_field_callback() {
    $value = get_option('rdss_company_name', '');
    ?>
    <input
        type="text"
        id="rdss_company_name"
        name="rdss_company_name"
        value="<?php echo esc_attr($value); ?>"
        class="regular-text"
    >
    <?php
}

/**
 * Settings page HTML
 */
function rdss_settings_page_html() {
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1>Realdiamond Settings</h1>

        <?php settings_errors(); ?>

        <form method="post" action="options.php">
            <?php
            settings_fields('rdss_settings_group');
            do_settings_sections('rdss-settings');
            submit_button('Save Company Name');
            ?>
        </form>
    </div>
    <?php
}