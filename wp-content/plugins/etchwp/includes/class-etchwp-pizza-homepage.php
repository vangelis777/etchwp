<?php
/**
 * EtchWP Pizza Homepage Class
 * Creates and manages the pizza restaurant homepage
 */

if (!defined('ABSPATH')) {
    exit;
}

class EtchWP_Pizza_Homepage {

    public function init() {
        // Hook to modify page content for pizza homepage
        add_filter('the_content', array($this, 'inject_pizza_homepage_content'));
    }

    /**
     * Create a pizza homepage on plugin activation
     */
    public function create_pizza_homepage() {
        // Check if page already exists
        $existing_page = get_page_by_title('Pizza Restaurant Home', OBJECT, 'page');

        if ($existing_page) {
            return $existing_page->ID;
        }

        // Create the page
        $page_data = array(
            'post_title'    => 'Pizza Restaurant Home',
            'post_content'  => $this->get_pizza_homepage_content(),
            'post_status'   => 'publish',
            'post_type'     => 'page',
            'post_author'   => 1,
            'page_template' => 'etchwp-fullwidth.php'
        );

        $page_id = wp_insert_post($page_data);

        if ($page_id) {
            // Set as front page
            update_option('show_on_front', 'page');
            update_option('page_on_front', $page_id);

            // Set page template
            update_post_meta($page_id, '_wp_page_template', 'etchwp-fullwidth.php');
        }

        return $page_id;
    }

    /**
     * Get the pizza homepage content with shortcodes
     */
    private function get_pizza_homepage_content() {
        return '
[etchwp_hero title="Welcome to Bella Pizza" subtitle="Authentic Italian Pizza Made Fresh Daily" button_text="View Our Menu" button_link="#menu"]

[etchwp_menu_grid title="Our Signature Pizzas"]

[etchwp_about title="About Our Restaurant" content="At Bella Pizza, we pride ourselves on using only the finest ingredients to create authentic Italian pizzas. Our dough is made fresh daily, and we source our tomatoes and mozzarella directly from Italy. With over 20 years of experience, our chef brings the true taste of Naples to your table."]

[etchwp_contact title="Visit Us Today" phone="(555) 123-4567" email="info@bellapizza.com" address="123 Main Street, Your City, ST 12345"]
        ';
    }

    /**
     * Inject pizza homepage content if needed
     */
    public function inject_pizza_homepage_content($content) {
        if (is_page() && get_post_meta(get_the_ID(), '_wp_page_template', true) === 'etchwp-fullwidth.php') {
            // Content is already handled by shortcodes in the page content
            return $content;
        }

        return $content;
    }

    /**
     * Get pizza menu items
     */
    public static function get_menu_items() {
        return array(
            array(
                'name' => 'Margherita',
                'description' => 'Fresh mozzarella, tomato sauce, basil',
                'price' => '$12.99',
                'image' => 'margherita.jpg'
            ),
            array(
                'name' => 'Pepperoni',
                'description' => 'Classic pepperoni, mozzarella, tomato sauce',
                'price' => '$14.99',
                'image' => 'pepperoni.jpg'
            ),
            array(
                'name' => 'Quattro Formaggi',
                'description' => 'Four cheese blend: mozzarella, gorgonzola, parmesan, fontina',
                'price' => '$15.99',
                'image' => 'quattro-formaggi.jpg'
            ),
            array(
                'name' => 'Vegetariana',
                'description' => 'Fresh vegetables, mushrooms, bell peppers, olives',
                'price' => '$13.99',
                'image' => 'vegetariana.jpg'
            ),
            array(
                'name' => 'Diavola',
                'description' => 'Spicy salami, hot peppers, mozzarella',
                'price' => '$15.99',
                'image' => 'diavola.jpg'
            ),
            array(
                'name' => 'Prosciutto e Rucola',
                'description' => 'Prosciutto, arugula, parmesan shavings',
                'price' => '$16.99',
                'image' => 'prosciutto.jpg'
            )
        );
    }
}
