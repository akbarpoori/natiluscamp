<?php
/**
 * Template Name: مرکز مسیرها و نقشه ایران
 * Template Post Type: page
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-routes-hub" id="primary">
    <div class="nc-container">
        <header class="nc-archive-hero nc-routes-hero">
            <div>
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-archive-title"><?php the_title(); ?></h1>
                <div class="nc-archive-desc"><?php the_excerpt(); ?></div>
            </div>
            <div class="nc-archive-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="64" height="64"><path fill="currentColor" d="m15 4-6 2-6-2v16l6 2 6-2 6 2V4l-6-2Zm0 2.2 4 1.3v11.3l-4-1.3V6.2Zm-2 .7v11.2l-2 .7V7.6l2-.7Zm-8 .4 4-1.3v11.2l-4 1.3V7.3Z"/></svg></div>
        </header>

        <?php if (have_posts()) : while (have_posts()) : the_post(); if (trim(get_the_content())) : ?>
            <div class="nc-page-intro nc-entry-content"><?php the_content(); ?></div>
        <?php endif; endwhile; endif; ?>

        <?php if (shortcode_exists('ior_route_finder')) : ?>
            <section class="nc-route-finder-panel">
                <div class="nc-section-head"><h2><?php esc_html_e('مسیر مناسب خودت را پیدا کن', 'natiluscamp'); ?></h2></div>
                <?php echo do_shortcode('[ior_route_finder]'); ?>
            </section>
        <?php endif; ?>

        <?php if (shortcode_exists('iran_routes_map')) : ?>
            <section class="nc-routes-map-panel">
                <div class="nc-section-head"><h2><?php esc_html_e('نقشه استان‌های ایران', 'natiluscamp'); ?></h2></div>
                <?php echo do_shortcode('[iran_routes_map counts="yes"]'); ?>
            </section>
        <?php endif; ?>

        <div class="nc-outdoor-widgets-strip nc-routes-hub-widgets">
            <?php
            nc_render_outdoor_widget('popular', 3);
            nc_render_outdoor_widget('newest', 3);
            ?>
        </div>

        <?php if (shortcode_exists('iran_routes')) : ?>
            <section class="nc-routes-list-panel">
                <div class="nc-section-head"><h2><?php esc_html_e('مسیرهای منتخب', 'natiluscamp'); ?></h2><div class="nc-section-links"><a href="<?php echo esc_url(nc_routes_archive_url()); ?>"><?php esc_html_e('همه مسیرها', 'natiluscamp'); ?></a><a href="<?php echo esc_url(nc_spots_archive_url()); ?>"><?php esc_html_e('نقاط طبیعی و کمپ', 'natiluscamp'); ?></a></div></div>
                <?php echo do_shortcode('[iran_routes count="6" columns="3" more="yes"]'); ?>
            </section>
        <?php endif; ?>

        <?php if (shortcode_exists('ior_products')) : ?>
            <section class="nc-routes-products-panel">
                <div class="nc-section-head"><h2><?php esc_html_e('تجهیزات پیشنهادی سفر', 'natiluscamp'); ?></h2></div>
                <?php echo do_shortcode('[ior_products count="4"]'); ?>
            </section>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
