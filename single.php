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
        <?php
        $wide = nc_is_outdoor();
        $post_id = get_the_ID();
        $kicker = nc_kicker($post_id);
        $subtitle = nc_subtitle($post_id);
        $content_html = apply_filters('the_content', get_the_content());
        $prepared_content = nc_prepare_single_content($content_html);
        $toc_items = $prepared_content['items'];
        $has_toc = count($toc_items) >= 2;
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class('nc-single-article'); ?> itemscope itemtype="https://schema.org/Article">
            <?php if (has_post_thumbnail() && !$wide) : ?>
                <header class="nc-single-hero">
                    <figure class="nc-single-hero-media">
                        <?php the_post_thumbnail('nc-wide', ['itemprop' => 'image']); ?>
                    </figure>
                    <div class="nc-single-hero-overlay">
                        <div class="nc-single-hero-breadcrumb"><?php nc_breadcrumbs(); ?></div>
                        <div class="nc-single-hero-copy">
                            <?php if ('' !== $kicker) : ?>
                                <p class="nc-kicker-line" itemprop="alternativeHeadline"><?php echo esc_html($kicker); ?></p>
                            <?php endif; ?>
                            <h1 class="nc-single-title" itemprop="headline"><?php the_title(); ?></h1>
                            <?php if ('' !== $subtitle) : ?>
                                <p class="nc-subtitle-line" itemprop="description"><?php echo esc_html($subtitle); ?></p>
                            <?php endif; ?>
                            <div class="nc-entry-meta">
                                <span><?php echo esc_html(get_the_date()); ?></span>
                                <?php if (get_theme_mod('nc_show_reading_time', true)) : ?>
                                    <span class="nc-meta-sep">•</span>
                                    <span><?php echo esc_html(number_format_i18n(nc_reading_time($post_id)) . ' ' . __('دقیقه مطالعه', 'natiluscamp')); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </header>
            <?php else : ?>
                <header class="nc-single-header">
                    <?php nc_breadcrumbs(); ?>
                    <?php if ('' !== $kicker) : ?>
                        <p class="nc-kicker-line" itemprop="alternativeHeadline"><?php echo esc_html($kicker); ?></p>
                    <?php endif; ?>
                    <h1 class="nc-single-title" itemprop="headline"><?php the_title(); ?></h1>
                    <?php if ('' !== $subtitle) : ?>
                        <p class="nc-subtitle-line" itemprop="description"><?php echo esc_html($subtitle); ?></p>
                    <?php endif; ?>
                    <div class="nc-entry-meta">
                        <span><?php echo esc_html(get_the_date()); ?></span>
                        <?php if (get_theme_mod('nc_show_reading_time', true)) : ?>
                            <span class="nc-meta-sep">•</span>
                            <span><?php echo esc_html(number_format_i18n(nc_reading_time($post_id)) . ' ' . __('دقیقه مطالعه', 'natiluscamp')); ?></span>
                        <?php endif; ?>
                    </div>
                </header>
            <?php endif; ?>

            <div class="nc-layout nc-layout-single nc-single-three <?php echo $has_toc ? '' : 'nc-no-toc'; ?>">
                <?php if ($has_toc) : ?>
                    <aside class="nc-single-toc-rail" aria-label="<?php esc_attr_e('فهرست مطالب', 'natiluscamp'); ?>">
                        <div class="nc-toc-box">
                            <strong><?php esc_html_e('فهرست مطالب', 'natiluscamp'); ?></strong>
                            <ol>
                                <?php foreach ($toc_items as $toc_item) : ?>
                                    <li class="nc-toc-level-<?php echo (int) $toc_item['level']; ?>"><a href="#<?php echo esc_attr($toc_item['id']); ?>"><?php echo esc_html($toc_item['text']); ?></a></li>
                                <?php endforeach; ?>
                            </ol>
                        </div>
                    </aside>
                <?php endif; ?>

                <div class="nc-content-area">
                    <div class="nc-entry-content" itemprop="articleBody">
                        <?php echo $prepared_content['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- filtered post content. ?>
                        <?php wp_link_pages(['before' => '<div class="nc-page-links">' . esc_html__('صفحه‌ها:', 'natiluscamp'), 'after' => '</div>']); ?>
                    </div>

                    <?php if (get_theme_mod('nc_show_share', true)) : ?>
                        <section class="nc-share-box" aria-label="<?php esc_attr_e('اشتراک‌گذاری نوشته', 'natiluscamp'); ?>">
                            <strong><?php esc_html_e('اشتراک‌گذاری:', 'natiluscamp'); ?></strong>
                            <div>
                                <?php foreach (nc_share_links($post_id) as $key => $share) : ?>
                                    <?php if ('copy' === $key) : ?>
                                        <button type="button" class="nc-share-link nc-copy-link" data-copy-link="<?php echo esc_attr($share['url']); ?>"><?php echo esc_html($share['label']); ?></button>
                                    <?php else : ?>
                                        <a class="nc-share-link nc-share-<?php echo esc_attr($key); ?>" href="<?php echo esc_url($share['url']); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html($share['label']); ?></a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endif; ?>

                    <?php $tags = get_the_tags(); ?>
                    <?php if ($tags) : ?>
                        <div class="nc-tags">
                            <?php foreach ($tags as $tag) : ?>
                                <a href="<?php echo esc_url(get_tag_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (is_active_sidebar('single-after-content')) : ?>
                        <div class="nc-after-content-widgets">
                            <?php dynamic_sidebar('single-after-content'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (get_theme_mod('nc_show_related_posts', true)) : ?>
                        <?php $related_posts = nc_related_posts($post_id, (int) get_theme_mod('nc_related_posts_count', 3)); ?>
                        <?php if (!empty($related_posts)) : ?>
                            <section class="nc-related-posts">
                                <div class="nc-section-head"><h2><?php esc_html_e('نوشته‌های مرتبط', 'natiluscamp'); ?></h2></div>
                                <div class="nc-card-grid nc-related-grid">
                                    <?php foreach ($related_posts as $related_post) : ?>
                                        <?php nc_post_card((int) $related_post->ID); ?>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if (get_theme_mod('nc_show_post_nav', true)) : ?>
                        <nav class="nc-post-nav" aria-label="<?php esc_attr_e('نوشته قبلی و بعدی', 'natiluscamp'); ?>">
                            <?php previous_post_link('<span class="nc-post-nav-prev">%link</span>', __('نوشته قبلی', 'natiluscamp')); ?>
                            <?php next_post_link('<span class="nc-post-nav-next">%link</span>', __('نوشته بعدی', 'natiluscamp')); ?>
                        </nav>
                    <?php endif; ?>

                    <?php if (comments_open() || get_comments_number()) : ?>
                        <div class="nc-comments">
                            <?php comments_template(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <aside class="nc-single-product-rail" aria-label="<?php esc_attr_e('جستجو و محصولات مرتبط', 'natiluscamp'); ?>">
                    <section class="nc-widget nc-single-search-widget">
                        <h2 class="nc-widget-title"><?php esc_html_e('جستجو در مطالب، راهنماها، مسیرها و تجهیزات', 'natiluscamp'); ?></h2>
                        <?php nc_render_scoped_search('single'); ?>
                    </section>
                    <?php if (shortcode_exists('kic_related_products')) : ?>
                        <?php $rail_products = trim((string) do_shortcode('[kic_related_products count="8" title=""]')); ?>
                        <?php if ('' !== $rail_products) : ?>
                            <section class="nc-widget nc-product-rail">
                                <h2 class="nc-widget-title"><?php esc_html_e('محصولات مرتبط', 'natiluscamp'); ?></h2>
                                <?php echo $rail_products; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- plugin-rendered product cards. ?>
                            </section>
                        <?php endif; ?>
                    <?php endif; ?>
                </aside>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
