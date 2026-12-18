<?php
/**
 * Reusable block patterns and editor styles.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

add_action('init', static function (): void {
    register_block_pattern_category('natiluscamp', ['label' => __('ناتیلوس کمپ', 'natiluscamp')]);

    register_block_style('core/group', ['name' => 'nc-card', 'label' => __('کارت ناتیلوس', 'natiluscamp')]);
    register_block_style('core/group', ['name' => 'nc-alert', 'label' => __('هشدار/نکته کمپینگ', 'natiluscamp')]);
    register_block_style('core/group', ['name' => 'nc-highlight', 'label' => __('بخش برجسته سبز', 'natiluscamp')]);
    register_block_style('core/button', ['name' => 'nc-ghost', 'label' => __('دکمه خطی ناتیلوس', 'natiluscamp')]);

    register_block_pattern('natiluscamp/route-cta', [
        'title' => __('فراخوان کشف مسیرها و نقاط ایران', 'natiluscamp'),
        'categories' => ['natiluscamp', 'call-to-action'],
        'content' => '<!-- wp:group {"className":"is-style-nc-highlight nc-pattern-route-cta","layout":{"type":"constrained"}} --><div class="wp-block-group is-style-nc-highlight nc-pattern-route-cta"><!-- wp:heading {"level":3} --><h3>مسیر یا نقطه کمپ بعدی‌ات را پیدا کن</h3><!-- /wp:heading --><!-- wp:paragraph --><p>بر اساس فصل، استان، سطح سختی و نوع تجربه‌ای که می‌خواهی، مسیرهای ایران را مرور کن.</p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-fill"} --><div class="wp-block-button is-style-fill"><a class="wp-block-button__link" href="/route/">مشاهده مسیرها</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->',
    ]);

    register_block_pattern('natiluscamp/guide-note', [
        'title' => __('باکس نکته راهنمای خرید', 'natiluscamp'),
        'categories' => ['natiluscamp', 'text'],
        'content' => '<!-- wp:group {"className":"is-style-nc-alert nc-pattern-note","layout":{"type":"constrained"}} --><div class="wp-block-group is-style-nc-alert nc-pattern-note"><!-- wp:heading {"level":4} --><h4>نکته انتخاب</h4><!-- /wp:heading --><!-- wp:paragraph --><p>قبل از خرید، وزن، حجم بسته‌بندی، شرایط آب‌وهوایی مسیر و تعداد نفرات را با هم مقایسه کنید؛ گران‌ترین انتخاب همیشه مناسب‌ترین انتخاب نیست.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
    ]);

    register_block_pattern('natiluscamp/route-summary', [
        'title' => __('خلاصه مسیر دو ستونه', 'natiluscamp'),
        'categories' => ['natiluscamp', 'columns'],
        'content' => '<!-- wp:columns {"className":"nc-pattern-route-summary"} --><div class="wp-block-columns nc-pattern-route-summary"><!-- wp:column --><div class="wp-block-column"><!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt="تصویر مسیر طبیعت‌گردی"/></figure><!-- /wp:image --></div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column"><!-- wp:heading {"level":3} --><h3>این مسیر برای چه کسی مناسب است؟</h3><!-- /wp:heading --><!-- wp:list --><ul><li>مناسب برای طبیعت‌گردی یک‌روزه</li><li>نیازمند کفش مناسب و آب کافی</li><li>قبل از حرکت وضعیت مسیر را بررسی کنید</li></ul><!-- /wp:list --><!-- wp:paragraph --><p>این بخش را با تجربه واقعی مسیر، فصل مناسب و نکات ایمنی کامل کنید.</p><!-- /wp:paragraph --></div><!-- /wp:column --></div><!-- /wp:columns -->',
    ]);

    register_block_pattern('natiluscamp/video-feature', [
        'title' => __('ویدئوی شاخص مجله', 'natiluscamp'),
        'categories' => ['natiluscamp', 'media'],
        'content' => '<!-- wp:group {"className":"is-style-nc-card nc-pattern-video","layout":{"type":"constrained"}} --><div class="wp-block-group is-style-nc-card nc-pattern-video"><!-- wp:heading {"level":3} --><h3>تماشای ویدئوی راهنما</h3><!-- /wp:heading --><!-- wp:video --><figure class="wp-block-video"><video controls poster=""></video></figure><!-- /wp:video --><!-- wp:paragraph --><p>خلاصه نکات ویدئو و پیوند به راهنمای متنی کامل را اینجا بنویسید.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
    ]);
});
