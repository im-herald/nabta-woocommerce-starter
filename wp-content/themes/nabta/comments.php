<?php
/**
 * Comments list and form for posts and pages. Product reviews use WooCommerce's single-product-reviews.php.
 *
 * @package Nabta
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
	wp_enqueue_script( 'comment-reply' );
}

$nabta_count     = (int) get_comments_number();
$nabta_commenter = wp_get_current_commenter();
$nabta_req       = (bool) get_option( 'require_name_email' );
$nabta_req_attr  = $nabta_req ? ' required aria-required="true"' : '';
$nabta_req_mark  = $nabta_req ? ' <span class="required" aria-hidden="true">*</span>' : '';

$nabta_fields = array(
	'author' => '<p class="comment-form-author nabta-field"><label for="author">' . esc_html__( 'Name', 'nabta' ) . $nabta_req_mark . '</label><input id="author" name="author" type="text" value="' . esc_attr( $nabta_commenter['comment_author'] ) . '" maxlength="245" autocomplete="name"' . $nabta_req_attr . '></p>',
	'email'  => '<p class="comment-form-email nabta-field"><label for="email">' . esc_html__( 'E-mail', 'nabta' ) . $nabta_req_mark . '</label><input id="email" name="email" type="email" value="' . esc_attr( $nabta_commenter['comment_author_email'] ) . '" maxlength="100" autocomplete="email" dir="ltr"' . $nabta_req_attr . '></p>',
);
if ( has_action( 'set_comment_cookies', 'wp_set_comment_cookies' ) ) {
	$nabta_fields['cookies'] = '<p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"' . ( empty( $nabta_commenter['comment_author_email'] ) ? '' : ' checked' ) . '><label for="wp-comment-cookies-consent">' . esc_html__( 'Save my name and e-mail in this browser for the next time I comment.', 'nabta' ) . '</label></p>';
}
?>
<section id="comments" class="comments" aria-label="<?php esc_attr_e( 'Comments', 'nabta' ); ?>">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments__title">
			<?php
			/* translators: %d: number of comments */
			echo esc_html( sprintf( _n( '%d comment', '%d comments', $nabta_count, 'nabta' ), $nabta_count ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
					'format'      => 'html5',
				)
			);
			?>
		</ol>
		<?php
		the_comments_navigation(
			array(
				'prev_text'          => nabta_icon( 'chevron-start', array( 'size' => 16 ) ) . esc_html__( 'Older comments', 'nabta' ),
				'next_text'          => esc_html__( 'Newer comments', 'nabta' ) . nabta_icon( 'chevron-end', array( 'size' => 16 ) ),
				'screen_reader_text' => __( 'Comments navigation', 'nabta' ),
			)
		);
		if ( ! comments_open() ) :
			?>
			<p class="comments__closed"><?php esc_html_e( 'Comments are closed.', 'nabta' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
	<?php
	comment_form(
		array(
			'class_container'      => 'comment-respond',
			'class_form'           => 'comment-form nabta-form',
			'class_submit'         => 'button button--primary',
			'title_reply'          => __( 'Leave a comment', 'nabta' ),
			/* translators: %s: comment author */
			'title_reply_to'       => __( 'Reply to %s', 'nabta' ),
			'title_reply_before'   => '<h2 id="reply-title" class="comment-reply-title">',
			'title_reply_after'    => '</h2>',
			'cancel_reply_before'  => ' <small>',
			'cancel_reply_after'   => '</small>',
			'cancel_reply_link'    => __( 'Cancel reply', 'nabta' ),
			'label_submit'         => __( 'Post comment', 'nabta' ),
			'comment_notes_before' => '<p class="comment-notes">' . esc_html__( 'Your e-mail address will not be published.', 'nabta' ) . '</p>',
			'comment_field'        => '<p class="comment-form-comment nabta-field"><label for="comment">' . esc_html__( 'Comment', 'nabta' ) . ' <span class="required" aria-hidden="true">*</span></label><textarea id="comment" name="comment" rows="5" maxlength="65525" required aria-required="true"></textarea></p>',
			'fields'               => $nabta_fields,
		)
	);
	?>
</section>
