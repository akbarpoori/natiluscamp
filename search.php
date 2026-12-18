<?php
/**
 * Search results.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-archive" id="primary">
    <div class="nc-archive-head">
        <h1 class="nc-archive-title"><?php printf(esc_html__('نتایج جستجو برای: %s', 'natiluscamp'), '<span>' . esc_html(get_search_query()) . '</span>'); ?></h1>
    </div>

    <div class="nc-layout">
        <div class="nc-content-area">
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
