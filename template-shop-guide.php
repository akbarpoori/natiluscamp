<?php
/**
 * Template Name: راهنمای خرید فروشگاهی
 * Template Post Type: page, post
 *
 * @package NatilusCamp
 */

get_header();
?>
<main class="nc-main nc-shop-guide" id="primary">
    <?php while (have_posts()) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?>>
            <header class="nc-single-header nc-shop-guide-header">
                <?php nc_breadcrumbs(); ?>
                <h1 class="nc-single-title"><?php the_title(); ?></h1>
                <?php nc_reading_meta(get_the_ID()); ?>
            </header>
            <div class="nc-entry-content nc-entry-fullwidth">
                <?php the_content(); ?>
            </div>
            <?php if (shortcode_exists('kic_related_products')) : ?>
                <section class="nc-shop-guide-products">
                    <?php echo do_shortcode('[kic_related_products count="6"]'); ?>
                </section>
            <?php endif; ?>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
