<?php
/**
 * Menu Grid Template
 */
if (!defined('ABSPATH')) exit;

$menu_items = EtchWP_Pizza_Homepage::get_menu_items();
?>

<section id="menu" class="etchwp-menu-section">
    <div class="etchwp-container">
        <h2 class="etchwp-section-title"><?php echo esc_html($atts['title']); ?></h2>

        <div class="etchwp-menu-grid">
            <?php foreach ($menu_items as $item): ?>
                <div class="etchwp-menu-item">
                    <div class="etchwp-menu-item-image">
                        <div class="etchwp-menu-placeholder">🍕</div>
                    </div>
                    <div class="etchwp-menu-item-content">
                        <h3 class="etchwp-menu-item-title"><?php echo esc_html($item['name']); ?></h3>
                        <p class="etchwp-menu-item-description"><?php echo esc_html($item['description']); ?></p>
                        <p class="etchwp-menu-item-price"><?php echo esc_html($item['price']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
