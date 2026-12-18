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
        if (is_front_page()) {
            return;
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
            echo '<span>' . esc_html(get_the_archive_title()) . '</span>';
        } elseif (is_search()) {
            echo '<span>' . esc_html__('جستجو', 'natiluscamp') . '</span>';
        } else {
            echo '<span>' . esc_html(wp_get_document_title()) . '</span>';
        }
        echo '</nav>';
    }
}


if (!function_exists('nc_store_url')) {
    function nc_store_url(string $path = ''): string
    {
        $base = preg_replace('#/mag/?$#', '/', home_url('/'));
        $base = apply_filters('nc_store_base_url', $base);
        return esc_url_raw(rtrim((string) $base, '/') . '/' . ltrim($path, '/'));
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
        return $term ? get_category_link($term) : home_url('/mag/');
    }
}

if (!function_exists('nc_fallback_menu')) {
    function nc_fallback_menu(): void
    {
        echo '<ul class="nc-menu">';
        echo '<li><a href="' . esc_url(home_url('/mag/')) . '">' . esc_html__('مجله', 'natiluscamp') . '</a></li>';
        echo '<li><a href="' . esc_url(nc_guide_category_url()) . '">' . esc_html__('آموزش و راهنما', 'natiluscamp') . '</a></li>';
        echo '<li><a href="' . esc_url(nc_store_url('shop/')) . '">' . esc_html__('فروشگاه', 'natiluscamp') . '</a></li>';
        echo '</ul>';
    }
}

if (!function_exists('nc_reading_meta')) {
    function nc_reading_meta(int $post_id): void
    {
        $date = get_the_date('', $post_id);
        echo '<div class="nc-entry-meta">';
        echo '<span>' . esc_html($date) . '</span>';
        echo '<span class="nc-meta-sep">•</span>';
        echo '<span>' . esc_html(get_the_author_meta('display_name', (int) get_post_field('post_author', $post_id))) . '</span>';
        echo '</div>';
    }
}

if (!function_exists('nc_post_card')) {
    function nc_post_card(int $post_id): void
    {
        echo '<article id="post-' . esc_attr((string) $post_id) . '" class="' . esc_attr(implode(' ', get_post_class('nc-card', $post_id))) . '">';
        if (has_post_thumbnail($post_id)) {
            echo '<a class="nc-card-media" href="' . esc_url(get_permalink($post_id)) . '">';
            echo get_the_post_thumbnail($post_id, 'nc-card', ['loading' => 'lazy']);
            echo '</a>';
        }
        echo '<div class="nc-card-body">';
        $cats = get_the_category($post_id);
        if (!empty($cats)) {
            echo '<a class="nc-card-cat" href="' . esc_url(get_category_link($cats[0])) . '">' . esc_html($cats[0]->name) . '</a>';
        }
        echo '<h2 class="nc-card-title"><a href="' . esc_url(get_permalink($post_id)) . '">' . esc_html(get_the_title($post_id)) . '</a></h2>';
        echo '<div class="nc-card-excerpt">' . wp_kses_post(get_the_excerpt($post_id)) . '</div>';
        echo '<a class="nc-readmore" href="' . esc_url(get_permalink($post_id)) . '">' . esc_html__('ادامه مطلب', 'natiluscamp') . '</a>';
        echo '</div></article>';
    }
}
