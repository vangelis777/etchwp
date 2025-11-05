<?php
/**
 * EtchWP Builder Core Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class EtchWP_Builder {

    public function init() {
        // Add shortcode support
        add_shortcode('etchwp_section', array($this, 'render_section'));
        add_shortcode('etchwp_hero', array($this, 'render_hero'));
        add_shortcode('etchwp_menu_grid', array($this, 'render_menu_grid'));
        add_shortcode('etchwp_about', array($this, 'render_about'));
        add_shortcode('etchwp_contact', array($this, 'render_contact'));
    }

    /**
     * Render a generic section
     */
    public function render_section($atts, $content = null) {
        $atts = shortcode_atts(array(
            'id' => '',
            'class' => '',
            'background' => '',
        ), $atts);

        $style = $atts['background'] ? 'style="background: ' . esc_attr($atts['background']) . ';"' : '';

        return sprintf(
            '<section id="%s" class="etchwp-section %s" %s>%s</section>',
            esc_attr($atts['id']),
            esc_attr($atts['class']),
            $style,
            do_shortcode($content)
        );
    }

    /**
     * Render hero section
     */
    public function render_hero($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Welcome',
            'subtitle' => '',
            'button_text' => 'Learn More',
            'button_link' => '#',
            'background_image' => '',
        ), $atts);

        ob_start();
        include ETCHWP_PLUGIN_DIR . 'templates/hero.php';
        return ob_get_clean();
    }

    /**
     * Render menu grid
     */
    public function render_menu_grid($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Our Menu',
        ), $atts);

        ob_start();
        include ETCHWP_PLUGIN_DIR . 'templates/menu-grid.php';
        return ob_get_clean();
    }

    /**
     * Render about section
     */
    public function render_about($atts) {
        $atts = shortcode_atts(array(
            'title' => 'About Us',
            'content' => '',
        ), $atts);

        ob_start();
        include ETCHWP_PLUGIN_DIR . 'templates/about.php';
        return ob_get_clean();
    }

    /**
     * Render contact section
     */
    public function render_contact($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Contact Us',
            'phone' => '',
            'email' => '',
            'address' => '',
        ), $atts);

        ob_start();
        include ETCHWP_PLUGIN_DIR . 'templates/contact.php';
        return ob_get_clean();
    }
}
