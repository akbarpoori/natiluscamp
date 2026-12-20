<?php
/**
 * Template Name: آرشیو ریلز
 * Template Post Type: page
 *
 * @package NatilusCamp
 */

get_header();
$gallery_id = function_exists('nc_reelshive_gallery_id') ? nc_reelshive_gallery_id() : 0;
$reels = function_exists('nc_get_reels_from_gallery') ? nc_get_reels_from_gallery($gallery_id) : [];
$gallery_post = $gallery_id ? get_post($gallery_id) : null;
ob_start();
if (have_posts()) :
    while (have_posts()) : the_post();
        the_content();
    endwhile;
endif;
$page_content = trim((string) ob_get_clean());
$archive_intro = trim((string) wp_strip_all_tags($page_content));
if ('' === $archive_intro && $gallery_post) {
    $archive_intro = trim((string) wp_strip_all_tags((string) $gallery_post->post_excerpt . ' ' . (string) $gallery_post->post_content));
}
$count = count($reels);
?>
<main class="nc-main nc-reels-archive-page" id="primary" data-nc-reels-archive>
    <div class="nc-container">
        <header class="nc-reels-archive-hero">
            <div>
                <?php nc_breadcrumbs(); ?>
                <span class="nc-section-badge"><?php esc_html_e('آرشیو ریلز', 'natiluscamp'); ?></span>
                <h1><?php the_title(); ?></h1>
                <p><?php echo esc_html(sprintf(_n('%s ریل در آرشیو ناتیلوس موجود است', '%s ریل در آرشیو ناتیلوس موجود است', $count, 'natiluscamp'), number_format_i18n($count))); ?></p>
            </div>
            <div class="nc-reels-archive-actions">
                <a class="nc-btn nc-btn-ghost" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('بازگشت به صفحه اصلی', 'natiluscamp'); ?></a>
            </div>
        </header>

        <?php if (!empty($reels)) : ?>
            <section class="nc-reels-grid" aria-label="<?php esc_attr_e('همه ریلزها', 'natiluscamp'); ?>">
                <?php foreach ($reels as $index => $reel) : ?>
                    <article class="nc-reel-archive-card">
                        <button class="nc-reel-open" type="button" data-reel-index="<?php echo esc_attr((string) $index); ?>" data-video="<?php echo esc_url($reel['url']); ?>" data-title="<?php echo esc_attr($reel['title']); ?>" data-description="<?php echo esc_attr($reel['description']); ?>" data-date="<?php echo esc_attr((string) $reel['date']); ?>">
                            <span class="nc-reel-thumb" aria-hidden="true">
                                <video src="<?php echo esc_url($reel['url']); ?>" muted playsinline preload="metadata"></video>
                                <span class="nc-reel-play-icon"><svg viewBox="0 0 24 24" width="28" height="28"><path fill="currentColor" d="M8 5v14l11-7Z"/></svg></span>
                            </span>
                            <span class="nc-reel-card-copy">
                                <strong><?php echo esc_html($reel['title']); ?></strong>
                                <?php if (!empty($reel['date'])) : ?><small><?php echo esc_html($reel['date']); ?></small><?php endif; ?>
                            </span>
                        </button>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php else : ?>
            <section class="nc-empty">
                <h2><?php esc_html_e('هنوز ریلی پیدا نشد', 'natiluscamp'); ?></h2>
                <p><?php esc_html_e('گالری ReelsHive یا ویدئوهای آن در دسترس نیست.', 'natiluscamp'); ?></p>
            </section>
        <?php endif; ?>

        <section class="nc-reels-description">
            <h2><?php esc_html_e('درباره ریلزهای ناتیلوس', 'natiluscamp'); ?></h2>
            <?php if ('' !== trim((string) $page_content)) : ?>
                <div class="nc-entry-content"><?php echo $page_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- page content. ?></div>
            <?php else : ?>
                <p><?php echo esc_html($archive_intro ?: __('ریلزهای کوتاه ناتیلوس برای دیدن سریع تجربه‌های مسیر، معرفی تجهیزات و نکات کاربردی کمپینگ و طبیعت‌گردی منتشر می‌شوند. روی هر ریل بزنید تا در نمای تمام‌صفحه با توضیحات آن تماشا کنید.', 'natiluscamp')); ?></p>
            <?php endif; ?>
        </section>
    </div>

    <div class="nc-reel-viewer" hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e('نمایش ریل', 'natiluscamp'); ?>">
        <div class="nc-reel-viewer-backdrop" data-reel-close></div>
        <div class="nc-reel-viewer-shell">
            <button class="nc-reel-viewer-close" type="button" data-reel-close aria-label="<?php esc_attr_e('بستن و بازگشت به آرشیو', 'natiluscamp'); ?>">×</button>
            <button class="nc-reel-nav nc-reel-prev" type="button" data-reel-prev aria-label="<?php esc_attr_e('ریل قبلی', 'natiluscamp'); ?>">›</button>
            <div class="nc-reel-viewer-video-wrap">
                <video class="nc-reel-viewer-video" controls playsinline preload="metadata"></video>
            </div>
            <button class="nc-reel-nav nc-reel-next" type="button" data-reel-next aria-label="<?php esc_attr_e('ریل بعدی', 'natiluscamp'); ?>">‹</button>
            <aside class="nc-reel-viewer-details">
                <span class="nc-section-badge"><?php esc_html_e('ریلز ناتیلوس', 'natiluscamp'); ?></span>
                <h2 class="nc-reel-viewer-title"></h2>
                <div class="nc-reel-viewer-date"></div>
                <p class="nc-reel-viewer-description"></p>
                <button class="nc-btn nc-btn-primary" type="button" data-reel-close><?php esc_html_e('بازگشت به آرشیو ریلز', 'natiluscamp'); ?></button>
            </aside>
        </div>
    </div>
</main>
<?php
get_footer();
