<?php
/**
 * Theme footer.
 *
 * @package NatilusCamp
 */
?>
</div><!-- #nc-content -->

<footer class="nc-site-footer">
    <div class="nc-footer-grid">
        <section class="nc-footer-brand">
            <a class="nc-logo nc-logo-footer" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="nc-logo-main">NATILUS</span>
                <span class="nc-logo-sub">CAMP STORE</span>
            </a>
            <p><?php esc_html_e('مجله تخصصی سفر، کمپینگ، کوهنوردی و تجهیزات طبیعت‌گردی ناتیلوس؛ راهنمای خرید، تجربه مسیر و انتخاب درست تجهیزات.', 'natiluscamp'); ?></p>
            <a class="nc-footer-shop" href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('ورود به فروشگاه ناتیلوس', 'natiluscamp'); ?></a>
        </section>

        <?php for ($i = 1; $i <= 3; $i++) : ?>
            <?php if (is_active_sidebar('footer-' . $i)) : ?>
                <div class="nc-footer-col">
                    <?php dynamic_sidebar('footer-' . $i); ?>
                </div>
            <?php elseif (1 === $i) : ?>
                <div class="nc-footer-col">
                    <h2><?php esc_html_e('دسترسی سریع', 'natiluscamp'); ?></h2>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'nc-footer-menu',
                        'fallback_cb'    => 'nc_fallback_menu',
                        'depth'          => 1,
                    ]);
                    ?>
                </div>
            <?php elseif (2 === $i) : ?>
                <div class="nc-footer-col">
                    <h2><?php esc_html_e('موضوعات محبوب', 'natiluscamp'); ?></h2>
                    <ul class="nc-footer-links">
                        <li><a href="<?php echo esc_url(nc_guide_category_url()); ?>"><?php esc_html_e('راهنمای خرید', 'natiluscamp'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/route/')); ?>"><?php esc_html_e('مسیرهای طبیعت‌گردی', 'natiluscamp'); ?></a></li>
                        <li><a href="<?php echo esc_url(home_url('/spot/')); ?>"><?php esc_html_e('نقاط دیدنی', 'natiluscamp'); ?></a></li>
                    </ul>
                </div>
            <?php else : ?>
                <div class="nc-footer-col">
                    <h2><?php esc_html_e('جستجو در مجله', 'natiluscamp'); ?></h2>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        <?php endfor; ?>
    </div>

    <div class="nc-footer-bottom">
        <span><?php echo esc_html(sprintf(__('© %s ناتیلوس کمپ استور', 'natiluscamp'), date_i18n('Y'))); ?></span>
        <span><?php esc_html_e('ساخته‌شده برای خوانش بهتر تجربه‌های طبیعت', 'natiluscamp'); ?></span>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
