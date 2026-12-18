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
    $sticky = get_option('sticky_posts', []);
    $posts = [];
    if (!empty($sticky)) {
        $q = nc_mag_query(['post__in' => array_map('intval', $sticky), 'posts_per_page' => $count, 'orderby' => 'post__in']);
        $posts = $q->posts;
    }
    if (count($posts) < $count) {
        $exclude = wp_list_pluck($posts, 'ID');
        $q = nc_mag_query(['posts_per_page' => $count - count($posts), 'post__not_in' => $exclude]);
        $posts = array_merge($posts, $q->posts);
    }
    return array_slice($posts, 0, max(1, $count));
}

function nc_has_video_content($post): bool
{
    $content = is_object($post) ? (string) $post->post_content : (string) get_post_field('post_content', $post);
    return has_post_format('video', $post) || str_contains($content, '<video') || str_contains($content, 'youtube.com') || str_contains($content, 'youtu.be') || str_contains($content, 'vimeo.com') || str_contains($content, 'wp-block-embed') || str_contains($content, 'aparat.com');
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
        echo get_the_post_thumbnail($id, 'large' === $size ? 'nc-wide' : 'nc-card', ['loading' => 'lazy']);
    } else {
        echo '<span class="nc-thumb-fallback"></span>';
    }
    echo '<span class="nc-overlay-shade"></span><span class="nc-overlay-body">';
    if (!empty($cats)) echo '<span class="nc-pill">' . esc_html($cats[0]->name) . '</span>';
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
