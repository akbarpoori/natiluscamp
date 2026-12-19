<?php
/**
 * Site footer.
 *
 * @package NatilusCamp
 */
?>
</div>
<footer class="nc-site-footer">
    <div class="nc-container nc-footer-grid">
        <section class="nc-footer-brand">
            <?php if (has_custom_logo()) : ?>
                <div class="nc-footer-logo"><?php the_custom_logo(); ?></div>
            <?php else : ?>
                <a class="nc-brand nc-footer-logo" href="<?php echo esc_url(home_url('/')); ?>">
                    <span class="nc-brand-main"><?php esc_html_e('NATILUS', 'natiluscamp'); ?></span>
                    <span class="nc-brand-sub"><?php esc_html_e('CAMP MAG', 'natiluscamp'); ?></span>
                </a>
            <?php endif; ?>
            <p><?php esc_html_e('راهنمای خرید، تجربه مسیر و انتخاب درست تجهیزات طبیعت‌گردی؛ محتوای کاربردی برای سفرهای مطمئن‌تر.', 'natiluscamp'); ?></p>

            <?php $social_links = nc_social_links(); ?>
            <?php if (!empty($social_links)) : ?>
                <nav class="nc-social-links" aria-label="<?php esc_attr_e('شبکه‌های اجتماعی', 'natiluscamp'); ?>">
                    <?php foreach ($social_links as $key => $social) : ?>
                        <a class="nc-social-<?php echo esc_attr($key); ?>" href="<?php echo esc_url($social['url']); ?>" target="_blank" rel="noopener me"><?php echo esc_html($social['label']); ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </section>
        <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
            <?php foreach ([1,2,3] as $i) : if (is_active_sidebar('footer-' . $i)) : ?>
                <div class="nc-footer-widgets"><?php dynamic_sidebar('footer-' . $i); ?></div>
            <?php endif; endforeach; ?>
        <?php else : ?>
            <nav class="nc-footer-links" aria-label="<?php esc_attr_e('دسترسی سریع', 'natiluscamp'); ?>">
                <h2><?php esc_html_e('دسترسی سریع', 'natiluscamp'); ?></h2>
                <a href="<?php echo esc_url(nc_magazine_url()); ?>"><?php esc_html_e('مجله', 'natiluscamp'); ?></a>
                <a href="<?php echo esc_url(nc_routes_archive_url()); ?>"><?php esc_html_e('مسیرها', 'natiluscamp'); ?></a>
                <a href="<?php echo esc_url(nc_spots_archive_url()); ?>"><?php esc_html_e('نقاط طبیعی و کمپ', 'natiluscamp'); ?></a>
                <?php if (nc_videos_archive_url()) : ?>
                    <a href="<?php echo esc_url(nc_videos_archive_url()); ?>"><?php esc_html_e('ویدئوها', 'natiluscamp'); ?></a>
                <?php endif; ?>
                <a href="<?php echo esc_url(nc_guide_category_url()); ?>"><?php esc_html_e('آموزش و راهنما', 'natiluscamp'); ?></a>
            </nav>
            <section class="nc-footer-links">
                <h2><?php esc_html_e('موضوعات', 'natiluscamp'); ?></h2>
                <?php wp_list_categories(['title_li' => '', 'number' => 5, 'orderby' => 'count', 'order' => 'DESC']); ?>
            </section>
            <section class="nc-footer-newsletter">
                <h2><?php esc_html_e('جستجوی سریع', 'natiluscamp'); ?></h2>
                <?php get_search_form(); ?>
            </section>
        <?php endif; ?>
    </div>
    <div class="nc-footer-bottom">
        <div class="nc-container">
            <?php wp_nav_menu(['theme_location' => 'footer', 'container' => false, 'menu_class' => 'nc-footer-menu', 'fallback_cb' => false, 'depth' => 1]); ?>
            <span><?php echo esc_html(get_theme_mod('nc_footer_text') ?: sprintf(__('© %s ناتیلوس کمپ استور', 'natiluscamp'), date_i18n('Y'))); ?></span>
        </div>
    </div>
</footer>
<?php if (is_singular('post') && get_theme_mod('nc_show_reading_progress', true)) : ?>
    <div class="nc-reading-progress" aria-hidden="true"><span></span></div>
<?php endif; ?>
<?php if (get_theme_mod('nc_show_backtotop', true)) : ?>
    <button type="button" class="nc-backtotop" aria-label="<?php esc_attr_e('بازگشت به بالای صفحه', 'natiluscamp'); ?>">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M12 5.4 5.7 11.7l1.4 1.4 3.9-3.9V20h2v-10.8l3.9 3.9 1.4-1.4L12 5.4Z"/></svg>
    </button>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
