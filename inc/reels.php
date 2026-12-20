<?php
/**
 * Reels archive and homepage helpers.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

function nc_reels_archive_url(): string
{
    $custom = (string) get_theme_mod('nc_reels_url', '');
    if ('' !== $custom) {
        return $custom;
    }
    $template_url = function_exists('nc_template_page_url') ? nc_template_page_url('template-reels.php') : '';
    if ('' !== $template_url) {
        return $template_url;
    }
    $gallery_id = function_exists('nc_reelshive_gallery_id') ? nc_reelshive_gallery_id() : 0;
    if ($gallery_id) {
        return (string) get_permalink($gallery_id);
    }
    return function_exists('nc_videos_archive_url') ? nc_videos_archive_url() : '';
}

function nc_reels_humanize_filename(string $url): string
{
    $file = basename((string) wp_parse_url($url, PHP_URL_PATH));
    $name = preg_replace('/\.[a-z0-9]+$/i', '', $file);
    $name = trim((string) preg_replace('/[_\-.]+/', ' ', $name));
    return '' !== $name ? $name : __('ریل ناتیلوس', 'natiluscamp');
}

function nc_get_reels_from_gallery(int $gallery_id = 0): array
{
    static $cache = [];
    if (!$gallery_id && function_exists('nc_reelshive_gallery_id')) {
        $gallery_id = nc_reelshive_gallery_id();
    }
    if (!$gallery_id || !shortcode_exists('reelshive_gallery')) {
        return [];
    }
    if (isset($cache[$gallery_id])) {
        return $cache[$gallery_id];
    }

    $html = (string) do_shortcode('[reelshive_gallery id="' . (int) $gallery_id . '"]');
    $items = [];
    $chunks = preg_split('/(?=<div class="reelshive-frontend-player")/', $html) ?: [];
    foreach ($chunks as $chunk) {
        if (0 !== strpos($chunk, '<div class="reelshive-frontend-player"')) {
            continue;
        }
        preg_match('/data-reel-id="([^"]+)"/', $chunk, $reel_match);
        preg_match('/<source[^>]+(?:data-src|src)=["\']([^"\']+)["\']/i', $chunk, $source_match);
        if (empty($source_match[1])) {
            continue;
        }
        $video_url = esc_url_raw(html_entity_decode((string) $source_match[1], ENT_QUOTES, 'UTF-8'));
        if (!$video_url) {
            continue;
        }
        $lookup_url = strtok($video_url, '?') ?: $video_url;
        $attachment_id = function_exists('attachment_url_to_postid') ? (int) attachment_url_to_postid($lookup_url) : 0;
        $title = $attachment_id ? trim((string) get_the_title($attachment_id)) : '';
        if ('' === $title) {
            $title = nc_reels_humanize_filename($lookup_url);
        }
        $description = '';
        if ($attachment_id) {
            $description = trim((string) get_post_field('post_content', $attachment_id));
            if ('' === $description) {
                $description = trim((string) get_post_field('post_excerpt', $attachment_id));
            }
        }
        $items[$lookup_url] = [
            'id' => !empty($reel_match[1]) ? sanitize_html_class($reel_match[1]) : 'reel-' . count($items),
            'attachment_id' => $attachment_id,
            'url' => $video_url,
            'title' => $title,
            'description' => wp_strip_all_tags($description),
            'date' => $attachment_id ? get_the_date('', $attachment_id) : '',
        ];
    }

    if (empty($items) && preg_match_all('/(?:data-src|src)=["\']([^"\']+\.mp4(?:\?[^"\']*)?)["\']/i', $html, $matches)) {
        foreach ($matches[1] as $raw_url) {
            $video_url = esc_url_raw(html_entity_decode((string) $raw_url, ENT_QUOTES, 'UTF-8'));
            $lookup_url = strtok($video_url, '?') ?: $video_url;
            $attachment_id = function_exists('attachment_url_to_postid') ? (int) attachment_url_to_postid($lookup_url) : 0;
            $items[$lookup_url] = [
                'id' => 'reel-' . count($items),
                'attachment_id' => $attachment_id,
                'url' => $video_url,
                'title' => $attachment_id ? get_the_title($attachment_id) : nc_reels_humanize_filename($lookup_url),
                'description' => '',
                'date' => $attachment_id ? get_the_date('', $attachment_id) : '',
            ];
        }
    }

    $cache[$gallery_id] = array_values($items);
    foreach ($cache[$gallery_id] as $index => $item) {
        $cache[$gallery_id][$index]['archive_index'] = $index;
        if (0 === strpos((string) $item['title'], 'SnapVideo.app_')) {
            $cache[$gallery_id][$index]['title'] = sprintf(__('ریل ناتیلوس %s', 'natiluscamp'), number_format_i18n($index + 1));
        }
    }
    return $cache[$gallery_id];
}

function nc_get_home_reels(array $reels, int $count = 3): array
{
    $count = max(1, $count);
    $selected = [];
    $tokens = preg_split('/[\s,،]+/', (string) get_theme_mod('nc_home_reel_selection', ''), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    foreach ($tokens as $token) {
        foreach ($reels as $reel) {
            $basename = basename((string) wp_parse_url($reel['url'], PHP_URL_PATH));
            if ($token === (string) $reel['id'] || $token === (string) $reel['attachment_id'] || $token === $basename || str_contains((string) $reel['url'], $token)) {
                if (!in_array($reel['url'], wp_list_pluck($selected, 'url'), true)) {
                    $selected[] = $reel;
                }
                break;
            }
        }
        if (count($selected) >= $count) {
            break;
        }
    }
    foreach ($reels as $reel) {
        if (!in_array($reel['url'], wp_list_pluck($selected, 'url'), true)) {
            $selected[] = $reel;
        }
        if (count($selected) >= $count) {
            break;
        }
    }
    return array_slice($selected, 0, $count);
}

function nc_render_home_reel_cards(array $reels): void
{
    $archive_url = nc_reels_archive_url();
    foreach ($reels as $index => $reel) :
        $url = $archive_url ? $archive_url . '#reel-' . (int) ($reel['archive_index'] ?? $index) : $reel['url'];
        ?>
        <a class="nc-home-reel-card" href="<?php echo esc_url($url); ?>">
            <span class="nc-home-reel-media" aria-hidden="true">
                <video src="<?php echo esc_url($reel['url']); ?>" muted playsinline preload="metadata"></video>
                <span class="nc-home-reel-play"><svg viewBox="0 0 24 24" width="24" height="24"><path fill="currentColor" d="M8 5v14l11-7Z"/></svg></span>
            </span>
            <strong><?php echo esc_html($reel['title']); ?></strong>
        </a>
        <?php
    endforeach;
}
