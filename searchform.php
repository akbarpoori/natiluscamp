<?php
/**
 * Search form.
 *
 * @package NatilusCamp
 */
?>
<form role="search" method="get" class="nc-search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="nc-search-field"><?php esc_html_e('جستجو برای:', 'natiluscamp'); ?></label>
    <input id="nc-search-field" type="search" class="nc-search-field" placeholder="<?php esc_attr_e('جستجو در مطالب، راهنماها، مسیرها و تجهیزات…', 'natiluscamp'); ?>" value="<?php echo esc_attr(get_search_query()); ?>" name="s">
    <button type="submit" class="nc-search-submit"><?php esc_html_e('جستجو', 'natiluscamp'); ?></button>
</form>
