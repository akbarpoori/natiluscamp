<?php
/**
 * Lightweight theme guide page in wp-admin.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

add_action('admin_menu', static function (): void {
    add_theme_page(
        __('راهنمای قالب ناتیلوس کمپ', 'natiluscamp'),
        __('راهنمای ناتیلوس کمپ', 'natiluscamp'),
        'edit_theme_options',
        'natiluscamp-guide',
        'nc_render_theme_guide_page'
    );
});

function nc_render_theme_guide_page(): void
{
    if (!current_user_can('edit_theme_options')) {
        return;
    }
    $plugins = [
        'Natilus' => shortcode_exists('kic_related_products'),
        'Iran Outdoor Routes' => shortcode_exists('iran_routes_map'),
        'ReelsHive' => shortcode_exists('reelshive_gallery'),
        'Elementor' => did_action('elementor/loaded') || class_exists('\Elementor\Plugin'),
        'WooCommerce' => class_exists('WooCommerce'),
        'Rank Math/Yoast' => function_exists('nc_has_seo_plugin') && nc_has_seo_plugin(),
    ];
    ?>
    <div class="wrap nc-theme-guide">
        <h1><?php esc_html_e('راهنمای قالب ناتیلوس کمپ', 'natiluscamp'); ?></h1>
        <p class="description"><?php esc_html_e('این قالب برای مجله فروشگاه کمپ، ویدئو، نقشه ایران‌اوت‌دور و محتوای تولیدشده Natilus طراحی شده است.', 'natiluscamp'); ?></p>

        <h2><?php esc_html_e('وضعیت افزونه‌های مکمل', 'natiluscamp'); ?></h2>
        <table class="widefat striped" style="max-width:760px">
            <tbody>
            <?php foreach ($plugins as $name => $active) : ?>
                <tr>
                    <td><strong><?php echo esc_html($name); ?></strong></td>
                    <td><?php echo $active ? '<span style="color:#008a20;font-weight:700">' . esc_html__('فعال/شناسایی شد', 'natiluscamp') . '</span>' : '<span style="color:#996600">' . esc_html__('فعال نیست؛ قالب بدون خطا ادامه می‌دهد', 'natiluscamp') . '</span>'; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <h2><?php esc_html_e('شروع سریع', 'natiluscamp'); ?></h2>
        <ol style="line-height:2.1">
            <li><a href="<?php echo esc_url(admin_url('customize.php')); ?>"><?php esc_html_e('سفارشی‌سازی قالب', 'natiluscamp'); ?></a> — <?php esc_html_e('رنگ‌ها، صفحه اصلی، نقشه، ReelsHive، فروشگاه، صفحه نوشته و سئو را تنظیم کن.', 'natiluscamp'); ?></li>
            <li><a href="<?php echo esc_url(admin_url('nav-menus.php')); ?>"><?php esc_html_e('مدیریت منوها', 'natiluscamp'); ?></a> — <?php esc_html_e('منوی اصلی، منوی دسته‌بندی مجله و فوتر را اختصاص بده.', 'natiluscamp'); ?></li>
            <li><a href="<?php echo esc_url(admin_url('widgets.php')); ?>"><?php esc_html_e('مدیریت ابزارک‌ها', 'natiluscamp'); ?></a> — <?php esc_html_e('سایدبار صفحه اصلی، نقشه، بعد از محتوا، فروشگاه و فوتر را پر کن.', 'natiluscamp'); ?></li>
            <li><?php esc_html_e('برای دسته‌های مهم، در ویرایش دسته «رنگ دسته در مجله» را انتخاب کن تا کارت‌ها و هیرو هویت بصری بهتری بگیرند.', 'natiluscamp'); ?></li>
            <li><?php esc_html_e('برای مرکز مسیرها یک برگه بساز و قالب «مرکز مسیرها و نقشه ایران»، برای ویدئوها قالب «آرشیو ویدئوهای مجله» و برای صفحات فروشگاهی قالب «راهنمای خرید فروشگاهی» را انتخاب کن.', 'natiluscamp'); ?></li>
        </ol>

        <h2><?php esc_html_e('قالب‌های آماده', 'natiluscamp'); ?></h2>
        <ul style="line-height:2">
            <li><?php esc_html_e('مرکز مسیرها و نقشه ایران: Route Finder، نقشه، مسیرهای منتخب و تجهیزات پیشنهادی', 'natiluscamp'); ?></li>
            <li><?php esc_html_e('آرشیو ویدئوهای مجله: ویدئوهای معمولی یا گالری ReelsHive', 'natiluscamp'); ?></li>
            <li><?php esc_html_e('راهنمای خرید فروشگاهی: متن راهنما به‌همراه محصولات مرتبط Natilus', 'natiluscamp'); ?></li>
            <li><?php esc_html_e('تمام‌عرض و لندینگ: مناسب صفحات سفارشی Elementor', 'natiluscamp'); ?></li>
        </ul>
    </div>
    <?php
}
