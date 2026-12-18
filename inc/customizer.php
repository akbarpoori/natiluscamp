<?php
/**
 * Native WordPress Customizer options.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

function nc_sanitize_checkbox($checked): bool { return isset($checked) && true === (bool) $checked; }
function nc_sanitize_select($input, $setting) { $control=$setting->manager->get_control($setting->id); return array_key_exists($input,(array)$control->choices) ? $input : $setting->default; }

add_action('customize_register', static function (WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_panel('nc_magazine', ['title' => __('تنظیمات مجله ناتیلوس', 'natiluscamp'), 'priority' => 25]);

    $wp_customize->add_section('nc_colors', ['title' => __('رنگ و هویت بصری', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $colors = [
        'nc_color_primary' => ['#0b4a3b', __('رنگ اصلی', 'natiluscamp')],
        'nc_color_accent' => ['#e8522d', __('رنگ تاکید/فروشگاه', 'natiluscamp')],
        'nc_color_header' => ['#202724', __('پس‌زمینه هدر', 'natiluscamp')],
        'nc_color_bg' => ['#f5f6f2', __('پس‌زمینه سایت', 'natiluscamp')],
        'nc_color_text' => ['#17231f', __('رنگ متن', 'natiluscamp')],
    ];
    foreach ($colors as $id => [$default,$label]) {
        $wp_customize->add_setting($id, ['default'=>$default,'sanitize_callback'=>'sanitize_hex_color','transport'=>'refresh']);
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize,$id,['label'=>$label,'section'=>'nc_colors']));
    }

    $wp_customize->add_section('nc_layout', ['title' => __('چیدمان صفحه اصلی', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $wp_customize->add_setting('nc_hero_count', ['default'=>5,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_hero_count', ['section'=>'nc_layout','label'=>__('تعداد مطالب موزاییک هیرو','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>1,'max'=>6]]);
    $wp_customize->add_setting('nc_featured_category', ['default'=>0,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_featured_category', ['section'=>'nc_layout','label'=>__('دسته منتخب سردبیر (صفر = آخرین نوشته‌ها)','natiluscamp'),'type'=>'dropdown','choices'=>[0=>__('آخرین نوشته‌ها','natiluscamp')]+wp_list_pluck(get_categories(['hide_empty'=>false]),'name','term_id')]);
    foreach ([
        'nc_show_hero'=>[true,__('نمایش موزاییک هیرو','natiluscamp')],
        'nc_show_featured'=>[true,__('نمایش منتخب سردبیر','natiluscamp')],
        'nc_show_videos'=>[true,__('نمایش بخش ویدئوها','natiluscamp')],
        'nc_show_sidebar'=>[true,__('نمایش سایدبار صفحه اصلی','natiluscamp')],
        'nc_show_shop_cta'=>[true,__('نمایش دکمه فروشگاه','natiluscamp')],
    ] as $id=>[$default,$label]) {
        $wp_customize->add_setting($id,['default'=>$default,'sanitize_callback'=>'nc_sanitize_checkbox']);
        $wp_customize->add_control($id,['section'=>'nc_layout','label'=>$label,'type'=>'checkbox']);
    }
    $wp_customize->add_setting('nc_video_category', ['default'=>0,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_video_category', ['section'=>'nc_layout','label'=>__('دسته ویدئوها (صفر = تشخیص خودکار)','natiluscamp'),'type'=>'dropdown','choices'=>[0=>__('تشخیص خودکار','natiluscamp')]+wp_list_pluck(get_categories(['hide_empty'=>false]),'name','term_id')]);
    $wp_customize->add_setting('nc_sidebar_position',['default'=>'left','sanitize_callback'=>'nc_sanitize_select']);
    $wp_customize->add_control('nc_sidebar_position',['section'=>'nc_layout','label'=>__('محل سایدبار','natiluscamp'),'type'=>'select','choices'=>['left'=>__('چپ','natiluscamp'),'right'=>__('راست','natiluscamp')]]);

    $wp_customize->add_section('nc_content', ['title' => __('محتوا و خوانایی', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $wp_customize->add_setting('nc_reading_width', ['default'=>790,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_reading_width', ['section'=>'nc_content','label'=>__('عرض متن مقاله (پیکسل)','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>640,'max'=>980,'step'=>10]]);
    $wp_customize->add_setting('nc_card_columns', ['default'=>3,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_card_columns', ['section'=>'nc_content','label'=>__('تعداد ستون کارت‌های دسکتاپ','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>2,'max'=>4]]);
    foreach ([
        'nc_show_excerpt'=>[true,__('نمایش خلاصه در کارت‌ها','natiluscamp')],
        'nc_show_card_meta'=>[true,__('نمایش تاریخ و نویسنده در کارت‌ها','natiluscamp')],
        'nc_show_author_box'=>[true,__('نمایش جعبه نویسنده در نوشته','natiluscamp')],
    ] as $id=>[$default,$label]) {
        $wp_customize->add_setting($id,['default'=>$default,'sanitize_callback'=>'nc_sanitize_checkbox']);
        $wp_customize->add_control($id,['section'=>'nc_content','label'=>$label,'type'=>'checkbox']);
    }

    $wp_customize->add_section('nc_commerce', ['title' => __('فروشگاه و فوتر', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $wp_customize->add_setting('nc_shop_url', ['default'=>'','sanitize_callback'=>'esc_url_raw']);
    $wp_customize->add_control('nc_shop_url', ['section'=>'nc_commerce','label'=>__('آدرس سفارشی فروشگاه','natiluscamp'),'description'=>__('اگر خالی باشد، ریشه اصلی سایت استفاده می‌شود.','natiluscamp'),'type'=>'url']);
    $wp_customize->add_setting('nc_footer_text', ['default'=>'','sanitize_callback'=>'sanitize_text_field']);
    $wp_customize->add_control('nc_footer_text', ['section'=>'nc_commerce','label'=>__('متن سفارشی کپی‌رایت','natiluscamp'),'type'=>'text']);
});

add_action('wp_head', static function (): void {
    printf('<style id="natiluscamp-custom-colors">:root{--nc-green:%s;--nc-orange:%s;--nc-header:%s;--nc-soft:%s;--nc-ink:%s;--nc-reading:%spx;--nc-card-columns:%d}</style>',
        esc_attr(get_theme_mod('nc_color_primary','#0b4a3b')),
        esc_attr(get_theme_mod('nc_color_accent','#e8522d')),
        esc_attr(get_theme_mod('nc_color_header','#202724')),
        esc_attr(get_theme_mod('nc_color_bg','#f5f6f2')),
        esc_attr(get_theme_mod('nc_color_text','#17231f')),
        (int) get_theme_mod('nc_reading_width',790),
        (int) get_theme_mod('nc_card_columns',3)
    );
}, 30);
