<?php
/**
 * Extra frontend data helpers for products, outdoor widgets and article TOC.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

function nc_store_url(): string
{
    return esc_url_raw((string) get_theme_mod('nc_store_url', 'https://natilus.ir')) ?: 'https://natilus.ir';
}

function nc_product_feed_url(): string
{
    if (class_exists('KIC_Link_Suggester') && method_exists('KIC_Link_Suggester', 'feed_urls')) {
        $urls = KIC_Link_Suggester::feed_urls();
        foreach ($urls as $url) {
            if (preg_match('/\.json(?:$|\?)/i', (string) $url)) {
                return (string) $url;
            }
        }
    }
    return untrailingslashit(nc_store_url()) . '/feeds/products.json';
}

function nc_irr_amounts_probably_toman(array $items): bool
{
    $checked = 0;
    $signals = 0;
    foreach (array_slice($items, 0, 500) as $row) {
        if (!is_array($row) || !isset($row['price']) || !is_numeric($row['price'])) {
            continue;
        }
        $currency = strtoupper(trim((string) ($row['currency'] ?? 'IRR')));
        if ('IRR' !== $currency || (float) $row['price'] <= 0) {
            continue;
        }
        $checked++;
        $price = (float) $row['price'];
        if ($price < 100000 || 0 !== ((int) round($price) % 10)) {
            $signals++;
        }
    }
    return $checked > 0 && $signals > 0;
}

function nc_product_feed_items(): array
{
    $feed_url = nc_product_feed_url();
    $cache_key = 'nc_products_' . md5($feed_url);
    $cached = get_transient($cache_key);
    if (is_array($cached)) {
        return $cached;
    }

    $response = wp_safe_remote_get($feed_url, [
        'timeout' => 18,
        'redirection' => 5,
        'headers' => ['Accept' => 'application/json'],
    ]);
    if (is_wp_error($response)) {
        return [];
    }
    $code = (int) wp_remote_retrieve_response_code($response);
    if ($code < 200 || $code >= 300) {
        return [];
    }
    $data = json_decode((string) wp_remote_retrieve_body($response), true);
    if (!is_array($data)) {
        return [];
    }
    $rows = [];
    if (isset($data['products']) && is_array($data['products'])) {
        $rows = $data['products'];
    } elseif (isset($data['items']) && is_array($data['items'])) {
        $rows = $data['items'];
    } elseif (isset($data[0]) && is_array($data[0])) {
        $rows = $data;
    }

    $irr_is_toman = nc_irr_amounts_probably_toman($rows);
    $items = [];
    foreach (array_slice($rows, 0, 1600) as $row) {
        if (!is_array($row)) {
            continue;
        }
        $title = trim(wp_strip_all_tags((string) ($row['title'] ?? '')));
        $url = esc_url_raw((string) ($row['url'] ?? $row['link'] ?? $row['permalink'] ?? ''));
        if ('' === $title || '' === $url) {
            continue;
        }
        $price = null;
        if (isset($row['price']) && is_numeric($row['price']) && (float) $row['price'] > 0) {
            $price = (float) $row['price'];
            $currency_raw = strtoupper(trim((string) ($row['currency'] ?? 'IRR')));
            if ('IRR' === $currency_raw && !$irr_is_toman) {
                $price /= 10;
            }
        }
        $items[] = [
            'id' => (string) ($row['id'] ?? ''),
            'sku' => (string) ($row['sku'] ?? ''),
            'slug' => (string) ($row['slug'] ?? ''),
            'title' => $title,
            'url' => $url,
            'image' => esc_url_raw((string) ($row['image'] ?? $row['image_url'] ?? $row['thumbnail'] ?? '')),
            'price' => $price,
            'currency' => 'تومان',
            'category' => is_array($row['category'] ?? null) ? implode('، ', array_map('strval', $row['category'])) : (string) ($row['category'] ?? ''),
            'brand' => (string) ($row['brand'] ?? ''),
            'in_stock' => array_key_exists('inStock', $row) ? (bool) $row['inStock'] : (bool) ($row['in_stock'] ?? true),
        ];
    }
    set_transient($cache_key, $items, 6 * HOUR_IN_SECONDS);
    return $items;
}

function nc_best_selling_products(int $count = 4): array
{
    $items = nc_product_feed_items();
    if (empty($items)) {
        return [];
    }
    $wanted = array_values(array_filter(array_map('trim', preg_split('/[,،\n\r\t]+/', (string) get_theme_mod('nc_best_seller_ids', '')) ?: [])));
    if (!empty($wanted)) {
        $picked = [];
        foreach ($wanted as $needle) {
            foreach ($items as $item) {
                if (in_array($needle, [$item['id'], $item['sku'], $item['slug']], true) && !in_array($item, $picked, true)) {
                    $picked[] = $item;
                    break;
                }
            }
        }
        if (!empty($picked)) {
            return array_slice($picked, 0, $count);
        }
    }
    $in_stock = array_values(array_filter($items, static fn(array $item): bool => !empty($item['in_stock'])));
    return array_slice($in_stock ?: $items, 0, $count);
}

function nc_render_home_products_widget(int $count = 4): void
{
    $products = nc_best_selling_products($count);
    if (empty($products)) {
        return;
    }
    echo '<section class="nc-widget nc-store-products-widget">';
    echo '<div class="nc-widget-head"><h2 class="nc-widget-title">' . esc_html__('پرفروش‌ترین محصولات', 'natiluscamp') . '</h2></div>';
    echo '<div class="nc-store-product-list">';
    foreach ($products as $product) {
        echo '<a class="nc-store-product" href="' . esc_url($product['url']) . '" target="_blank" rel="noopener">';
        if ('' !== $product['image']) {
            echo '<img src="' . esc_url($product['image']) . '" alt="' . esc_attr($product['title']) . '" loading="lazy" decoding="async">';
        } else {
            echo '<span class="nc-product-thumb-empty" aria-hidden="true"></span>';
        }
        echo '<span class="nc-store-product-body"><strong>' . esc_html($product['title']) . '</strong>';
        if (!empty($product['category'])) {
            echo '<small>' . esc_html($product['category']) . '</small>';
        }
        if (null !== $product['price']) {
            echo '<span class="nc-store-product-price">' . esc_html(number_format_i18n((float) $product['price']) . ' ' . $product['currency']) . '</span>';
        }
        echo '</span></a>';
    }
    echo '</div><a class="nc-widget-more" href="' . esc_url(nc_store_url()) . '" target="_blank" rel="noopener">' . esc_html__('مشاهده فروشگاه', 'natiluscamp') . '</a></section>';
}

function nc_outdoor_posts(string $mode = 'newest', int $count = 3): array
{
    if (!post_type_exists('route') || !post_type_exists('spot')) {
        return [];
    }
    if ('popular' === $mode && class_exists('IOR\\Query_Filters') && method_exists('IOR\\Query_Filters', 'most_viewed_posts')) {
        return \IOR\Query_Filters::most_viewed_posts($count);
    }
    $q = new WP_Query([
        'post_type' => ['route', 'spot'],
        'post_status' => 'publish',
        'posts_per_page' => $count,
        'orderby' => 'date',
        'order' => 'DESC',
        'ignore_sticky_posts' => true,
        'no_found_rows' => true,
    ]);
    return $q->posts;
}

function nc_render_outdoor_widget(string $mode = 'newest', int $count = 3): void
{
    $posts = nc_outdoor_posts($mode, $count);
    if (empty($posts)) {
        return;
    }
    $is_popular = 'popular' === $mode;
    $title = $is_popular ? __('محبوب‌ترین نقاط و مسیرها', 'natiluscamp') : __('تازه‌ترین نقاط و مسیرها', 'natiluscamp');
    $sort = $is_popular ? 'popular-desc' : 'newest';
    echo '<section class="nc-widget nc-outdoor-widget"><h2 class="nc-widget-title">' . esc_html($title) . '</h2><div class="nc-outdoor-widget-list">';
    foreach ($posts as $post) {
        $type = 'spot' === get_post_type($post) ? __('نقطه', 'natiluscamp') : __('مسیر', 'natiluscamp');
        echo '<a class="nc-outdoor-widget-item" href="' . esc_url(get_permalink($post)) . '">';
        if (has_post_thumbnail($post)) {
            echo get_the_post_thumbnail($post, 'thumbnail', ['loading' => 'lazy']);
        } else {
            echo '<span class="nc-thumb-fallback nc-outdoor-thumb-empty" aria-hidden="true"></span>';
        }
        echo '<span><strong>' . esc_html(get_the_title($post)) . '</strong><small>' . esc_html($type) . '</small></span></a>';
    }
    echo '</div><a class="nc-widget-more" href="' . esc_url(add_query_arg('sort', $sort, nc_routes_archive_url())) . '">' . esc_html__('مشاهده همه مسیرها', 'natiluscamp') . '</a></section>';
}

function nc_prepare_single_content(string $content): array
{
    $items = [];
    $index = 0;
    $html = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/isu', static function (array $match) use (&$items, &$index): string {
        $text = trim(html_entity_decode(wp_strip_all_tags($match[3]), ENT_QUOTES, 'UTF-8'));
        if ('' === $text) {
            return $match[0];
        }
        $id = '';
        if (preg_match('/\sid=["\']([^"\']+)["\']/i', $match[2], $id_match)) {
            $id = trim($id_match[1]);
        }
        if ('' === $id) {
            $index++;
            $id = 'nc-toc-' . $index;
            $opening = '<h' . $match[1] . $match[2] . ' id="' . esc_attr($id) . '">';
        } else {
            $opening = '<h' . $match[1] . $match[2] . '>';
        }
        $items[] = [
            'id' => $id,
            'text' => $text,
            'level' => (int) $match[1],
        ];
        return $opening . $match[3] . '</h' . $match[1] . '>';
    }, $content);

    return ['html' => (string) $html, 'items' => $items];
}

function nc_render_scoped_search(string $context = 'single'): void
{
    echo '<form role="search" method="get" class="nc-search-form nc-scoped-search" action="' . esc_url(home_url('/')) . '">';
    echo '<label class="screen-reader-text" for="nc-search-' . esc_attr($context) . '">' . esc_html__('جستجو در مطالب، راهنماها، مسیرها و تجهیزات', 'natiluscamp') . '</label>';
    echo '<input id="nc-search-' . esc_attr($context) . '" class="nc-search-field" type="search" name="s" value="' . esc_attr(get_search_query()) . '" placeholder="' . esc_attr__('جستجو در مطالب، راهنماها، مسیرها و تجهیزات…', 'natiluscamp') . '">';
    echo '<button class="nc-search-submit" type="submit">' . esc_html__('جستجو', 'natiluscamp') . '</button>';
    echo '</form>';
}
