<?php
/**
 * Blog home.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-archive nc-blog-home" id="primary">
    <section class="nc-hero">
        <p class="nc-kicker"><?php esc_html_e('مجله ناتیلوس کمپ استور', 'natiluscamp'); ?></p>
        <h1><?php esc_html_e('راهنمای خرید، تجربه مسیر و انتخاب درست تجهیزات طبیعت‌گردی', 'natiluscamp'); ?></h1>
        <p><?php esc_html_e('محتوای خوانا، کاربردی و مستقیم از نیاز واقعی کمپرها؛ از راهنمای بالش گردنی تا مسیرهای جنگلی ایران.', 'natiluscamp'); ?></p>
        <div class="nc-hero-actions">
            <a class="nc-btn nc-btn-primary" href="<?php echo esc_url(home_url('/route/')); ?>"><?php esc_html_e('دیدن مسیرها', 'natiluscamp'); ?></a>
            <a class="nc-btn nc-btn-ghost" href="<?php echo esc_url(nc_store_url('shop/')); ?>"><?php esc_html_e('خرید تجهیزات', 'natiluscamp'); ?></a>
        </div>
    </section>

    <div class="nc-layout">
        <div class="nc-content-area">
            <h2 class="nc-section-heading"><?php esc_html_e('جدیدترین نوشته‌ها', 'natiluscamp'); ?></h2>
            <?php if (have_posts()) : ?>
                <div class="nc-card-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php nc_post_card(get_the_ID()); ?>
                    <?php endwhile; ?>
                </div>
                <?php the_posts_pagination(['mid_size' => 2, 'prev_text' => __('قبلی', 'natiluscamp'), 'next_text' => __('بعدی', 'natiluscamp')]); ?>
            <?php else : ?>
                <?php get_template_part('template-parts/content', 'none'); ?>
            <?php endif; ?>
        </div>
        <?php get_sidebar(); ?>
    </div>
</main>
<?php
get_footer();
