<?php
if ( post_password_required() ) { return; }
?>
<div id="comments" class="np-comments">
<?php if ( have_comments() ) : ?>
<h2 class="np-widget-title"><?php printf( esc_html( _nx( '%1$s comment', '%1$s comments', get_comments_number(), 'comments title', 'newspulse' ) ), number_format_i18n( get_comments_number() ) ); ?></h2>
<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 42 ) ); ?></ol>
<?php the_comments_navigation(); ?>
<?php endif; ?>
<?php if ( ! comments_open() && get_comments_number() ) : ?><p><?php esc_html_e( 'Comments are closed.', 'newspulse' ); ?></p><?php endif; ?>
<?php comment_form(); ?>
</div>
