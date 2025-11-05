<?php
/**
 * Plugin Name: EtchWP - Page Builder
 * Plugin URI: https://github.com/vangelis777/etchwp
 * Description: A simple yet powerful page builder for WordPress that allows you to create custom homepages and landing pages.
 * Version: 1.0.0
 * Author: EtchWP Team
 * Author URI: https://github.com/vangelis777
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: etchwp
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('ETCHWP_VERSION', '1.0.0');
define('ETCHWP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ETCHWP_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once ETCHWP_PLUGIN_DIR . 'includes/class-etchwp-builder.php';
require_once ETCHWP_PLUGIN_DIR . 'includes/class-etchwp-templates.php';
require_once ETCHWP_PLUGIN_DIR . 'includes/class-etchwp-pizza-homepage.php';

// Initialize the plugin
function etchwp_init() {
    // Register assets
    add_action('wp_enqueue_scripts', 'etchwp_enqueue_assets');

    // Initialize builder
    $builder = new EtchWP_Builder();
    $builder->init();

    // Initialize templates
    $templates = new EtchWP_Templates();
    $templates->init();

    // Initialize pizza homepage
    $pizza_homepage = new EtchWP_Pizza_Homepage();
    $pizza_homepage->init();
}
add_action('plugins_loaded', 'etchwp_init');

// Enqueue plugin assets
function etchwp_enqueue_assets() {
    wp_enqueue_style('etchwp-styles', ETCHWP_PLUGIN_URL . 'assets/css/etchwp-styles.css', array(), ETCHWP_VERSION);
    wp_enqueue_script('etchwp-scripts', ETCHWP_PLUGIN_URL . 'assets/js/etchwp-scripts.js', array('jquery'), ETCHWP_VERSION, true);
}

// Activation hook
register_activation_hook(__FILE__, 'etchwp_activate');
function etchwp_activate() {
    // Create default pizza homepage on activation
    $pizza_homepage = new EtchWP_Pizza_Homepage();
    $pizza_homepage->create_pizza_homepage();
    flush_rewrite_rules();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'etchwp_deactivate');
function etchwp_deactivate() {
    flush_rewrite_rules();
}
