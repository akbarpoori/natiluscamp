<?php
/**
 * Main index template.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-archive" id="primary">
    <div class="nc-container">
        <header class="nc-archive-hero">
            <div>
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-archive-title"><?php echo esc_html(get_bloginfo('name') ?: __('مجله ناتیلوس', 'natiluscamp')); ?></h1>
                <p class="nc-archive-desc"><?php echo esc_html(get_bloginfo('description')); ?></p>
            </div>
        </header>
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
