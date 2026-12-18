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
    $wp_customize->get_setting('blogname')->transport = 'postMessage';
    $wp_customize->get_setting('blogdescription')->transport = 'postMessage';
    if (isset($wp_customize->selective_refresh)) {
        $wp_customize->selective_refresh->add_partial('blogname', ['selector' => '.nc-brand-main', 'render_callback' => static fn () => get_bloginfo('name')]);
        $wp_customize->selective_refresh->add_partial('blogdescription', ['selector' => '.nc-footer-brand p', 'render_callback' => static fn () => get_bloginfo('description')]);
    }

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
        'nc_show_categorybar'=>[true,__('نمایش نوار دسته‌بندی زیر هدر','natiluscamp')],
        'nc_categorybar_dedupe_primary'=>[true,__('حذف دسته‌هایی که در منوی اصلی وجود دارند','natiluscamp')],
        'nc_show_home_store_cta'=>[true,__('نمایش دعوت به فروشگاه در صفحه اصلی','natiluscamp')],
        'nc_show_shop_sidebar'=>[true,__('نمایش سایدبار در صفحات فروشگاه WooCommerce','natiluscamp')],
        'nc_show_front_content'=>[false,__('نمایش محتوای صفحه اصلی استاتیک بعد از بخش‌های مجله','natiluscamp')],
        'nc_show_breadcrumbs'=>[true,__('نمایش breadcrumbs در صفحات داخلی','natiluscamp')],
        'nc_show_backtotop'=>[true,__('نمایش دکمه بازگشت به بالا','natiluscamp')],
    ] as $id=>[$default,$label]) {
        $wp_customize->add_setting($id,['default'=>$default,'sanitize_callback'=>'nc_sanitize_checkbox']);
        $wp_customize->add_control($id,['section'=>'nc_layout','label'=>$label,'type'=>'checkbox']);
    }
    $wp_customize->add_setting('nc_video_category', ['default'=>0,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_video_category', ['section'=>'nc_layout','label'=>__('دسته ویدئوها (صفر = تشخیص خودکار)','natiluscamp'),'type'=>'dropdown','choices'=>[0=>__('تشخیص خودکار','natiluscamp')]+wp_list_pluck(get_categories(['hide_empty'=>false]),'name','term_id')]);
    $wp_customize->add_setting('nc_reelshive_gallery_id', ['default'=>0,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_reelshive_gallery_id', ['section'=>'nc_layout','label'=>__('شناسه گالری ReelsHive (صفر = تشخیص خودکار)','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>0]]);
    $wp_customize->add_setting('nc_sidebar_position',['default'=>'left','sanitize_callback'=>'nc_sanitize_select']);
    $wp_customize->add_control('nc_sidebar_position',['section'=>'nc_layout','label'=>__('محل سایدبار','natiluscamp'),'type'=>'select','choices'=>['left'=>__('چپ','natiluscamp'),'right'=>__('راست','natiluscamp')]]);

    $wp_customize->add_section('nc_content', ['title' => __('محتوا و خوانایی', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $wp_customize->add_setting('nc_reading_width', ['default'=>790,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_reading_width', ['section'=>'nc_content','label'=>__('عرض متن مقاله (پیکسل)','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>640,'max'=>980,'step'=>10]]);
    $wp_customize->add_setting('nc_body_font_size', ['default'=>16,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_body_font_size', ['section'=>'nc_content','label'=>__('اندازه پایه فونت سایت','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>14,'max'=>18]]);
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

    $wp_customize->add_section('nc_outdoor_home', ['title' => __('نقشه ایران و ایران‌اوت‌دور', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $wp_customize->add_setting('nc_show_outdoor_home', ['default'=>true,'sanitize_callback'=>'nc_sanitize_checkbox']);
    $wp_customize->add_control('nc_show_outdoor_home', ['section'=>'nc_outdoor_home','label'=>__('نمایش بخش نقشه و مسیرها در صفحه اصلی','natiluscamp'),'type'=>'checkbox']);
    $wp_customize->add_setting('nc_outdoor_title', ['default'=>__('مسیر بعدی سفر را روی نقشه ایران پیدا کن','natiluscamp'),'sanitize_callback'=>'sanitize_text_field']);
    $wp_customize->add_control('nc_outdoor_title', ['section'=>'nc_outdoor_home','label'=>__('عنوان بخش نقشه','natiluscamp'),'type'=>'text']);
    $wp_customize->add_setting('nc_outdoor_subtitle', ['default'=>__('با نقشه تعاملی ایران‌اوت‌دور، مسیر و نقطه کمپ مناسب فصل، استان و سطح سختی را سریع‌تر انتخاب کن.','natiluscamp'),'sanitize_callback'=>'sanitize_textarea_field']);
    $wp_customize->add_control('nc_outdoor_subtitle', ['section'=>'nc_outdoor_home','label'=>__('توضیح بخش نقشه','natiluscamp'),'type'=>'textarea']);
    foreach ([
        'nc_outdoor_show_routes'=>[true,__('نمایش آخرین مسیرها زیر نقشه','natiluscamp')],
        'nc_outdoor_show_finder'=>[true,__('نمایش دکمه مسیر‌یاب هوشمند','natiluscamp')],
        'nc_outdoor_show_counts'=>[true,__('نمایش تعداد مسیر روی استان‌ها','natiluscamp')],
    ] as $id=>[$default,$label]) {
        $wp_customize->add_setting($id,['default'=>$default,'sanitize_callback'=>'nc_sanitize_checkbox']);
        $wp_customize->add_control($id,['section'=>'nc_outdoor_home','label'=>$label,'type'=>'checkbox']);
    }
    $wp_customize->add_setting('nc_outdoor_finder_url', ['default'=>'','sanitize_callback'=>'esc_url_raw']);
    $wp_customize->add_control('nc_outdoor_finder_url', ['section'=>'nc_outdoor_home','label'=>__('آدرس صفحه مسیر‌یاب/فیلتر پیشرفته','natiluscamp'),'description'=>__('اگر خالی باشد، آرشیو مسیرها باز می‌شود. می‌توانی برگه «مرکز مسیرها و نقشه ایران» را بسازی و آدرسش را اینجا بگذاری.','natiluscamp'),'type'=>'url']);
    $wp_customize->add_setting('nc_outdoor_routes_count', ['default'=>3,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_outdoor_routes_count', ['section'=>'nc_outdoor_home','label'=>__('تعداد مسیرهای زیر نقشه','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>2,'max'=>6]]);

    $wp_customize->add_section('nc_single_settings', ['title' => __('صفحه نوشته', 'natiluscamp'), 'panel' => 'nc_magazine']);
    foreach ([
        'nc_show_share'=>[true,__('نمایش دکمه‌های اشتراک‌گذاری','natiluscamp')],
        'nc_show_related_posts'=>[true,__('نمایش نوشته‌های مرتبط','natiluscamp')],
        'nc_show_post_nav'=>[true,__('نمایش نوشته قبلی/بعدی','natiluscamp')],
        'nc_show_reading_time'=>[true,__('نمایش زمان مطالعه','natiluscamp')],
        'nc_show_reading_progress'=>[true,__('نمایش نوار پیشرفت مطالعه','natiluscamp')],
        'nc_auto_kic_products'=>[true,__('نمایش خودکار محصولات مرتبط Natilus بعد از محتوا (اگر داخل متن نباشد)','natiluscamp')],
    ] as $id=>[$default,$label]) {
        $wp_customize->add_setting($id,['default'=>$default,'sanitize_callback'=>'nc_sanitize_checkbox']);
        $wp_customize->add_control($id,['section'=>'nc_single_settings','label'=>$label,'type'=>'checkbox']);
    }
    $wp_customize->add_setting('nc_related_posts_count', ['default'=>3,'sanitize_callback'=>'absint']);
    $wp_customize->add_control('nc_related_posts_count', ['section'=>'nc_single_settings','label'=>__('تعداد نوشته‌های مرتبط','natiluscamp'),'type'=>'number','input_attrs'=>['min'=>2,'max'=>6]]);

    $wp_customize->add_section('nc_seo_social', ['title' => __('سئو، شبکه‌های اجتماعی و متادیتا', 'natiluscamp'), 'panel' => 'nc_magazine']);
    $wp_customize->add_setting('nc_default_og_image', ['default'=>'','sanitize_callback'=>'esc_url_raw']);
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize,'nc_default_og_image',['section'=>'nc_seo_social','label'=>__('تصویر پیش‌فرض اشتراک‌گذاری','natiluscamp')]));
    foreach ([
        'nc_social_instagram'=>__('اینستاگرام','natiluscamp'),
        'nc_social_telegram'=>__('تلگرام','natiluscamp'),
        'nc_social_x'=>__('ایکس / توییتر','natiluscamp'),
        'nc_social_youtube'=>__('یوتیوب','natiluscamp'),
        'nc_social_aparat'=>__('آپارات','natiluscamp'),
    ] as $id=>$label) {
        $wp_customize->add_setting($id,['default'=>'','sanitize_callback'=>'esc_url_raw']);
        $wp_customize->add_control($id,['section'=>'nc_seo_social','label'=>$label,'type'=>'url']);
    }
});

add_action('wp_head', static function (): void {
    printf('<style id="natiluscamp-custom-colors">:root{--nc-green:%s;--nc-orange:%s;--nc-header:%s;--nc-soft:%s;--nc-ink:%s;--nc-reading:%spx;--nc-card-columns:%d;--nc-body-size:%dpx}</style>',
        esc_attr(get_theme_mod('nc_color_primary','#0b4a3b')),
        esc_attr(get_theme_mod('nc_color_accent','#e8522d')),
        esc_attr(get_theme_mod('nc_color_header','#202724')),
        esc_attr(get_theme_mod('nc_color_bg','#f5f6f2')),
        esc_attr(get_theme_mod('nc_color_text','#17231f')),
        (int) get_theme_mod('nc_reading_width',790),
        (int) get_theme_mod('nc_card_columns',3),
        (int) get_theme_mod('nc_body_font_size',16)
    );
}, 30);
