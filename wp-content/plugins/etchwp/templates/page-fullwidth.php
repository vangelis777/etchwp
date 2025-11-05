<?php
/**
 * Full Width Page Template
 * Template Name: EtchWP Full Width
 */

if (!defined('ABSPATH')) exit;

get_header();
?>

<div class="etchwp-fullwidth-page">
    <?php
    while (have_posts()) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="etchwp-page-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php
    endwhile;
    ?>
</div>

<?php
get_footer();
