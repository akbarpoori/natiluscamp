<?php
/**
 * Native Elementor widgets for Natilus Camp.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

if (!class_exists('\Elementor\Widget_Base')) {
    return;
}

abstract class NC_Elementor_Base extends \Elementor\Widget_Base
{
    public function get_categories(): array
    {
        return ['natiluscamp'];
    }

    protected function section_title_control(string $default): void
    {
        $this->start_controls_section('content', ['label' => __('محتوا', 'natiluscamp')]);
        $this->add_control('title', [
            'label' => __('عنوان بخش', 'natiluscamp'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => $default,
        ]);
    }

    protected function render_section_title(array $settings): void
    {
        if (!empty($settings['title'])) {
            echo '<div class="nc-section-head"><h2>' . esc_html($settings['title']) . '</h2></div>';
        }
    }
}

class NC_Elementor_Posts_Grid extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_posts_grid'; }
    public function get_title(): string { return __('گرید نوشته‌های ناتیلوس', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-posts-grid'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('آخرین مطالب مجله', 'natiluscamp'));
        $this->add_control('count', ['label' => __('تعداد', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 12]);
        $this->add_control('category', ['label' => __('دسته', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 0, 'options' => [0 => __('همه دسته‌ها', 'natiluscamp')] + wp_list_pluck(get_categories(['hide_empty' => false]), 'name', 'term_id')]);
        $this->add_control('columns', ['label' => __('ستون‌ها', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '3', 'options' => ['2' => '2', '3' => '3', '4' => '4']]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $args = ['posts_per_page' => max(1, min(12, (int) ($settings['count'] ?? 6)))];
        if (!empty($settings['category'])) $args['cat'] = (int) $settings['category'];
        $posts = nc_mag_query($args)->posts;
        if (empty($posts)) return;
        $this->render_section_title($settings);
        echo '<div class="nc-card-grid nc-card-grid-mag nc-el-cols-' . esc_attr((string) ($settings['columns'] ?? '3')) . '">';
        foreach ($posts as $post) nc_post_card((int) $post->ID);
        echo '</div>';
    }
}

class NC_Elementor_Iran_Map extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_iran_map'; }
    public function get_title(): string { return __('نقشه ایران‌اوت‌دور', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-google-maps'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('نقشه مسیرهای ایران', 'natiluscamp'));
        $this->add_control('counts', ['label' => __('نمایش تعداد مسیرها', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes']);
        $this->add_control('show_routes', ['label' => __('نمایش مسیرهای زیر نقشه', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => '']);
        $this->add_control('routes_count', ['label' => __('تعداد مسیرها', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 3, 'min' => 2, 'max' => 6]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        if (!shortcode_exists('iran_routes_map')) {
            echo '<p>' . esc_html__('افزونه ایران‌اوت‌دور فعال نیست.', 'natiluscamp') . '</p>';
            return;
        }
        $settings = $this->get_settings_for_display();
        $this->render_section_title($settings);
        echo '<div class="nc-el-iran-map">';
        echo do_shortcode('[iran_routes_map counts="' . ('yes' === ($settings['counts'] ?? '') ? 'yes' : 'no') . '"]');
        echo '</div>';
        if ('yes' === ($settings['show_routes'] ?? '') && shortcode_exists('iran_routes')) {
            echo '<div class="nc-el-iran-routes">' . do_shortcode('[iran_routes count="' . max(2, min(6, (int) ($settings['routes_count'] ?? 3))) . '" columns="3" more="yes"]') . '</div>';
        }
    }
}

class NC_Elementor_Natilus_Products extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_natilus_products'; }
    public function get_title(): string { return __('محصولات مرتبط ناتیلوس', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-products'; }

    protected function register_controls(): void
    {
        $this->section_title_control('');
        $this->add_control('count', ['label' => __('تعداد محصولات', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 2, 'max' => 6]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        if (!shortcode_exists('kic_related_products')) {
            echo '<p>' . esc_html__('افزونه Natilus فعال نیست.', 'natiluscamp') . '</p>';
            return;
        }
        $settings = $this->get_settings_for_display();
        $this->render_section_title($settings);
        echo do_shortcode('[kic_related_products count="' . max(2, min(6, (int) ($settings['count'] ?? 6))) . '"]');
    }
}

class NC_Elementor_Video_Posts extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_video_posts'; }
    public function get_title(): string { return __('ویدئوهای مجله', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-video-playlist'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('ویدئوهای مجله', 'natiluscamp'));
        $this->add_control('count', ['label' => __('تعداد', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 4, 'min' => 2, 'max' => 8]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $posts = nc_get_video_posts(max(2, min(8, (int) ($settings['count'] ?? 4))));
        $this->render_section_title($settings);
        if (!empty($posts)) {
            echo '<div class="nc-el-video-list">';
            foreach ($posts as $post) nc_mini_list_item($post);
            echo '</div>';
            return;
        }
        $gallery_id = function_exists('nc_reelshive_gallery_id') ? nc_reelshive_gallery_id() : 0;
        if ($gallery_id && shortcode_exists('reelshive_gallery')) {
            echo '<div class="nc-reelshive-gallery">' . do_shortcode('[reelshive_gallery id="' . (int) $gallery_id . '"]') . '</div>';
        }
    }
}

class NC_Elementor_Editor_Picks extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_editor_picks'; }
    public function get_title(): string { return __('منتخب سردبیر ناتیلوس', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-posts-carousel'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('منتخب سردبیر', 'natiluscamp'));
        $this->add_control('count', ['label' => __('تعداد', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 2, 'max' => 8]);
        $this->add_control('category', ['label' => __('دسته', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 0, 'options' => [0 => __('همه دسته‌ها', 'natiluscamp')] + wp_list_pluck(get_categories(['hide_empty' => false]), 'name', 'term_id')]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $args = ['posts_per_page' => max(2, min(8, (int) ($settings['count'] ?? 6)))];
        if (!empty($settings['category'])) $args['cat'] = (int) $settings['category'];
        $posts = nc_mag_query($args)->posts;
        if (empty($posts)) return;
        $this->render_section_title($settings);
        echo '<div class="nc-picks-scroller nc-el-picks">';
        foreach ($posts as $post) nc_post_card((int) $post->ID);
        echo '</div>';
    }
}

class NC_Elementor_Category_Cards extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_category_cards'; }
    public function get_title(): string { return __('کارت‌های دسته‌بندی مجله', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-product-categories'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('موضوعات مجله', 'natiluscamp'));
        $this->add_control('count', ['label' => __('تعداد دسته‌ها', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 2, 'max' => 12]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $cats = get_categories(['hide_empty' => true, 'number' => max(2, min(12, (int) ($settings['count'] ?? 6))), 'orderby' => 'count', 'order' => 'DESC']);
        if (empty($cats)) return;
        $this->render_section_title($settings);
        echo '<div class="nc-category-cards">';
        foreach ($cats as $cat) {
            $color = function_exists('nc_category_color') ? nc_category_color((int) $cat->term_id) : '';
            $style = $color ? ' style="--nc-cat-color:' . esc_attr($color) . '"' : '';
            echo '<a class="nc-category-card"' . $style . ' href="' . esc_url(get_category_link($cat)) . '"><span>' . esc_html($cat->name) . '</span><strong>' . esc_html(number_format_i18n($cat->count)) . ' ' . esc_html__('مطلب', 'natiluscamp') . '</strong><small>' . esc_html(wp_html_excerpt((string) $cat->description, 90, '')) . '</small></a>';
        }
        echo '</div>';
    }
}

class NC_Elementor_Store_CTA extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_store_cta'; }
    public function get_title(): string { return __('دعوت به فروشگاه ناتیلوس', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-call-to-action'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('تجهیزات درست برای مسیر درست', 'natiluscamp'));
        $this->add_control('text', ['label' => __('متن', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __('بعد از خواندن راهنما، مدل‌های مناسب را در فروشگاه ناتیلوس مقایسه و انتخاب کن.', 'natiluscamp')]);
        $this->add_control('button', ['label' => __('متن دکمه', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __('مشاهده فروشگاه', 'natiluscamp')]);
        $this->add_control('url', ['label' => __('آدرس دکمه', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::URL, 'default' => ['url' => '']]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $url = !empty($settings['url']['url']) ? $settings['url']['url'] : nc_store_url('shop/');
        echo '<section class="nc-store-cta"><div><span class="nc-section-badge">' . esc_html__('فروشگاه کمپ ناتیلوس', 'natiluscamp') . '</span><h2>' . esc_html($settings['title'] ?? '') . '</h2><p>' . esc_html($settings['text'] ?? '') . '</p></div><a class="nc-btn nc-btn-primary" href="' . esc_url($url) . '">' . esc_html($settings['button'] ?? __('مشاهده فروشگاه', 'natiluscamp')) . '</a></section>';
    }
}

class NC_Elementor_Reelshive_Gallery extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_reelshive_gallery'; }
    public function get_title(): string { return __('گالری ویدئو ReelsHive', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-video-camera'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('ویدئوهای مجله', 'natiluscamp'));
        $this->add_control('gallery_id', ['label' => __('شناسه گالری (خالی = تشخیص خودکار)', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 0, 'min' => 0]);
        $this->add_control('show_copy', ['label' => __('نمایش متن معرفی و دکمه', 'natiluscamp'), 'type' => \Elementor\Controls_Manager::SWITCHER, 'default' => 'yes']);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $gallery_id = (int) ($settings['gallery_id'] ?? 0);
        if (!$gallery_id && function_exists('nc_reelshive_gallery_id')) {
            $gallery_id = nc_reelshive_gallery_id();
        }
        if (!$gallery_id || !shortcode_exists('reelshive_gallery')) {
            echo '<p>' . esc_html__('گالری ReelsHive فعال یا پیدا نشد.', 'natiluscamp') . '</p>';
            return;
        }
        echo '<div class="nc-el-reelshive">';
        if ('yes' === ($settings['show_copy'] ?? '')) {
            echo '<div class="nc-reelshive-copy nc-reelshive-copy-light"><h2>' . esc_html($settings['title'] ?? __('ویدئوهای مجله', 'natiluscamp')) . '</h2><p>' . esc_html__('ریل‌ها و ویدئوهای کوتاه ناتیلوس را مستقیم داخل مجله ببین.', 'natiluscamp') . '</p><a class="nc-btn nc-btn-primary" href="' . esc_url(get_permalink($gallery_id)) . '">' . esc_html__('همه ویدئوها', 'natiluscamp') . '</a></div>';
        } else {
            $this->render_section_title($settings);
        }
        echo '<div class="nc-reelshive-gallery">' . do_shortcode('[reelshive_gallery id="' . (int) $gallery_id . '"]') . '</div>';
        echo '</div>';
    }
}

class NC_Elementor_Route_Finder extends NC_Elementor_Base
{
    public function get_name(): string { return 'nc_route_finder'; }
    public function get_title(): string { return __('مسیر‌یاب ایران‌اوت‌دور', 'natiluscamp'); }
    public function get_icon(): string { return 'eicon-search'; }

    protected function register_controls(): void
    {
        $this->section_title_control(__('مسیر مناسب خودت را پیدا کن', 'natiluscamp'));
        $this->end_controls_section();
    }

    protected function render(): void
    {
        if (!shortcode_exists('ior_route_finder')) {
            echo '<p>' . esc_html__('افزونه ایران‌اوت‌دور یا مسیر‌یاب فعال نیست.', 'natiluscamp') . '</p>';
            return;
        }
        $this->render_section_title($this->get_settings_for_display());
        echo '<div class="nc-el-route-finder">' . do_shortcode('[ior_route_finder]') . '</div>';
    }
}

function nc_register_elementor_widgets($widgets_manager): void
{
    foreach ([NC_Elementor_Posts_Grid::class, NC_Elementor_Iran_Map::class, NC_Elementor_Natilus_Products::class, NC_Elementor_Video_Posts::class, NC_Elementor_Editor_Picks::class, NC_Elementor_Category_Cards::class, NC_Elementor_Store_CTA::class, NC_Elementor_Reelshive_Gallery::class, NC_Elementor_Route_Finder::class] as $class) {
        if (method_exists($widgets_manager, 'register')) {
            $widgets_manager->register(new $class());
        } else {
            $widgets_manager->register_widget_type(new $class());
        }
    }
}
