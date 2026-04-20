<?php
/**
 * Plugin Name: Realdiamond Settings
 * Description: Adds an admin settings page to save a company name and display it with a shortcode.
 * Version: 1.0.0
 * Author: Realdiamond Studio
 */

if (!defined('ABSPATH')) {
    exit;
}

define('RDSS_PLUGIN_PATH', plugin_dir_path(__FILE__));

require_once RDSS_PLUGIN_PATH . 'includes/admin-page.php';
require_once RDSS_PLUGIN_PATH . 'includes/shortcode.php';