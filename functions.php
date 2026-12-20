<?php
/**
 * Natilus Camp theme bootstrap.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

define('NC_VERSION', '0.9.0');
define('NC_DIR', get_template_directory());
define('NC_URI', get_template_directory_uri());

require_once NC_DIR . '/inc/template-functions.php';
require_once NC_DIR . '/inc/frontend-extras.php';
require_once NC_DIR . '/inc/magazine.php';
require_once NC_DIR . '/inc/reels.php';
require_once NC_DIR . '/inc/post-views.php';
require_once NC_DIR . '/inc/customizer.php';
require_once NC_DIR . '/inc/category-colors.php';
require_once NC_DIR . '/inc/block-patterns.php';
require_once NC_DIR . '/inc/admin-page.php';

if (!isset($content_width)) {
    $content_width = 790;
}

add_action('after_setup_theme', static function (): void {
    load_theme_textdomain('natiluscamp', NC_DIR . '/languages');

    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('wp-block-styles');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('custom-background');
    add_theme_support('custom-header', [
        'default-image' => '',
        'width' => 1600,
        'height' => 420,
        'flex-width' => true,
        'flex-height' => true,
        'header-text' => false,
    ]);
    add_theme_support('post-formats', ['video', 'gallery']);
    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets',
    ]);
    add_theme_support('custom-logo', [
        'height'      => 120,
        'width'       => 360,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    register_nav_menus([
        'primary' => __('منوی اصلی', 'natiluscamp'),
        'footer'  => __('منوی فوتر', 'natiluscamp'),
        'top'     => __('منوی دسته‌بندی بالای مجله', 'natiluscamp'),
    ]);

    set_post_thumbnail_size(960, 540, true);
    add_image_size('nc-card', 640, 400, true);
    add_image_size('nc-wide', 1280, 620, true);

    add_editor_style('assets/css/editor.css');
});


add_action('elementor/theme/register_locations', static function ($elementor_theme_manager): void {
    if (method_exists($elementor_theme_manager, 'register_all_core_location')) {
        $elementor_theme_manager->register_all_core_location();
    }
});

add_action('elementor/elements/categories_registered', static function ($elements_manager): void {
    $elements_manager->add_category('natiluscamp', ['title' => __('ناتیلوس کمپ', 'natiluscamp'), 'icon' => 'fa fa-mountain']);
});

add_action('elementor/widgets/register', static function ($widgets_manager): void {
    require_once NC_DIR . '/inc/elementor-widgets.php';
    if (function_exists('nc_register_elementor_widgets')) {
        nc_register_elementor_widgets($widgets_manager);
    }
}, 20);

add_action('widgets_init', static function (): void {
    $widget_args = [
        'before_widget' => '<section id="%1$s" class="nc-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="nc-widget-title">',
        'after_title'   => '</h2>',
    ];

    register_sidebar(array_merge($widget_args, [
        'name'        => __('سایدبار صفحه اصلی مجله', 'natiluscamp'),
        'id'          => 'home-sidebar',
        'description' => __('ابزارک‌های کنار گرید صفحه اصلی مجله', 'natiluscamp'),
    ]));

    register_sidebar(array_merge($widget_args, [
        'name'        => __('ناحیه ابزارک بخش ویدئوها', 'natiluscamp'),
        'id'          => 'video-sidebar',
        'description' => __('ابزارک‌های کنار بخش ویدئوهای صفحه اصلی', 'natiluscamp'),
    ]));

    register_sidebar(array_merge($widget_args, [
        'name'        => __('ناحیه نقشه و مسیرهای صفحه اصلی', 'natiluscamp'),
        'id'          => 'home-outdoor',
        'description' => __('ابزارک‌های نقشه ایران، مسیرها و نقاط طبیعی در صفحه اصلی', 'natiluscamp'),
    ]));

    register_sidebar(array_merge($widget_args, [
        'name'        => __('بعد از محتوای نوشته', 'natiluscamp'),
        'id'          => 'single-after-content',
        'description' => __('ابزارک‌های انتهای نوشته؛ مناسب محصولات مرتبط Natilus یا مسیرهای مرتبط', 'natiluscamp'),
    ]));

    register_sidebar(array_merge($widget_args, [
        'name'        => __('سایدبار وبلاگ', 'natiluscamp'),
        'id'          => 'blog-sidebar',
        'description' => __('ابزارک‌های کنار نوشته‌ها و آرشیو وبلاگ', 'natiluscamp'),
    ]));

    foreach ([1, 2, 3] as $footer_col) {
        register_sidebar(array_merge($widget_args, [
            'name'        => sprintf(__('ستون فوتر %d', 'natiluscamp'), $footer_col),
            'id'          => 'footer-' . $footer_col,
            'description' => __('ابزارک‌های پایانی سایت', 'natiluscamp'),
        ]));
    }
});

add_action('wp_head', static function (): void {
    echo '<script id="natiluscamp-theme-init">try{var ncStored=localStorage.getItem("nc-theme");var ncTheme=ncStored||(window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches?"dark":"light");document.documentElement.setAttribute("data-nc-theme",ncTheme)}catch(e){document.documentElement.setAttribute("data-nc-theme","light")}</script>' . "\n";
}, 1);

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style('natiluscamp-main', NC_URI . '/assets/css/main.css', [], NC_VERSION);
    wp_enqueue_script('natiluscamp-main', NC_URI . '/assets/js/main.js', [], NC_VERSION, true);
});

// The static front page renders the theme's custom magazine layout, not the
// page's Elementor content. Elementor still loads its frontend assets there
// (without printing elementorFrontendConfig), which both wastes bandwidth and
// throws a ReferenceError. Strip them unless the front-content section is on.
add_action('wp_enqueue_scripts', static function (): void {
    if (!is_front_page() || get_theme_mod('nc_show_front_content', false)) {
        return;
    }
    foreach (['elementor-frontend', 'elementor-frontend-modules'] as $script) {
        wp_dequeue_script($script);
    }
    foreach (['elementor-frontend', 'swiper', 'e-swiper'] as $style) {
        wp_dequeue_style($style);
    }
}, 100);

add_filter('body_class', static function (array $classes): array {
    if (is_singular(['route', 'spot'])) {
        $classes[] = 'nc-outdoor-single';
    }
    if (is_singular() && !is_page()) {
        $classes[] = 'nc-reading';
    }
    if (get_theme_mod('nc_sticky_header', true)) {
        $classes[] = 'nc-has-sticky-header';
    }
    return array_unique($classes);
});


add_action('pre_get_posts', static function (WP_Query $query): void {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }
    if ($query->is_home()) {
        $query->set('posts_per_page', 9);
        $query->set('ignore_sticky_posts', true);
    }
    if (!$query->is_archive()) {
        return;
    }
    if (isset($_GET['nc_order']) && 'commented' === sanitize_key(wp_unslash($_GET['nc_order']))) {
        $query->set('orderby', 'comment_count date');
    }
});

add_action('init', static function (): void {
    if (!get_option('nc_sticky_header_enabled_v1')) {
        set_theme_mod('nc_sticky_header', true);
        update_option('nc_sticky_header_enabled_v1', 1, false);
    }
    if (!get_option('nc_editor_picks_views_v1')) {
        set_theme_mod('nc_featured_order', 'views');
        update_option('nc_editor_picks_views_v1', 1, false);
    }
});

add_filter('excerpt_length', static fn (): int => 24);
add_filter('excerpt_more', static fn (): string => '…');
