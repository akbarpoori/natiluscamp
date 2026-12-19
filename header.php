<?php
/**
 * Site header.
 *
 * @package NatilusCamp
 */
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="nc-skip-link" href="#nc-content"><?php esc_html_e('پرش به محتوا', 'natiluscamp'); ?></a>
<header class="nc-site-header">
    <div class="nc-topbar nc-container">
        <div class="nc-brand-box">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="nc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php bloginfo('name'); ?>">
                    <span class="nc-brand-main"><?php esc_html_e('NATILUS', 'natiluscamp'); ?></span>
                    <span class="nc-brand-sub"><?php esc_html_e('CAMP MAG', 'natiluscamp'); ?></span>
                </a>
            <?php endif; ?>
        </div>
        <nav class="nc-primary-nav" aria-label="<?php esc_attr_e('منوی اصلی', 'natiluscamp'); ?>">
            <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nc-menu', 'fallback_cb' => 'nc_fallback_menu', 'depth' => 2]); ?>
        </nav>
        <div class="nc-header-actions">
            <a class="nc-store-btn" href="<?php echo esc_url(nc_store_url()); ?>">
                <svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="currentColor" d="M7 21a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm10 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM4.2 4l.4 2H23l-2.2 9.2a2 2 0 0 1-2 1.6H8.7a2 2 0 0 1-2-1.6L4.5 6H2V4h2.2Zm3 6 1 4.8h10.1l1.3-4.8H7.2Z" transform="translate(0 -2)"/></svg>
                <span><?php esc_html_e('فروشگاه', 'natiluscamp'); ?></span>
            </a>
            <button class="nc-icon-btn nc-theme-toggle" type="button" aria-label="<?php esc_attr_e('تغییر حالت روشن و تاریک', 'natiluscamp'); ?>" aria-pressed="false">
                <svg class="nc-moon-icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M20.7 15.2A8.8 8.8 0 0 1 8.8 3.3a.8.8 0 0 0-1-1A10.5 10.5 0 1 0 21.7 16a.8.8 0 0 0-1-.8Z"/></svg>
                <svg class="nc-sun-icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M12 17a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0-15v3m0 12v3M2 12h3m12 0h3M4.9 4.9l2.1 2.1m8 8 2.1 2.1m0-12.1-2.1 2.1m-8 8-2.1 2.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" fill="none"/></svg>
            </button>
            <button class="nc-icon-btn nc-search-toggle" type="button" aria-expanded="false" aria-controls="nc-header-search" aria-label="<?php esc_attr_e('جستجو', 'natiluscamp'); ?>">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="m21 19.6-5.8-5.8a7.5 7.5 0 1 0-1.4 1.4l5.8 5.8a1 1 0 0 0 1.4-1.4ZM4 10.5a6.5 6.5 0 1 1 13 0 6.5 6.5 0 0 1-13 0Z"/></svg>
            </button>
            <button class="nc-menu-toggle" type="button" aria-expanded="false" aria-controls="nc-mobile-panel" aria-label="<?php esc_attr_e('باز کردن منو', 'natiluscamp'); ?>"><span></span><span></span><span></span></button>
        </div>
    </div>
    <?php
    $nc_category_items = [];
    if (!has_nav_menu('top')) {
        $nc_primary_urls = [];
        $nc_locations = get_nav_menu_locations();
        if (!empty($nc_locations['primary'])) {
            foreach ((array) wp_get_nav_menu_items($nc_locations['primary']) as $nc_menu_item) {
                $nc_primary_urls[] = strtolower(untrailingslashit((string) (wp_parse_url($nc_menu_item->url, PHP_URL_PATH) ?: '/')));
            }
        }
        foreach (get_categories(['hide_empty' => false, 'number' => 9, 'orderby' => 'count', 'order' => 'DESC']) as $nc_category) {
            $nc_link = get_category_link($nc_category);
            $nc_key = strtolower(untrailingslashit((string) (wp_parse_url($nc_link, PHP_URL_PATH) ?: '/')));
            if (get_theme_mod('nc_categorybar_dedupe_primary', true) && in_array($nc_key, $nc_primary_urls, true)) {
                continue;
            }
            $nc_category_items[] = [$nc_link, $nc_category->name];
        }
    }
    ?>
    <?php if (get_theme_mod('nc_show_categorybar', false) && (has_nav_menu('top') || !empty($nc_category_items))) : ?>
    <nav class="nc-categorybar" aria-label="<?php esc_attr_e('دسته‌بندی مجله', 'natiluscamp'); ?>">
        <div class="nc-container">
            <?php if (has_nav_menu('top')) : ?>
                <?php wp_nav_menu(['theme_location' => 'top', 'container' => false, 'menu_class' => 'nc-category-menu', 'fallback_cb' => false, 'depth' => 1]); ?>
            <?php else : ?>
                <ul class="nc-category-menu">
                    <?php foreach ($nc_category_items as [$nc_link, $nc_name]) : ?>
                        <li><a href="<?php echo esc_url($nc_link); ?>"><?php echo esc_html($nc_name); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </nav>
    <?php endif; ?>
    <div id="nc-header-search" class="nc-header-search" hidden>
        <div class="nc-container nc-search-inner">
            <?php get_search_form(); ?>
            <span><?php esc_html_e('جستجو در مطالب، راهنماها، مسیرها و تجهیزات', 'natiluscamp'); ?></span>
        </div>
    </div>
    <div id="nc-mobile-panel" class="nc-mobile-panel" hidden>
        <nav aria-label="<?php esc_attr_e('منوی موبایل', 'natiluscamp'); ?>">
            <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nc-mobile-menu', 'fallback_cb' => 'nc_fallback_menu', 'depth' => 2]); ?>
        </nav>
    </div>
</header>
<div id="nc-content" class="nc-site-content">
