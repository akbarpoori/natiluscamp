<?php
/**
 * Archive template.
 *
 * @package NatilusCamp
 */

get_header();
$current_order = isset($_GET['nc_order']) ? sanitize_key(wp_unslash($_GET['nc_order'])) : 'new';
?>
<main class="nc-main nc-main-archive nc-magazine-archive" id="primary">
    <div class="nc-container">
        <header class="nc-archive-hero">
            <div>
                <?php nc_breadcrumbs(); ?>
                <?php the_archive_title('<h1 class="nc-archive-title">', '</h1>'); ?>
                <?php the_archive_description('<div class="nc-archive-desc">', '</div>'); ?>
                <?php if (is_author()) : ?>
                    <div class="nc-author-archive-profile">
                        <?php echo get_avatar(get_queried_object_id(), 72); ?>
                        <p><?php echo esc_html(get_the_author_meta('description', get_queried_object_id()) ?: __('مطالب این نویسنده در مجله ناتیلوس کمپ استور.', 'natiluscamp')); ?></p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="nc-archive-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="64" height="64"><path fill="currentColor" d="M4 4h13a3 3 0 0 1 3 3v13H7a3 3 0 0 1-3-3V4Zm2 2v11a1 1 0 0 0 1 1h11V7a1 1 0 0 0-1-1H6Zm2 3h8v2H8V9Zm0 4h8v2H8v-2Z"/></svg>
            </div>
        </header>

        <div class="nc-archive-toolbar">
            <span><?php echo esc_html(sprintf(_n('%s مطلب موجود است', '%s مطلب موجود است', (int) $wp_query->found_posts, 'natiluscamp'), number_format_i18n((int) $wp_query->found_posts))); ?></span>
            <nav aria-label="<?php esc_attr_e('مرتب‌سازی', 'natiluscamp'); ?>">
                <span><?php esc_html_e('مرتب‌سازی:', 'natiluscamp'); ?></span>
                <a class="<?php echo 'new' === $current_order ? 'is-active' : ''; ?>" href="<?php echo esc_url(remove_query_arg('nc_order')); ?>"><?php esc_html_e('جدیدترین', 'natiluscamp'); ?></a>
                <a class="<?php echo 'commented' === $current_order ? 'is-active' : ''; ?>" href="<?php echo esc_url(add_query_arg('nc_order', 'commented')); ?>"><?php esc_html_e('پربحث‌ترین', 'natiluscamp'); ?></a>
            </nav>
        </div>

        <div class="nc-layout">
            <div class="nc-content-area">
                <?php if (have_posts()) : ?>
                    <div class="nc-card-grid nc-card-grid-mag">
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
    </div>
</main>
<?php
get_footer();
