<?php
/**
 * Blog sidebar.
 *
 * @package NatilusCamp
 */

if (!is_active_sidebar('blog-sidebar') && !is_singular('post')) {
    return;
}
?>
<aside class="nc-sidebar" aria-label="<?php esc_attr_e('ابزارک‌های وبلاگ', 'natiluscamp'); ?>">
    <?php if (is_active_sidebar('blog-sidebar')) : ?>
        <?php dynamic_sidebar('blog-sidebar'); ?>
    <?php else : ?>
        <?php if (is_singular('post') && shortcode_exists('kic_related_products')) : ?>
            <section class="nc-widget nc-widget-products">
                <?php echo do_shortcode('[kic_related_products count="4"]'); ?>
            </section>
        <?php endif; ?>

        <section class="nc-widget">
            <h2 class="nc-widget-title"><?php esc_html_e('جستجو', 'natiluscamp'); ?></h2>
            <?php get_search_form(); ?>
        </section>

        <section class="nc-widget">
            <h2 class="nc-widget-title"><?php esc_html_e('نوشته‌های تازه', 'natiluscamp'); ?></h2>
            <ul class="nc-recent-list">
                <?php foreach (get_posts(['numberposts' => 5]) as $recent_post) : ?>
                    <li><a href="<?php echo esc_url(get_permalink($recent_post)); ?>"><?php echo esc_html(get_the_title($recent_post)); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="nc-widget">
            <h2 class="nc-widget-title"><?php esc_html_e('دسته‌بندی‌ها', 'natiluscamp'); ?></h2>
            <ul class="nc-cat-list">
                <?php wp_list_categories(['title_li' => '', 'number' => 8]); ?>
            </ul>
        </section>
    <?php endif; ?>
</aside>
