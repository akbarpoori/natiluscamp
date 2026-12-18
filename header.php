<?php
/**
 * Theme header.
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
    <div class="nc-header-inner">
        <div class="nc-brand">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="nc-logo" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                    <span class="nc-logo-main">NATILUS</span>
                    <span class="nc-logo-sub">CAMP STORE</span>
                </a>
            <?php endif; ?>
        </div>

        <button class="nc-nav-toggle" type="button" aria-expanded="false" aria-controls="nc-primary-menu">
            <span class="nc-toggle-bar"></span><span class="nc-toggle-bar"></span><span class="nc-toggle-bar"></span>
            <span class="screen-reader-text"><?php esc_html_e('باز کردن منو', 'natiluscamp'); ?></span>
        </button>

        <nav class="nc-primary-nav" aria-label="<?php esc_attr_e('ناوبری اصلی', 'natiluscamp'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'menu_id'        => 'nc-primary-menu',
                'container'      => false,
                'menu_class'     => 'nc-menu',
                'fallback_cb'    => 'nc_fallback_menu',
                'depth'          => 2,
            ]);
            ?>
        </nav>

        <div class="nc-header-actions">
            <button class="nc-search-toggle" type="button" aria-expanded="false" aria-controls="nc-header-search" aria-label="<?php esc_attr_e('جستجو', 'natiluscamp'); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m21 20-4.8-4.8a7.2 7.2 0 1 0-1.4 1.4L19.6 21 21 20ZM5 11.2a6.2 6.2 0 1 1 12.4 0 6.2 6.2 0 0 1-12.4 0Z"/></svg>
            </button>
            <a class="nc-shop-link" href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('فروشگاه', 'natiluscamp'); ?></a>
        </div>
    </div>

    <div id="nc-header-search" class="nc-header-search" hidden>
        <?php get_search_form(); ?>
    </div>
</header>

<div id="nc-content" class="nc-site-content">
