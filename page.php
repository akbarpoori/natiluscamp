<?php
/**
 * Page template.
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-main-single" id="primary">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?>>
            <header class="nc-single-header">
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-single-title"><?php the_title(); ?></h1>
            </header>
            <div class="nc-entry-content">
                <?php the_content(); ?>
            </div>
        </article>
        <?php comments_template(); ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
