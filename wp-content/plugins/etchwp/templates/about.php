<?php
/**
 * About Section Template
 */
if (!defined('ABSPATH')) exit;
?>

<section class="etchwp-about-section">
    <div class="etchwp-container">
        <h2 class="etchwp-section-title"><?php echo esc_html($atts['title']); ?></h2>
        <div class="etchwp-about-content">
            <div class="etchwp-about-text">
                <?php if (!empty($atts['content'])): ?>
                    <p><?php echo esc_html($atts['content']); ?></p>
                <?php endif; ?>
                <div class="etchwp-about-features">
                    <div class="etchwp-feature">
                        <span class="etchwp-feature-icon">⭐</span>
                        <h4>Fresh Ingredients</h4>
                        <p>Only the finest, locally sourced ingredients</p>
                    </div>
                    <div class="etchwp-feature">
                        <span class="etchwp-feature-icon">👨‍🍳</span>
                        <h4>Expert Chefs</h4>
                        <p>Trained in traditional Italian techniques</p>
                    </div>
                    <div class="etchwp-feature">
                        <span class="etchwp-feature-icon">🔥</span>
                        <h4>Wood-Fired Oven</h4>
                        <p>Authentic flavor from our brick oven</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
