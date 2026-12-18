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
        if (empty($posts)) return;
        $this->render_section_title($settings);
        echo '<div class="nc-el-video-list">';
        foreach ($posts as $post) nc_mini_list_item($post);
        echo '</div>';
    }
}

function nc_register_elementor_widgets($widgets_manager): void
{
    foreach ([NC_Elementor_Posts_Grid::class, NC_Elementor_Iran_Map::class, NC_Elementor_Natilus_Products::class, NC_Elementor_Video_Posts::class] as $class) {
        if (method_exists($widgets_manager, 'register')) {
            $widgets_manager->register(new $class());
        } else {
            $widgets_manager->register_widget_type(new $class());
        }
    }
}
