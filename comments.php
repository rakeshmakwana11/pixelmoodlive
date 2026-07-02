<?php
if ( post_password_required() ) return;
?>
<div id="comments" class="pm-mt-12">
    <?php if ( have_comments() ) : ?><h2 class="pm-section-title pm-mb-4"><?php printf( esc_html( _n( '%s Comment', '%s Comments', get_comments_number(), 'pixelmood' ) ), number_format_i18n( get_comments_number() ) ); ?></h2><ol class="comment-list" style="list-style:none;padding:0;"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 48 )); ?></ol><?php the_comments_pagination( array( 'prev_text' => '← ' . __( 'Older', 'pixelmood' ), 'next_text' => __( 'Newer', 'pixelmood' ) . ' →' )); endif; ?>
    <?php if ( ! comments_open() && get_comments_number() ) : ?><p class="pm-empty-text"><?php esc_html_e( 'Comments are closed.', 'pixelmood' ); ?></p><?php endif; ?>
    <?php comment_form(); ?>
</div>
