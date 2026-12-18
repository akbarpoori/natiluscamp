<?php
/**
 * Comments template.
 *
 * @package NatilusCamp
 */

if (post_password_required()) {
    return;
}
?>
<section id="comments" class="nc-comments">
    <?php if (have_comments()) : ?>
        <h2 class="nc-comments-title">
            <?php printf(esc_html(_n('%s دیدگاه', '%s دیدگاه', get_comments_number(), 'natiluscamp')), esc_html(number_format_i18n(get_comments_number()))); ?>
        </h2>
        <ol class="nc-comment-list">
            <?php wp_list_comments(['style' => 'ol', 'short_ping' => true, 'avatar_size' => 48]); ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number()) : ?>
        <p class="no-comments"><?php esc_html_e('دیدگاه‌ها بسته شده‌اند.', 'natiluscamp'); ?></p>
    <?php endif; ?>

    <?php comment_form(); ?>
</section>
