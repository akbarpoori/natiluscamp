<?php
/**
 * Static front page magazine landing.
 *
 * @package NatilusCamp
 */

if (is_home()) {
    require get_template_directory() . '/home.php';
    return;
}

get_header();
$hero_posts = nc_get_home_hero_posts((int) get_theme_mod('nc_hero_count', 5));
$latest_posts = nc_mag_query(['posts_per_page' => (int) get_option('posts_per_page', 10), 'post__not_in' => wp_list_pluck($hero_posts, 'ID')])->posts;
?>
<main class="nc-main nc-magazine-home nc-static-front" id="primary">
    <?php if (get_theme_mod('nc_show_hero', true) && !empty($hero_posts)) : ?>
        <section class="nc-hero-mosaic nc-container" aria-label="<?php esc_attr_e('مطالب برگزیده', 'natiluscamp'); ?>">
            <?php foreach ($hero_posts as $index => $post) : ?>
                <?php nc_overlay_card($post, 0 === $index ? 'large' : 'small'); ?>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if (have_posts()) : while (have_posts()) : the_post(); if (trim(get_the_content())) : ?>
        <section class="nc-front-page-content nc-container">
            <div class="nc-entry-content nc-entry-fullwidth"><?php the_content(); ?></div>
        </section>
    <?php endif; endwhile; endif; ?>

    <?php if (get_theme_mod('nc_show_outdoor_home', true) && shortcode_exists('iran_routes_map')) : ?>
        <section class="nc-outdoor-home nc-container">
            <div class="nc-outdoor-panel">
                <div class="nc-outdoor-copy">
                    <span class="nc-section-badge"><?php esc_html_e('ایران‌اوت‌دور', 'natiluscamp'); ?></span>
                    <h2><?php echo esc_html(get_theme_mod('nc_outdoor_title', __('مسیر بعدی سفر را روی نقشه ایران پیدا کن', 'natiluscamp'))); ?></h2>
                    <p><?php echo esc_html(get_theme_mod('nc_outdoor_subtitle', '')); ?></p>
                    <div class="nc-outdoor-actions"><a class="nc-btn nc-btn-primary" href="<?php echo esc_url(home_url('/route/')); ?>"><?php esc_html_e('همه مسیرها', 'natiluscamp'); ?></a></div>
                    <?php if (is_active_sidebar('home-outdoor')) dynamic_sidebar('home-outdoor'); ?>
                </div>
                <div class="nc-outdoor-map"><?php echo do_shortcode('[iran_routes_map counts="yes"]'); ?></div>
            </div>
        </section>
    <?php endif; ?>

    <div class="nc-container nc-home-main">
        <div class="nc-content-area">
            <div class="nc-section-head"><h2><?php esc_html_e('آخرین مطالب مجله', 'natiluscamp'); ?></h2><a href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: nc_magazine_url()); ?>"><?php esc_html_e('همه مطالب', 'natiluscamp'); ?></a></div>
            <div class="nc-card-grid nc-card-grid-mag">
                <?php foreach ($latest_posts as $post) : nc_home_article_card($post); endforeach; ?>
            </div>
        </div>
        <?php if (get_theme_mod('nc_show_sidebar', true)) : ?>
            <aside class="nc-sidebar nc-home-sidebar">
                <?php if (is_active_sidebar('home-sidebar')) : dynamic_sidebar('home-sidebar'); else : nc_fallback_sidebar_widgets(); endif; ?>
            </aside>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
