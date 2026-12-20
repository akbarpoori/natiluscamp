<?php
/**
 * Template Name: آرشیو ویدئوهای مجله
 * Template Post Type: page
 *
 * @package NatilusCamp
 */

get_header();
$video_posts = nc_get_video_posts(18);
?>
<main class="nc-main nc-main-archive nc-video-archive" id="primary">
    <div class="nc-container">
        <header class="nc-archive-hero nc-video-hero">
            <div>
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-archive-title"><?php the_title(); ?></h1>
                <div class="nc-archive-desc"><?php the_excerpt(); ?></div>
            </div>
            <div class="nc-archive-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="64" height="64"><path fill="currentColor" d="M5 4h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm5 4v8l7-4-7-4Z"/></svg></div>
        </header>

        <?php if (have_posts()) : while (have_posts()) : the_post(); if (trim(get_the_content())) : ?>
            <div class="nc-page-intro nc-entry-content"><?php the_content(); ?></div>
        <?php endif; endwhile; endif; ?>

        <?php if (function_exists('nc_reels_archive_url') && nc_reels_archive_url()) : ?>
            <div class="nc-reels-archive-linkbox">
                <div><strong><?php esc_html_e('ریلز ناتیلوس', 'natiluscamp'); ?></strong><span><?php esc_html_e('تماشای ریل‌های کوتاه در آرشیو اختصاصی با نمای تمام‌صفحه', 'natiluscamp'); ?></span></div>
                <a class="nc-btn nc-btn-primary" href="<?php echo esc_url(nc_reels_archive_url()); ?>"><?php esc_html_e('ورود به آرشیو ریلز', 'natiluscamp'); ?></a>
            </div>
        <?php endif; ?>

        <?php if (!empty($video_posts)) : ?>
            <div class="nc-card-grid nc-card-grid-mag nc-video-grid-archive">
                <?php foreach ($video_posts as $post) : ?>
                    <article class="nc-card nc-video-card">
                        <a class="nc-card-media" href="<?php echo esc_url(get_permalink($post)); ?>">
                            <?php echo has_post_thumbnail($post) ? get_the_post_thumbnail($post, 'nc-card', ['loading' => 'lazy']) : '<span class="nc-thumb-fallback"></span>'; ?>
                            <span class="nc-play-badge" aria-hidden="true">▶</span>
                        </a>
                        <div class="nc-card-body">
                            <h2 class="nc-card-title"><a href="<?php echo esc_url(get_permalink($post)); ?>"><?php echo esc_html(get_the_title($post)); ?></a></h2>
                            <div class="nc-card-meta"><span><?php echo esc_html(get_the_date('', $post)); ?></span><span><?php echo esc_html(sprintf(__('%d دقیقه مطالعه', 'natiluscamp'), nc_reading_time((int) $post->ID))); ?></span></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php elseif (nc_reelshive_gallery_id() && shortcode_exists('reelshive_gallery')) : ?>
            <div class="nc-page-reelshive"><?php echo do_shortcode('[reelshive_gallery id="' . (int) nc_reelshive_gallery_id() . '"]'); ?></div>
        <?php else : ?>
            <?php get_template_part('template-parts/content', 'none'); ?>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
