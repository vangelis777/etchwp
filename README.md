# EtchWP - WordPress Page Builder Plugin

A simple yet powerful WordPress page builder plugin for creating custom homepages and landing pages.

## Overview

EtchWP is a lightweight WordPress plugin that provides shortcode-based page building functionality. This repository includes a complete pizza restaurant homepage implementation as a demonstration.

## Features

- **Shortcode-Based Builder**: Easy-to-use shortcodes for building custom pages
- **Pre-built Components**:
  - Hero Section with customizable title, subtitle, and CTA button
  - Menu Grid for displaying products/services
  - About Section with feature highlights
  - Contact Section with business information
- **Responsive Design**: Mobile-friendly layouts that look great on all devices
- **Custom Page Templates**: Full-width template for maximum design flexibility
- **Smooth Animations**: Scroll-based reveal animations and hover effects

## Installation

1. Upload the `wp-content` folder to your WordPress installation
2. Activate the **EtchWP - Page Builder** plugin from the WordPress admin panel
3. The plugin will automatically create a "Pizza Restaurant Home" page

## Plugin Structure

```
wp-content/
└── plugins/
    └── etchwp/
        ├── etchwp.php                 # Main plugin file
        ├── includes/
        │   ├── class-etchwp-builder.php
        │   ├── class-etchwp-templates.php
        │   └── class-etchwp-pizza-homepage.php
        ├── templates/
        │   ├── hero.php
        │   ├── menu-grid.php
        │   ├── about.php
        │   ├── contact.php
        │   └── page-fullwidth.php
        └── assets/
            ├── css/
            │   └── etchwp-styles.css
            └── js/
                └── etchwp-scripts.js
```

## Available Shortcodes

### Hero Section
```
[etchwp_hero title="Welcome" subtitle="Your subtitle" button_text="Click Here" button_link="#menu"]
```

### Menu Grid
```
[etchwp_menu_grid title="Our Menu"]
```

### About Section
```
[etchwp_about title="About Us" content="Your about text here"]
```

### Contact Section
```
[etchwp_contact title="Contact Us" phone="(555) 123-4567" email="info@example.com" address="123 Main St"]
```

### Generic Section
```
[etchwp_section id="custom-id" class="custom-class" background="#f5f5f5"]
    Your content here
[/etchwp_section]
```

## Pizza Restaurant Homepage

The plugin includes a complete pizza restaurant homepage featuring:

- **Hero Section**: Eye-catching welcome banner with call-to-action
- **Menu Grid**: Displays 6 signature pizzas with descriptions and prices:
  - Margherita - $12.99
  - Pepperoni - $14.99
  - Quattro Formaggi - $15.99
  - Vegetariana - $13.99
  - Diavola - $15.99
  - Prosciutto e Rucola - $16.99
- **About Section**: Restaurant story with feature highlights
- **Contact Section**: Business hours and contact information

## Customization

### Styling
Modify `/wp-content/plugins/etchwp/assets/css/etchwp-styles.css` to customize the appearance.

### Content
Edit the shortcode parameters in the page content to change text, links, and information.

### Menu Items
Modify the `get_menu_items()` method in `class-etchwp-pizza-homepage.php` to change menu offerings.

## Requirements

- WordPress 5.0 or higher
- PHP 7.0 or higher
- jQuery (included with WordPress)

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## License

GPL v2 or later

## Author

EtchWP Team
- Repository: https://github.com/vangelis777/etchwp

## Support

For issues, questions, or contributions, please visit the GitHub repository.

---

Built with ❤️ for the WordPress community
