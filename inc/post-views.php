<?php
/**
 * Lightweight post view tracking and ordering.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

function nc_post_view_fallback_keys(): array
{
    return [
        'jkd_post_views',
        'post_views_count',
        'views',
        'view_count',
        'post_view_count',
        '_post_views',
        '_views',
        'wpb_post_views_count',
        'pvc_post_views_count',
        'pvc_views',
    ];
}

function nc_get_legacy_post_views(int $post_id): int
{
    $views = 0;
    foreach (nc_post_view_fallback_keys() as $key) {
        $value = get_post_meta($post_id, $key, true);
        if (is_numeric($value)) {
            $views = max($views, (int) $value);
        }
    }
    return $views;
}

function nc_get_post_views(int $post_id): int
{
    $native = get_post_meta($post_id, '_nc_post_views', true);
    $native_views = '' !== (string) $native ? max(0, (int) $native) : 0;
    return max($native_views, nc_get_legacy_post_views($post_id));
}

function nc_increment_post_views(int $post_id): void
{
    $views = nc_get_post_views($post_id) + 1;
    update_post_meta($post_id, '_nc_post_views', $views);
}

add_action('template_redirect', static function (): void {
    if (!is_singular('post') || is_preview()) {
        return;
    }
    $post_id = (int) get_queried_object_id();
    if (!$post_id || (is_user_logged_in() && current_user_can('edit_post', $post_id))) {
        return;
    }
    $agent = strtolower((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if (preg_match('/bot|crawl|spider|slurp|curl|wget|python-requests|headless/i', $agent)) {
        return;
    }
    $cookie = 'nc_post_view_' . $post_id;
    if (!empty($_COOKIE[$cookie])) {
        return;
    }
    nc_increment_post_views($post_id);
    setcookie($cookie, '1', time() + (12 * HOUR_IN_SECONDS), COOKIEPATH ?: '/');
});

function nc_get_most_viewed_posts(array $args, int $count): array
{
    $count = max(1, $count);
    $pool_size = min(150, max(30, $count * 4));
    $query_args = array_merge([
        'posts_per_page' => $pool_size,
        'orderby' => 'date',
        'order' => 'DESC',
        'no_found_rows' => true,
    ], $args);
    $query_args['posts_per_page'] = $pool_size;
    $posts = nc_mag_query($query_args)->posts;
    usort($posts, static function (WP_Post $a, WP_Post $b): int {
        $views_a = nc_get_post_views((int) $a->ID);
        $views_b = nc_get_post_views((int) $b->ID);
        if ($views_a === $views_b) {
            return strcmp((string) $b->post_date, (string) $a->post_date);
        }
        return $views_b <=> $views_a;
    });
    return array_slice($posts, 0, $count);
}
