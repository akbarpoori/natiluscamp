<?php
/**
 * Page template.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-single nc-page-single" id="primary">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?>>
            <header class="nc-single-header nc-page-header">
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-single-title"><?php the_title(); ?></h1>
            </header>
            <?php if (has_post_thumbnail()) : ?>
                <figure class="nc-featured-media"><?php the_post_thumbnail('nc-wide'); ?></figure>
            <?php endif; ?>
            <div class="nc-entry-content">
                <?php the_content(); ?>
                <?php wp_link_pages(['before' => '<div class="nc-page-links">' . esc_html__('صفحه‌ها:', 'natiluscamp'), 'after' => '</div>']); ?>
            </div>
        </article>
        <?php if (comments_open() || get_comments_number()) : ?>
            <div class="nc-comments nc-page-comments"><?php comments_template(); ?></div>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
