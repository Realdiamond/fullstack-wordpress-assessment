<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Shortcode: [company_name]
 */
function rdss_company_name_shortcode() {
    $company_name = get_option('rdss_company_name', '');

    if (empty($company_name)) {
        return 'No company name has been set yet.';
    }

    return esc_html($company_name);
}
add_shortcode('company_name', 'rdss_company_name_shortcode');