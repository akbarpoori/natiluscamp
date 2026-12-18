<?php
/**
 * WooCommerce wrapper.
 *
 * @package NatilusCamp
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="primary" class="nc-main nc-woocommerce-page">
    <div class="nc-woocommerce-shell nc-container">
        <?php if (is_active_sidebar('shop-sidebar') && get_theme_mod('nc_show_shop_sidebar', true)) : ?>
            <div class="nc-layout nc-layout-shop">
                <div class="nc-content-area">
                    <?php woocommerce_content(); ?>
                </div>
                <aside class="nc-sidebar nc-shop-sidebar" aria-label="<?php esc_attr_e('ابزارک‌های فروشگاه', 'natiluscamp'); ?>">
                    <?php dynamic_sidebar('shop-sidebar'); ?>
                </aside>
            </div>
        <?php else : ?>
            <div class="nc-woocommerce-fullwidth">
                <?php woocommerce_content(); ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php
get_footer();
