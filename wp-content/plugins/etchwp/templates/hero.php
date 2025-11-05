<?php
/**
 * Hero Section Template
 */
if (!defined('ABSPATH')) exit;

$background_style = '';
if (!empty($atts['background_image'])) {
    $background_style = 'style="background-image: url(' . esc_url($atts['background_image']) . ');"';
}
?>

<section class="etchwp-hero" <?php echo $background_style; ?>>
    <div class="etchwp-hero-overlay">
        <div class="etchwp-hero-content">
            <h1 class="etchwp-hero-title"><?php echo esc_html($atts['title']); ?></h1>
            <?php if (!empty($atts['subtitle'])): ?>
                <p class="etchwp-hero-subtitle"><?php echo esc_html($atts['subtitle']); ?></p>
            <?php endif; ?>
            <?php if (!empty($atts['button_text'])): ?>
                <a href="<?php echo esc_url($atts['button_link']); ?>" class="etchwp-hero-button">
                    <?php echo esc_html($atts['button_text']); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>
