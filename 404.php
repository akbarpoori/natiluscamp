<?php
/**
 * 404 template.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-archive" id="primary">
    <section class="nc-empty nc-404">
        <h1><?php esc_html_e('این صفحه پیدا نشد', 'natiluscamp'); ?></h1>
        <p><?php esc_html_e('شاید مسیر را اشتباه آمده‌اید؛ با جستجو مسیر درست را پیدا کنید.', 'natiluscamp'); ?></p>
        <?php get_search_form(); ?>
        <div class="nc-hero-actions">
            <a class="nc-btn nc-btn-primary" href="<?php echo esc_url(nc_magazine_url()); ?>"><?php esc_html_e('بازگشت به مجله', 'natiluscamp'); ?></a>
            <a class="nc-btn nc-btn-ghost" href="<?php echo esc_url(nc_routes_archive_url()); ?>"><?php esc_html_e('مشاهده مسیرها', 'natiluscamp'); ?></a>
        </div>
    </section>
</main>
<?php
get_footer();
