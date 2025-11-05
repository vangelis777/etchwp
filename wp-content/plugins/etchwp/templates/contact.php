<?php
/**
 * Contact Section Template
 */
if (!defined('ABSPATH')) exit;
?>

<section class="etchwp-contact-section">
    <div class="etchwp-container">
        <h2 class="etchwp-section-title"><?php echo esc_html($atts['title']); ?></h2>

        <div class="etchwp-contact-grid">
            <?php if (!empty($atts['phone'])): ?>
                <div class="etchwp-contact-item">
                    <span class="etchwp-contact-icon">📞</span>
                    <h4>Phone</h4>
                    <p><a href="tel:<?php echo esc_attr(str_replace(array(' ', '(', ')', '-'), '', $atts['phone'])); ?>">
                        <?php echo esc_html($atts['phone']); ?>
                    </a></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($atts['email'])): ?>
                <div class="etchwp-contact-item">
                    <span class="etchwp-contact-icon">✉️</span>
                    <h4>Email</h4>
                    <p><a href="mailto:<?php echo esc_attr($atts['email']); ?>">
                        <?php echo esc_html($atts['email']); ?>
                    </a></p>
                </div>
            <?php endif; ?>

            <?php if (!empty($atts['address'])): ?>
                <div class="etchwp-contact-item">
                    <span class="etchwp-contact-icon">📍</span>
                    <h4>Location</h4>
                    <p><?php echo esc_html($atts['address']); ?></p>
                </div>
            <?php endif; ?>
        </div>

        <div class="etchwp-hours">
            <h3>Opening Hours</h3>
            <p>Monday - Thursday: 11:00 AM - 10:00 PM</p>
            <p>Friday - Saturday: 11:00 AM - 11:00 PM</p>
            <p>Sunday: 12:00 PM - 9:00 PM</p>
        </div>
    </div>
</section>
