<?php
/**
 * Shared template helpers.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

if (!function_exists('nc_is_outdoor')) {
    function nc_is_outdoor(): bool
    {
        return is_singular(['route', 'spot']) || is_post_type_archive(['route', 'spot']);
    }
}

if (!function_exists('nc_show_sidebar')) {
    function nc_show_sidebar(): bool
    {
        return !nc_is_outdoor() && is_active_sidebar('blog-sidebar') && !is_page();
    }
}

if (!function_exists('nc_breadcrumbs')) {
    function nc_breadcrumbs(): void
    {
        if (is_front_page() || !get_theme_mod('nc_show_breadcrumbs', true)) {
            return;
        }
        if (function_exists('rank_math_the_breadcrumbs')) {
            ob_start();
            rank_math_the_breadcrumbs();
            $nc_rank_math_crumbs = trim((string) ob_get_clean());
            if ('' !== $nc_rank_math_crumbs) {
                echo '<div class="nc-breadcrumb nc-seo-breadcrumb" aria-label="' . esc_attr__('مسیر صفحه', 'natiluscamp') . '">' . $nc_rank_math_crumbs . '</div>';
                return;
            }
        }
        if (function_exists('yoast_breadcrumb')) {
            ob_start();
            yoast_breadcrumb('<div class="nc-breadcrumb nc-seo-breadcrumb" aria-label="' . esc_attr__('مسیر صفحه', 'natiluscamp') . '">', '</div>');
            $nc_yoast_crumbs = trim((string) ob_get_clean());
            if ('' !== $nc_yoast_crumbs) {
                echo $nc_yoast_crumbs;
                return;
            }
        }
        echo '<nav class="nc-breadcrumb" aria-label="' . esc_attr__('مسیر صفحه', 'natiluscamp') . '">';
        echo '<a href="' . esc_url(home_url('/')) . '">' . esc_html__('صفحه اصلی', 'natiluscamp') . '</a>';
        echo '<span class="nc-crumb-sep">/</span>';
        if (is_singular('post')) {
            $cats = get_the_category();
            if (!empty($cats)) {
                echo '<a href="' . esc_url(get_category_link($cats[0])) . '">' . esc_html($cats[0]->name) . '</a>';
                echo '<span class="nc-crumb-sep">/</span>';
            }
            echo '<span>' . esc_html(get_the_title()) . '</span>';
        } elseif (is_archive()) {
            if (is_category() || is_tag() || is_tax()) {
                $nc_archive_label = single_term_title('', false);
            } elseif (is_post_type_archive()) {
                $nc_archive_label = post_type_archive_title('', false);
            } elseif (is_author()) {
                $nc_archive_label = get_the_author_meta('display_name', (int) get_query_var('author'));
            } else {
                $nc_archive_label = wp_strip_all_tags(get_the_archive_title());
            }
            echo '<span>' . esc_html($nc_archive_label) . '</span>';
        } elseif (is_search()) {
            echo '<span>' . esc_html__('جستجو', 'natiluscamp') . '</span>';
        } else {
            echo '<span>' . esc_html(wp_get_document_title()) . '</span>';
        }
        echo '</nav>';
    }
}



if (!function_exists('nc_magazine_url')) {
    function nc_magazine_url(): string
    {
        $posts_page = (int) get_option('page_for_posts');
        return $posts_page ? (string) get_permalink($posts_page) : home_url('/');
    }
}

if (!function_exists('nc_routes_archive_url')) {
    function nc_routes_archive_url(): string
    {
        $archive = post_type_exists('route') ? get_post_type_archive_link('route') : false;
        return $archive ? (string) $archive : home_url('/route/');
    }
}

if (!function_exists('nc_spots_archive_url')) {
    function nc_spots_archive_url(): string
    {
        $archive = post_type_exists('spot') ? get_post_type_archive_link('spot') : false;
        return $archive ? (string) $archive : home_url('/spot/');
    }
}

if (!function_exists('nc_template_page_url')) {
    function nc_template_page_url(string $template): string
    {
        static $urls = [];
        if (array_key_exists($template, $urls)) {
            return $urls[$template];
        }
        $pages = get_posts([
            'post_type' => 'page',
            'post_status' => 'publish',
            'posts_per_page' => 1,
            'fields' => 'ids',
            'no_found_rows' => true,
            'meta_key' => '_wp_page_template',
            'meta_value' => $template,
        ]);
        $urls[$template] = !empty($pages) ? (string) get_permalink((int) $pages[0]) : '';
        return $urls[$template];
    }
}

if (!function_exists('nc_routes_hub_url')) {
    function nc_routes_hub_url(): string
    {
        $custom = trim((string) get_theme_mod('nc_outdoor_finder_url', ''));
        if ('' !== $custom) {
            return esc_url_raw($custom);
        }
        return nc_template_page_url('template-routes.php') ?: nc_routes_archive_url();
    }
}

if (!function_exists('nc_videos_archive_url')) {
    function nc_videos_archive_url(): string
    {
        $custom = trim((string) get_theme_mod('nc_videos_url', ''));
        if ('' !== $custom) {
            return esc_url_raw($custom);
        }
        return nc_template_page_url('page-videos.php');
    }
}

if (!function_exists('nc_guide_category_url')) {
    function nc_guide_category_url(): string
    {
        foreach (['education-and-guide', 'guide', 'learning-guide'] as $slug) {
            $term = get_category_by_slug($slug);
            if ($term) {
                return get_category_link($term);
            }
        }
        $term = get_term_by('name', 'آموزش و راهنما', 'category');
        return $term ? get_category_link($term) : nc_magazine_url();
    }
}

if (!function_exists('nc_fallback_menu')) {
    function nc_fallback_menu(): void
    {
        echo '<ul class="nc-menu">';
        echo '<li><a href="' . esc_url(nc_magazine_url()) . '">' . esc_html__('مجله', 'natiluscamp') . '</a></li>';
        echo '<li><a href="' . esc_url(nc_guide_category_url()) . '">' . esc_html__('آموزش و راهنما', 'natiluscamp') . '</a></li>';
        echo '<li><a href="' . esc_url(nc_routes_archive_url()) . '">' . esc_html__('مسیرها و نقاط ایران', 'natiluscamp') . '</a></li>';
        echo '</ul>';
    }
}



if (!function_exists('nc_fallback_sidebar_widgets')) {
    function nc_fallback_sidebar_widgets(): void
    {
        if (is_front_page() || is_home()) {
            nc_render_home_products_widget(4);
            nc_render_outdoor_widget('popular', 3);
            nc_render_outdoor_widget('newest', 3);
            return;
        }
        echo '<section class="nc-widget"><h2 class="nc-widget-title">' . esc_html__('نوشته‌های تازه', 'natiluscamp') . '</h2><ul class="nc-recent-list">';
        foreach (get_posts(['numberposts' => 5]) as $recent_post) {
            echo '<li><a href="' . esc_url(get_permalink($recent_post)) . '">' . esc_html(get_the_title($recent_post)) . '</a></li>';
        }
        echo '</ul></section>';
        echo '<section class="nc-widget"><h2 class="nc-widget-title">' . esc_html__('دسته‌بندی‌ها', 'natiluscamp') . '</h2><ul class="nc-cat-list">';
        wp_list_categories(['title_li' => '', 'number' => 8]);
        echo '</ul></section>';
    }
}

if (!function_exists('nc_reading_meta')) {
    function nc_reading_meta(int $post_id): void
    {
        $date = get_the_date('', $post_id);
        echo '<div class="nc-entry-meta">';
        echo '<span>' . esc_html($date) . '</span>';
        echo '</div>';
    }
}

if (!function_exists('nc_post_card')) {
    function nc_post_card(int $post_id): void
    {
        echo '<article id="post-' . esc_attr((string) $post_id) . '" class="' . esc_attr(implode(' ', get_post_class('nc-card', $post_id))) . '">';
        echo '<a class="nc-card-media" href="' . esc_url(get_permalink($post_id)) . '">';
        if (has_post_thumbnail($post_id)) {
            echo get_the_post_thumbnail($post_id, 'nc-card', ['loading' => 'lazy']);
        } else {
            echo '<span class="nc-thumb-fallback" aria-hidden="true"></span>';
        }
        echo '</a>';
        echo '<div class="nc-card-body">';
        $kicker = nc_kicker($post_id);
        $cats = get_the_category($post_id);
        if ('' !== $kicker) {
            echo '<span class="nc-card-cat nc-card-kicker">' . esc_html($kicker) . '</span>';
        } elseif (!empty($cats)) {
            $cat_color = function_exists('nc_category_color') ? nc_category_color((int) $cats[0]->term_id) : '';
            $cat_style = $cat_color ? ' style="--nc-cat-color:' . esc_attr($cat_color) . '"' : '';
            echo '<a class="nc-card-cat"' . $cat_style . ' href="' . esc_url(get_category_link($cats[0])) . '">' . esc_html($cats[0]->name) . '</a>';
        }
        echo '<h2 class="nc-card-title"><a href="' . esc_url(get_permalink($post_id)) . '">' . esc_html(get_the_title($post_id)) . '</a></h2>';
        if (get_theme_mod('nc_show_card_meta', true)) {
            echo '<div class="nc-card-meta"><span>' . esc_html(get_the_date('', $post_id)) . '</span></div>';
        }
        if (get_theme_mod('nc_show_excerpt', true)) {
            echo '<div class="nc-card-excerpt">' . wp_kses_post(get_the_excerpt($post_id)) . '</div>';
        }
        echo '<a class="nc-readmore" href="' . esc_url(get_permalink($post_id)) . '">' . esc_html__('ادامه مطلب', 'natiluscamp') . '</a>';
        echo '</div></article>';
    }
}

if (!function_exists('nc_reading_time')) {
    function nc_reading_time(int $post_id): int
    {
        $words = str_word_count(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));
        $chars = mb_strlen(wp_strip_all_tags((string) get_post_field('post_content', $post_id)));
        $minutes = max(1, (int) ceil(max($words / 210, $chars / 1250)));
        return $minutes;
    }
}

if (!function_exists('nc_social_links')) {
    function nc_social_links(): array
    {
        $links = [];
        foreach ([
            'instagram' => ['nc_social_instagram', 'اینستاگرام'],
            'telegram'  => ['nc_social_telegram', 'تلگرام'],
            'x'         => ['nc_social_x', 'ایکس'],
            'youtube'   => ['nc_social_youtube', 'یوتیوب'],
            'aparat'    => ['nc_social_aparat', 'آپارات'],
        ] as $key => [$mod, $label]) {
            $url = trim((string) get_theme_mod($mod, ''));
            if ('' !== $url) {
                $links[$key] = ['url' => $url, 'label' => $label];
            }
        }
        return apply_filters('nc_social_links', $links);
    }
}

if (!function_exists('nc_share_links')) {
    function nc_share_links(int $post_id): array
    {
        $url = get_permalink($post_id);
        $title = get_the_title($post_id);
        return [
            'telegram' => ['label' => 'تلگرام', 'url' => 'https://t.me/share/url?url=' . rawurlencode($url) . '&text=' . rawurlencode($title)],
            'x' => ['label' => 'ایکس', 'url' => 'https://twitter.com/intent/tweet?url=' . rawurlencode($url) . '&text=' . rawurlencode($title)],
            'linkedin' => ['label' => 'لینکدین', 'url' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($url)],
            'copy' => ['label' => 'کپی لینک', 'url' => $url],
        ];
    }
}

if (!function_exists('nc_related_posts')) {
    function nc_related_posts(int $post_id, int $count = 3): array
    {
        $cats = wp_get_post_categories($post_id);
        if (empty($cats)) {
            return [];
        }
        $q = new WP_Query([
            'post_type' => 'post',
            'post_status' => 'publish',
            'posts_per_page' => max(1, $count),
            'post__not_in' => [$post_id],
            'category__in' => $cats,
            'ignore_sticky_posts' => true,
            'no_found_rows' => true,
        ]);
        return $q->posts;
    }
}

if (!function_exists('nc_has_seo_plugin')) {
    function nc_has_seo_plugin(): bool
    {
        return defined('RANK_MATH_VERSION') || defined('WPSEO_VERSION') || class_exists('RankMath') || class_exists('WPSEO_Frontend') || defined('AIOSEO_VERSION');
    }
}

if (!function_exists('nc_fallback_meta')) {
    function nc_fallback_meta(): void
    {
        if (nc_has_seo_plugin()) {
            return;
        }
        $title = wp_get_document_title();
        $description = is_singular() ? wp_strip_all_tags(get_the_excerpt()) : get_bloginfo('description');
        $url = is_singular() ? get_permalink() : home_url(add_query_arg([], ''));
        $image = '';
        if (is_singular() && has_post_thumbnail()) {
            $image = (string) get_the_post_thumbnail_url(null, 'nc-wide');
        }
        if ('' === $image) {
            $image = trim((string) get_theme_mod('nc_default_og_image', ''));
        }
        echo '<meta name="description" content="' . esc_attr(wp_html_excerpt($description, 160, '')) . '">' . "\n";
        echo '<meta property="og:type" content="' . esc_attr(is_singular('post') ? 'article' : 'website') . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr(wp_html_excerpt($description, 200, '')) . '">' . "\n";
        echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        if ('' !== $image) {
            echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
            echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
        }
    }
}
add_action('wp_head', 'nc_fallback_meta', 5);

if (!function_exists('nc_kicker')) {
    function nc_kicker(int $post_id): string
    {
        return trim((string) get_post_meta($post_id, '_kic_kicker', true));
    }
}

if (!function_exists('nc_subtitle')) {
    function nc_subtitle(int $post_id): string
    {
        return trim((string) get_post_meta($post_id, '_kic_subtitle', true));
    }
}

/* قالب خودش روتیتر/زیرتیتر Natilus را در جای درست تیتر رندر می‌کند؛ fallback داخل متن غیرفعال می‌شود تا تکراری نشود. */
add_filter('kic_print_kicker', '__return_false');
add_filter('kic_print_subtitle', '__return_false');


if (!function_exists('nc_post_has_related_products')) {
    function nc_post_has_related_products(int $post_id): bool
    {
        $content = (string) get_post_field('post_content', $post_id);
        $elementor = (string) get_post_meta($post_id, '_elementor_data', true);
        $haystack = $content . "
" . wp_unslash($elementor);
        return str_contains($haystack, 'kic_related_products') || str_contains($haystack, 'kic-related-products');
    }
}

if (!function_exists('nc_fallback_schema')) {
    function nc_fallback_schema(): void
    {
        if (nc_has_seo_plugin() || !is_front_page()) {
            return;
        }
        $same_as = array_values(array_map(static fn(array $item): string => (string) $item['url'], nc_social_links()));
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => array_filter([
                [
                    '@type' => 'WebSite',
                    '@id' => home_url('/#website'),
                    'url' => home_url('/'),
                    'name' => get_bloginfo('name'),
                    'description' => get_bloginfo('description'),
                    'inLanguage' => get_bloginfo('language'),
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => home_url('/?s={search_term_string}'),
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'Organization',
                    '@id' => home_url('/#organization'),
                    'url' => home_url('/'),
                    'name' => get_bloginfo('name'),
                    'sameAs' => $same_as,
                ],
            ]),
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
add_action('wp_head', 'nc_fallback_schema', 6);

if (!function_exists('nc_fallback_content_schema')) {
    function nc_fallback_content_schema(): void
    {
        if (nc_has_seo_plugin()) {
            return;
        }
        $items = [[
            '@type' => 'ListItem',
            'position' => 1,
            'name' => __('خانه', 'natiluscamp'),
            'item' => home_url('/'),
        ]];
        $graph = [];
        if (is_singular('post')) {
            $post_id = get_the_ID();
            $cats = get_the_category($post_id);
            if (!empty($cats)) {
                $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $cats[0]->name, 'item' => get_category_link($cats[0])];
            }
            $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => get_the_title($post_id), 'item' => get_permalink($post_id)];
            $image = has_post_thumbnail($post_id) ? get_the_post_thumbnail_url($post_id, 'nc-wide') : trim((string) get_theme_mod('nc_default_og_image', ''));
            $graph[] = array_filter([
                '@type' => 'Article',
                '@id' => get_permalink($post_id) . '#article',
                'headline' => get_the_title($post_id),
                'description' => wp_html_excerpt(wp_strip_all_tags(get_the_excerpt($post_id)), 180, ''),
                'inLanguage' => get_bloginfo('language'),
                'datePublished' => get_the_date(DATE_W3C, $post_id),
                'dateModified' => get_the_modified_date(DATE_W3C, $post_id),
                'mainEntityOfPage' => get_permalink($post_id),
                'image' => $image ?: null,
                'author' => ['@type' => 'Person', 'name' => get_the_author_meta('display_name', (int) get_post_field('post_author', $post_id))],
                'publisher' => ['@id' => home_url('/#organization')],
            ]);
        } elseif (is_category() || is_tag() || is_archive()) {
            $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => wp_strip_all_tags(get_the_archive_title()), 'item' => home_url(add_query_arg([], ''))];
        }
        if (count($items) > 1) {
            $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $items];
        }
        if (!empty($graph)) {
            echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }
    }
}
add_action('wp_head', 'nc_fallback_content_schema', 7);
