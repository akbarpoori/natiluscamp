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
            <a class="nc-brand nc-footer-logo" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="nc-brand-main"><?php esc_html_e('NATILUS', 'natiluscamp'); ?></span>
                <span class="nc-brand-sub"><?php esc_html_e('CAMP MAG', 'natiluscamp'); ?></span>
            </a>
            <p><?php esc_html_e('راهنمای خرید، تجربه مسیر و انتخاب درست تجهیزات طبیعت‌گردی؛ محتوای کاربردی برای سفرهای مطمئن‌تر.', 'natiluscamp'); ?></p>
            <a class="nc-footer-shop" href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('ورود به فروشگاه ناتیلوس', 'natiluscamp'); ?></a>
        </section>
        <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
            <?php foreach ([1,2,3] as $i) : if (is_active_sidebar('footer-' . $i)) : ?>
                <div class="nc-footer-widgets"><?php dynamic_sidebar('footer-' . $i); ?></div>
            <?php endif; endforeach; ?>
        <?php else : ?>
            <nav class="nc-footer-links" aria-label="<?php esc_attr_e('دسترسی سریع', 'natiluscamp'); ?>">
                <h2><?php esc_html_e('دسترسی سریع', 'natiluscamp'); ?></h2>
                <a href="<?php echo esc_url(home_url('/mag/')); ?>"><?php esc_html_e('مجله', 'natiluscamp'); ?></a>
                <a href="<?php echo esc_url(home_url('/route/')); ?>"><?php esc_html_e('مسیرها', 'natiluscamp'); ?></a>
                <a href="<?php echo esc_url(nc_guide_category_url()); ?>"><?php esc_html_e('آموزش و راهنما', 'natiluscamp'); ?></a>
                <a href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('فروشگاه', 'natiluscamp'); ?></a>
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
<?php wp_footer(); ?>
</body>
</html>
