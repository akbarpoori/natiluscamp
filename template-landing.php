<?php
/**
 * Template Name: صفحه فرود کمپین
 * Template Post Type: page
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-single nc-main-landing" id="primary">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?>>
            <div class="nc-entry-content nc-entry-fullwidth">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
