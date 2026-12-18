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
        <?php nc_fallback_sidebar_widgets(); ?>
    <?php endif; ?>
</aside>
