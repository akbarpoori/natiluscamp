<?php
/**
 * Magazine layout helpers.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

function nc_mag_query(array $args = []): WP_Query
{
    $defaults = [
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'ignore_sticky_posts' => true,
        'no_found_rows'       => true,
    ];
    return new WP_Query(wp_parse_args($args, $defaults));
}

function nc_get_home_hero_posts(int $count = 5): array
{
    $q = nc_mag_query(['posts_per_page' => max(1, $count), 'orderby' => 'date', 'order' => 'DESC']);
    return array_slice($q->posts, 0, max(1, $count));
}

function nc_has_video_content($post): bool
{
    $post_id = is_object($post) ? (int) $post->ID : (int) $post;
    $content = is_object($post) ? (string) $post->post_content : (string) get_post_field('post_content', $post);
    $content .= "
" . (string) get_post_meta($post_id, '_elementor_data', true);
    return has_post_format('video', $post) || str_contains($content, '<video') || str_contains($content, 'youtube.com') || str_contains($content, 'youtu.be') || str_contains($content, 'vimeo.com') || str_contains($content, 'wp-block-embed') || str_contains($content, 'aparat.com') || str_contains($content, '.mp4') || str_contains($content, 'video/mp4') || str_contains($content, 'wp-video');
}

function nc_get_video_posts(int $count = 6): array
{
    $ids = [];
    $video_cat = (int) get_theme_mod('nc_video_category', 0);
    if ($video_cat) {
        $q = nc_mag_query(['posts_per_page' => $count, 'cat' => $video_cat]);
        foreach ($q->posts as $post) {
            $ids[] = $post;
        }
    }
    if (count($ids) < $count) {
        $q = nc_mag_query(['posts_per_page' => 30, 'tax_query' => [[ 'taxonomy' => 'post_format', 'field' => 'slug', 'terms' => ['post-format-video'] ]], 'suppress_filters' => true]);
        foreach ($q->posts as $post) {
            if (!in_array($post->ID, wp_list_pluck($ids, 'ID'), true)) {
                $ids[] = $post;
            }
        }
    }
    if (count($ids) < $count) {
        $q = nc_mag_query(['posts_per_page' => 40]);
        foreach ($q->posts as $post) {
            if (!in_array($post->ID, wp_list_pluck($ids, 'ID'), true) && nc_has_video_content($post)) {
                $ids[] = $post;
            }
            if (count($ids) >= $count) break;
        }
    }
    return array_slice($ids, 0, $count);
}

function nc_overlay_card(WP_Post $post, string $size = 'large'): void
{
    $id = (int) $post->ID;
    $cats = get_the_category($id);
    echo '<article class="nc-overlay-card nc-overlay-' . esc_attr($size) . '">';
    echo '<a href="' . esc_url(get_permalink($id)) . '" aria-label="' . esc_attr(get_the_title($id)) . '">';
    if (has_post_thumbnail($id)) {
        $image_attrs = 'large' === $size
            ? ['loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async']
            : ['loading' => 'lazy', 'decoding' => 'async'];
        echo get_the_post_thumbnail($id, 'large' === $size ? 'nc-wide' : 'nc-card', $image_attrs);
    } else {
        echo '<span class="nc-thumb-fallback"></span>';
    }
    echo '<span class="nc-overlay-shade"></span><span class="nc-overlay-body">';
    if (!empty($cats)) {
        $cat_color = function_exists('nc_category_color') ? nc_category_color((int) $cats[0]->term_id) : '';
        echo '<span class="nc-pill"' . ($cat_color ? ' style="background:' . esc_attr($cat_color) . '"' : '') . '>' . esc_html($cats[0]->name) . '</span>';
    }
    echo '<span class="nc-overlay-title">' . esc_html(get_the_title($id)) . '</span>';
    echo '</span></a></article>';
}

function nc_mini_list_item(WP_Post $post): void
{
    $id=(int)$post->ID;
    echo '<article class="nc-mini-post"><a class="nc-mini-thumb" href="' . esc_url(get_permalink($id)) . '">';
    echo has_post_thumbnail($id) ? get_the_post_thumbnail($id,'thumbnail',['loading'=>'lazy']) : '<span class="nc-thumb-fallback"></span>';
    echo '</a><div><h3><a href="' . esc_url(get_permalink($id)) . '">' . esc_html(get_the_title($id)) . '</a></h3><span>' . esc_html(get_the_date('', $id)) . '</span></div></article>';
}

function nc_home_article_card(WP_Post $post): void
{
    nc_post_card((int) $post->ID);
}

function nc_reelshive_gallery_id(): int
{
    $configured = (int) get_theme_mod('nc_reelshive_gallery_id', 0);
    if ($configured) {
        return $configured;
    }
    if (!post_type_exists('reelshive')) {
        return 0;
    }
    $q = nc_mag_query([
        'post_type' => 'reelshive',
        'posts_per_page' => 1,
        'meta_query' => [[ 'key' => '_reelshive_gallery_order', 'compare' => 'EXISTS' ]],
    ]);
    return !empty($q->posts) ? (int) $q->posts[0]->ID : 0;
}

function nc_render_home_videos(array $video_posts): void
{
    $gallery_id = nc_reelshive_gallery_id();
    $has_gallery = $gallery_id && shortcode_exists('reelshive_gallery');
    $archive_url = nc_videos_archive_url() ?: ($gallery_id ? get_permalink($gallery_id) : '');

    if (!empty($video_posts) && $has_gallery) :
        $lead_video = array_shift($video_posts);
        ?>
        <section class="nc-video-section nc-video-mixed-section">
            <div class="nc-container">
                <div class="nc-section-head nc-section-head-invert">
                    <h2><?php esc_html_e('ویدئوهای مجله', 'natiluscamp'); ?></h2>
                    <?php if ($archive_url) : ?><a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('همه ویدئوها', 'natiluscamp'); ?></a><?php endif; ?>
                </div>
                <div class="nc-video-mixed-grid">
                    <div class="nc-video-horizontal <?php echo empty($video_posts) ? 'nc-video-horizontal-single' : ''; ?>">
                        <div class="nc-video-lead"><?php nc_overlay_card($lead_video, 'large'); ?></div>
                        <?php if (!empty($video_posts)) : ?>
                            <div class="nc-video-horizontal-list">
                                <?php foreach (array_slice($video_posts, 0, 3) as $post) : nc_mini_list_item($post); endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <aside class="nc-video-vertical" aria-label="<?php esc_attr_e('ریلز', 'natiluscamp'); ?>">
                        <div class="nc-home-reels-head">
                            <span class="nc-section-badge"><?php esc_html_e('ریلز', 'natiluscamp'); ?></span>
                            <?php if (nc_reels_archive_url()) : ?><a href="<?php echo esc_url(nc_reels_archive_url()); ?>"><?php esc_html_e('آرشیو ریلز', 'natiluscamp'); ?></a><?php endif; ?>
                        </div>
                        <?php $home_reels = nc_get_home_reels(nc_get_reels_from_gallery($gallery_id), (int) get_theme_mod('nc_home_reel_count', 3)); ?>
                        <?php if (!empty($home_reels)) : ?>
                            <div class="nc-home-reels-list"><?php nc_render_home_reel_cards($home_reels); ?></div>
                        <?php else : ?>
                            <div class="nc-reelshive-gallery"><?php echo do_shortcode('[reelshive_gallery id="' . (int) $gallery_id . '"]'); ?></div>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        </section>
        <?php
        return;
    endif;

    if (!empty($video_posts)) :
        $lead_video = array_shift($video_posts);
        ?>
        <section class="nc-video-section">
            <div class="nc-container nc-video-grid">
                <div class="nc-video-lead">
                    <?php nc_overlay_card($lead_video, 'large'); ?>
                </div>
                <div class="nc-video-list">
                    <div class="nc-section-head nc-section-head-invert"><h2><?php esc_html_e('ویدئوهای مجله', 'natiluscamp'); ?></h2><?php if ($archive_url) : ?><a href="<?php echo esc_url($archive_url); ?>"><?php esc_html_e('همه ویدئوها', 'natiluscamp'); ?></a><?php endif; ?></div>
                    <?php foreach (array_slice($video_posts, 0, 4) as $post) : nc_mini_list_item($post); endforeach; ?>
                    <?php if (is_active_sidebar('video-sidebar')) dynamic_sidebar('video-sidebar'); ?>
                </div>
            </div>
        </section>
        <?php
        return;
    endif;

    if ($has_gallery) :
        $home_reels = nc_get_home_reels(nc_get_reels_from_gallery($gallery_id), (int) get_theme_mod('nc_home_reel_count', 3));
        ?>
        <section class="nc-video-section nc-reelshive-section">
            <div class="nc-container nc-reelshive-wrap">
                <div class="nc-reelshive-copy">
                    <span class="nc-section-badge"><?php esc_html_e('ریلز', 'natiluscamp'); ?></span>
                    <h2><?php esc_html_e('ریلز ناتیلوس', 'natiluscamp'); ?></h2>
                    <p><?php esc_html_e('چند ریل منتخب را همین‌جا ببین و برای تجربه کامل، وارد آرشیو اختصاصی ریلز شو.', 'natiluscamp'); ?></p>
                    <?php if (nc_reels_archive_url()) : ?><a class="nc-btn nc-btn-ghost" href="<?php echo esc_url(nc_reels_archive_url()); ?>"><?php esc_html_e('آرشیو ریلز', 'natiluscamp'); ?></a><?php endif; ?>
                </div>
                <?php if (!empty($home_reels)) : ?>
                    <div class="nc-home-reels-list nc-home-reels-list-wide"><?php nc_render_home_reel_cards($home_reels); ?></div>
                <?php else : ?>
                    <div class="nc-reelshive-gallery"><?php echo do_shortcode('[reelshive_gallery id="' . (int) $gallery_id . '"]'); ?></div>
                <?php endif; ?>
            </div>
        </section>
        <?php
    endif;
}
