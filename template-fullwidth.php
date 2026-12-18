<?php
/**
 * Template Name: تمام‌عرض ناتیلوس
 * Template Post Type: post, page, route, spot
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-single nc-main-fullwidth" id="primary">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?>>
            <header class="nc-single-header">
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-single-title"><?php the_title(); ?></h1>
            </header>
            <div class="nc-entry-content nc-entry-fullwidth">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
