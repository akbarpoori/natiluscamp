<?php
/**
 * Magazine blog home.
 *
 * @package NatilusCamp
 */

get_header();
$hero_posts = nc_get_home_hero_posts((int) get_theme_mod('nc_hero_count', 5));
$hero_ids = wp_list_pluck($hero_posts, 'ID');
$featured_cat = (int) get_theme_mod('nc_featured_category', 0);
$featured_args = ['posts_per_page' => 6, 'post__not_in' => $hero_ids];
if ($featured_cat) $featured_args['cat'] = $featured_cat;
$featured_posts = nc_mag_query($featured_args)->posts;
$video_posts = nc_get_video_posts(6);
?>
<main class="nc-main nc-magazine-home" id="primary">
    <?php if (get_theme_mod('nc_show_hero', true) && !empty($hero_posts) && !is_paged()) : ?>
        <section class="nc-hero-mosaic nc-container" aria-label="<?php esc_attr_e('مطالب برگزیده', 'natiluscamp'); ?>">
            <?php foreach ($hero_posts as $index => $post) : ?>
                <?php nc_overlay_card($post, 0 === $index ? 'large' : 'small'); ?>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if (get_theme_mod('nc_show_featured', true) && !empty($featured_posts) && !is_paged()) : ?>
        <section class="nc-editor-picks nc-container">
            <div class="nc-section-head">
                <h2><?php esc_html_e('منتخب سردبیر', 'natiluscamp'); ?></h2>
                <div class="nc-carousel-actions"><button type="button" data-scroll="next" aria-label="بعدی">‹</button><button type="button" data-scroll="prev" aria-label="قبلی">›</button></div>
            </div>
            <div class="nc-picks-scroller">
                <?php foreach ($featured_posts as $post) : nc_home_article_card($post); endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (get_theme_mod('nc_show_videos', true) && !empty($video_posts) && !is_paged()) : ?>
        <?php $lead_video = array_shift($video_posts); ?>
        <section class="nc-video-section">
            <div class="nc-container nc-video-grid">
                <div class="nc-video-lead">
                    <?php nc_overlay_card($lead_video, 'large'); ?>
                </div>
                <div class="nc-video-list">
                    <div class="nc-section-head nc-section-head-invert"><h2><?php esc_html_e('ویدئوهای مجله', 'natiluscamp'); ?></h2></div>
                    <?php foreach (array_slice($video_posts, 0, 4) as $post) : nc_mini_list_item($post); endforeach; ?>
                    <?php if (is_active_sidebar('video-sidebar')) dynamic_sidebar('video-sidebar'); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <div class="nc-container nc-home-main <?php echo esc_attr('sidebar-' . get_theme_mod('nc_sidebar_position', 'left')); ?>">
        <div class="nc-content-area">
            <div class="nc-section-head">
                <h2><?php echo is_paged() ? esc_html__('آرشیو نوشته‌ها', 'natiluscamp') : esc_html__('آخرین مطالب مجله', 'natiluscamp'); ?></h2>
                <a href="<?php echo esc_url(get_post_type_archive_link('post') ?: home_url('/mag/')); ?>"><?php esc_html_e('همه مطالب', 'natiluscamp'); ?></a>
            </div>
            <?php if (have_posts()) : ?>
                <div class="nc-card-grid nc-card-grid-mag">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php nc_post_card(get_the_ID()); ?>
                    <?php endwhile; ?>
                </div>
                <?php the_posts_pagination(['mid_size' => 2, 'prev_text' => __('قبلی', 'natiluscamp'), 'next_text' => __('بعدی', 'natiluscamp')]); ?>
            <?php else : ?>
                <?php get_template_part('template-parts/content', 'none'); ?>
            <?php endif; ?>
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
