<?php
/**
 * Optional category accent colors.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

function nc_category_color(int $term_id): string
{
    $color = get_term_meta($term_id, '_nc_color', true);
    return is_string($color) ? (string) sanitize_hex_color($color) : '';
}

function nc_category_color_field(string $color = ''): void
{
    echo '<input name="nc_category_color" id="nc-category-color" type="color" value="' . esc_attr($color ?: '#e8522d') . '">';
    echo '<p class="description">' . esc_html__('این رنگ در کارت‌های مجله و ابزارک دسته‌بندی استفاده می‌شود.', 'natiluscamp') . '</p>';
}

add_action('category_add_form_fields', static function (): void {
    echo '<div class="form-field"><label for="nc-category-color">' . esc_html__('رنگ دسته در مجله', 'natiluscamp') . '</label>';
    nc_category_color_field();
    echo '</div>';
});

add_action('category_edit_form_fields', static function (WP_Term $term): void {
    echo '<tr class="form-field"><th scope="row"><label for="nc-category-color">' . esc_html__('رنگ دسته در مجله', 'natiluscamp') . '</label></th><td>';
    nc_category_color_field(nc_category_color((int) $term->term_id));
    echo '</td></tr>';
});

add_action('created_category', 'nc_save_category_color');
add_action('edited_category', 'nc_save_category_color');
function nc_save_category_color(int $term_id): void
{
    if (!current_user_can('manage_categories') || !isset($_POST['nc_category_color'])) {
        return;
    }
    $color = sanitize_hex_color(wp_unslash((string) $_POST['nc_category_color']));
    if ($color) {
        update_term_meta($term_id, '_nc_color', $color);
    } else {
        delete_term_meta($term_id, '_nc_color');
    }
}
