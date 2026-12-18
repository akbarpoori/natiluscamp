<?php
/**
 * Search results.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-archive nc-search-page" id="primary">
    <div class="nc-container">
        <header class="nc-archive-hero nc-search-hero">
            <div>
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-archive-title"><?php printf(esc_html__('نتایج جستجو برای: %s', 'natiluscamp'), '<span class="nc-search-term">' . esc_html(get_search_query()) . '</span>'); ?></h1>
                <p class="nc-archive-desc"><?php echo esc_html(sprintf(_n('%s نتیجه پیدا شد', '%s نتیجه پیدا شد', (int) $wp_query->found_posts, 'natiluscamp'), number_format_i18n((int) $wp_query->found_posts))); ?></p>
            </div>
            <div class="nc-archive-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="64" height="64"><path fill="currentColor" d="m21 19.6-5.8-5.8a7.5 7.5 0 1 0-1.4 1.4l5.8 5.8a1 1 0 0 0 1.4-1.4ZM4 10.5a6.5 6.5 0 1 1 13 0 6.5 6.5 0 0 1-13 0Z"/></svg></div>
        </header>
        <div class="nc-search-page-form"><?php get_search_form(); ?></div>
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
