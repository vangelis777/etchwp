<?php
/**
 * EtchWP Templates Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class EtchWP_Templates {

    public function init() {
        // Add custom page template support
        add_filter('theme_page_templates', array($this, 'add_page_template'));
        add_filter('template_include', array($this, 'load_page_template'));
    }

    /**
     * Add custom page template to the dropdown
     */
    public function add_page_template($templates) {
        $templates['etchwp-fullwidth.php'] = 'EtchWP Full Width';
        return $templates;
    }

    /**
     * Load custom page template
     */
    public function load_page_template($template) {
        if (is_page()) {
            $page_template = get_post_meta(get_the_ID(), '_wp_page_template', true);

            if ($page_template === 'etchwp-fullwidth.php') {
                $template = ETCHWP_PLUGIN_DIR . 'templates/page-fullwidth.php';
            }
        }

        return $template;
    }

    /**
     * Get template part
     */
    public static function get_template($template_name, $args = array()) {
        extract($args);
        $template_path = ETCHWP_PLUGIN_DIR . 'templates/' . $template_name . '.php';

        if (file_exists($template_path)) {
            include $template_path;
        }
    }
}
