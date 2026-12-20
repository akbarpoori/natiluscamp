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
$hero_ids = wp_list_pluck($hero_posts, 'ID');
$featured_cat = (int) get_theme_mod('nc_featured_category', 0);
$featured_args = ['posts_per_page' => (int) get_theme_mod('nc_featured_count', 8), 'post__not_in' => $hero_ids];
$featured_order = (string) get_theme_mod('nc_featured_order', 'views');
if ('rand' === $featured_order) {
    $featured_args['orderby'] = 'rand';
} elseif ('comment_count' === $featured_order) {
    $featured_args['orderby'] = 'comment_count date';
}
if ($featured_cat) {
    $featured_args['cat'] = $featured_cat;
}
$featured_count = max(1, (int) get_theme_mod('nc_featured_count', 8));
$featured_posts = 'views' === $featured_order ? nc_get_most_viewed_posts($featured_args, $featured_count) : nc_mag_query($featured_args)->posts;
$video_posts = nc_get_video_posts(6);
$latest_page = max(1, absint(get_query_var('paged')), absint(get_query_var('page')));
$is_latest_archive_view = $latest_page > 1;
$latest_query = nc_mag_query([
    'posts_per_page' => 9,
    'paged' => $latest_page,
    'no_found_rows' => false,
]);
?>
<main class="nc-main nc-magazine-home nc-static-front" id="primary">
    <?php if (!$is_latest_archive_view && get_theme_mod('nc_show_hero', true) && !empty($hero_posts)) : ?>
        <section class="nc-hero-mosaic nc-container" aria-label="<?php esc_attr_e('مطالب برگزیده', 'natiluscamp'); ?>">
            <?php foreach ($hero_posts as $index => $post) : ?>
                <?php nc_overlay_card($post, 0 === $index ? 'large' : 'small'); ?>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if (!$is_latest_archive_view && get_theme_mod('nc_show_featured', true) && !empty($featured_posts)) : ?>
        <section class="nc-editor-picks nc-container">
            <div class="nc-section-head">
                <h2><?php esc_html_e('پربازدیدترین‌ها', 'natiluscamp'); ?></h2>
                <div class="nc-carousel-actions"><button type="button" data-scroll="next" aria-label="بعدی">‹</button><button type="button" data-scroll="prev" aria-label="قبلی">›</button></div>
            </div>
            <div class="nc-picks-scroller">
                <?php foreach ($featured_posts as $post) : nc_home_article_card($post); endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!$is_latest_archive_view && get_theme_mod('nc_show_outdoor_home', true) && shortcode_exists('iran_routes_map')) : ?>
        <section class="nc-outdoor-home nc-container" aria-label="<?php esc_attr_e('نقشه مسیرهای ایران', 'natiluscamp'); ?>">
            <div class="nc-outdoor-panel">
                <div class="nc-outdoor-copy">
                    <span class="nc-section-badge"><?php esc_html_e('مسیرها و نقاط ایران', 'natiluscamp'); ?></span>
                    <h2><?php echo esc_html(get_theme_mod('nc_outdoor_title', __('مسیرها و نقاط ایران را روی نقشه پیدا کن', 'natiluscamp'))); ?></h2>
                    <p><?php echo esc_html(get_theme_mod('nc_outdoor_subtitle', __('روی نقشه تعاملی، مسیر و نقطه کمپ مناسب فصل، استان و سطح سختی را سریع‌تر پیدا کن.', 'natiluscamp'))); ?></p>
                    <div class="nc-outdoor-actions">
                        <a class="nc-btn nc-btn-primary" href="<?php echo esc_url(nc_routes_archive_url()); ?>"><?php esc_html_e('همه مسیرها', 'natiluscamp'); ?></a>
                        <?php if (get_theme_mod('nc_outdoor_show_spots', true)) : ?>
                            <a class="nc-btn nc-btn-ghost" href="<?php echo esc_url(nc_spots_archive_url()); ?>"><?php esc_html_e('نقاط طبیعی و کمپ', 'natiluscamp'); ?></a>
                        <?php endif; ?>
                        <?php if (get_theme_mod('nc_outdoor_show_finder', true)) : ?>
                            <a class="nc-btn nc-btn-ghost" href="<?php echo esc_url(nc_routes_hub_url()); ?>"><?php esc_html_e('مسیر‌یاب هوشمند', 'natiluscamp'); ?></a>
                        <?php endif; ?>
                    </div>
                    <?php if (is_active_sidebar('home-outdoor')) dynamic_sidebar('home-outdoor'); ?>
                </div>
                <div class="nc-outdoor-map">
                    <?php echo do_shortcode('[iran_routes_map counts="' . (get_theme_mod('nc_outdoor_show_counts', true) ? 'yes' : 'no') . '"]'); ?>
                </div>
            </div>
            <?php if (get_theme_mod('nc_outdoor_show_routes', true)) : ?>
                <div class="nc-outdoor-widgets-strip">
                    <?php nc_render_outdoor_widget('popular', 3); ?>
                    <?php nc_render_outdoor_widget('newest', 3); ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (!$is_latest_archive_view && get_theme_mod('nc_show_videos', true)) : ?>
        <?php nc_render_home_videos($video_posts); ?>
    <?php endif; ?>

    <?php if (!$is_latest_archive_view && get_theme_mod('nc_show_front_content', false) && have_posts()) : while (have_posts()) : the_post(); if (trim(get_the_content())) : ?>
        <section class="nc-front-page-content nc-container">
            <div class="nc-entry-content nc-entry-fullwidth"><?php the_content(); ?></div>
        </section>
    <?php endif; endwhile; endif; ?>

    <div class="nc-container nc-home-main <?php echo esc_attr('sidebar-' . get_theme_mod('nc_sidebar_position', 'left')); ?>">
        <div class="nc-content-area">
            <div class="nc-section-head">
                <h2><?php echo $is_latest_archive_view ? esc_html__('آرشیو نوشته‌ها', 'natiluscamp') : esc_html__('آخرین مطالب مجله', 'natiluscamp'); ?></h2>
                <a href="<?php echo esc_url(nc_magazine_url()); ?>"><?php esc_html_e('همه مطالب', 'natiluscamp'); ?></a>
            </div>
            <?php if (!empty($latest_query->posts)) : ?>
                <div class="nc-card-grid nc-card-grid-mag">
                    <?php foreach ($latest_query->posts as $post) : nc_home_article_card($post); endforeach; ?>
                </div>
                <?php if ((int) $latest_query->max_num_pages > 1) : ?>
                    <?php echo paginate_links([
                        'base' => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format' => '',
                        'current' => $latest_page,
                        'total' => (int) $latest_query->max_num_pages,
                        'mid_size' => 2,
                        'prev_text' => __('قبلی', 'natiluscamp'),
                        'next_text' => __('بعدی', 'natiluscamp'),
                    ]); ?>
                <?php endif; ?>
            <?php else : ?>
                <?php get_template_part('template-parts/content', 'none'); ?>
            <?php endif; ?>
        </div>
        <?php if (get_theme_mod('nc_show_sidebar', true)) : ?>
            <aside class="nc-sidebar nc-home-sidebar">
                <?php nc_render_home_products_widget(4); ?>
            </aside>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
