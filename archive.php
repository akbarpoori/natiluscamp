<?php
/**
 * Archive template.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-archive" id="primary">
    <div class="nc-archive-head">
        <?php nc_breadcrumbs(); ?>
        <?php the_archive_title('<h1 class="nc-archive-title">', '</h1>'); ?>
        <?php the_archive_description('<div class="nc-archive-desc">', '</div>'); ?>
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
