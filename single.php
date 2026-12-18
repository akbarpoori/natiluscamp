<?php
/**
 * Single post.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-single" id="primary">
    <?php while (have_posts()) : the_post(); ?>
        <?php $wide = nc_is_outdoor(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?>>
            <header class="nc-single-header">
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-single-title"><?php the_title(); ?></h1>
                <?php nc_reading_meta(get_the_ID()); ?>
            </header>

            <?php if (has_post_thumbnail() && !$wide) : ?>
                <figure class="nc-featured-media">
                    <?php the_post_thumbnail('nc-wide'); ?>
                </figure>
            <?php endif; ?>

            <div class="nc-layout nc-layout-single">
                <div class="nc-content-area">
                    <div class="nc-entry-content">
                        <?php the_content(); ?>
                        <?php wp_link_pages(['before' => '<div class="nc-page-links">' . esc_html__('صفحه‌ها:', 'natiluscamp'), 'after' => '</div>']); ?>
                    </div>

                    <?php $tags = get_the_tags(); ?>
                    <?php if ($tags) : ?>
                        <div class="nc-tags">
                            <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo esc_url(get_tag_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (get_theme_mod('nc_show_author_box', true)) : ?>
                    <div class="nc-author-box">
                        <div class="nc-author-avatar"><?php echo get_avatar(get_the_author_meta('ID'), 72); ?></div>
                        <div>
                            <strong><?php echo esc_html(get_the_author_meta('display_name')); ?></strong>
                            <p><?php echo esc_html(get_the_author_meta('description') ?: __('تحریریه مجله ناتیلوس کمپ استور', 'natiluscamp')); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (comments_open() || get_comments_number()) : ?>
                        <div class="nc-comments">
                            <?php comments_template(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!$wide) : ?>
                    <?php get_sidebar(); ?>
                <?php endif; ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
