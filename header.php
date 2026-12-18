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
            <button class="nc-icon-btn nc-search-toggle" type="button" aria-expanded="false" aria-controls="nc-header-search" aria-label="<?php esc_attr_e('جستجو', 'natiluscamp'); ?>">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="m21 19.6-5.8-5.8a7.5 7.5 0 1 0-1.4 1.4l5.8 5.8a1 1 0 0 0 1.4-1.4ZM4 10.5a6.5 6.5 0 1 1 13 0 6.5 6.5 0 0 1-13 0Z"/></svg>
            </button>
            <?php if (get_theme_mod('nc_show_shop_cta', true)) : ?>
                <a class="nc-shop-link" href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('فروشگاه', 'natiluscamp'); ?></a>
            <?php endif; ?>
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
    <?php if (get_theme_mod('nc_show_categorybar', true) && (has_nav_menu('top') || !empty($nc_category_items))) : ?>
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
            <span><?php esc_html_e('جستجو در راهنماها، مسیرها و تجهیزات', 'natiluscamp'); ?></span>
        </div>
    </div>
    <div id="nc-mobile-panel" class="nc-mobile-panel" hidden>
        <nav aria-label="<?php esc_attr_e('منوی موبایل', 'natiluscamp'); ?>">
            <?php wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nc-mobile-menu', 'fallback_cb' => 'nc_fallback_menu', 'depth' => 2]); ?>
        </nav>
        <a class="nc-btn nc-btn-primary" href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('ورود به فروشگاه', 'natiluscamp'); ?></a>
    </div>
</header>
<div id="nc-content" class="nc-site-content">
