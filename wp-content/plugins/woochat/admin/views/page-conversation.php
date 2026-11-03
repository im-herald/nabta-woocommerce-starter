<?php
/**
 * The conversations admin page.
 *
 * @package WooCHAT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$woochat_status_labels = array(
	'open'                 => __( 'Open', 'woochat' ),
	'pending_close'        => __( 'Pending close', 'woochat' ),
	'waiting_for_customer' => __( 'Waiting for customer', 'woochat' ),
	'closed'               => __( 'Closed', 'woochat' ),
);
$woochat_status        = $conversation_data['session']->status;
$woochat_context       = $conversation_data['context'];
?>
<div class="wrap woochat-wrap woochat-conversation" data-session-id="<?php echo esc_attr( $conversation_data['session_id'] ); ?>" data-status="<?php echo esc_attr( $woochat_status ); ?>">
	<div class="woochat-conversation__header">
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=woochat-inbox' ) ); ?>" class="woochat-conversation__back"><?php esc_html_e( 'Back to inbox', 'woochat' ); ?></a>
		<h2 class="woochat-conversation__customer"><?php echo esc_html( $conversation_data['customer_name'] ); ?></h2>
		<span class="woochat-conversation__status woochat-conversation__status--<?php echo esc_attr( $woochat_status ); ?>" data-status-pill><?php echo esc_html( isset( $woochat_status_labels[ $woochat_status ] ) ? $woochat_status_labels[ $woochat_status ] : $woochat_status ); ?></span>
		<?php if ( ! empty( $conversation_data['customer_email'] ) ) : ?>
			<span class="woochat-conversation__meta"><?php echo esc_html( $conversation_data['customer_email'] ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $woochat_context['page_url'] ) ) : ?>
			<span class="woochat-conversation__meta">
				<?php esc_html_e( 'Started on:', 'woochat' ); ?>
				<a href="<?php echo esc_url( $woochat_context['page_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ! empty( $woochat_context['product_name'] ) ? $woochat_context['product_name'] : ( ! empty( $woochat_context['page_title'] ) ? $woochat_context['page_title'] : $woochat_context['page_url'] ) ); ?></a>
			</span>
		<?php endif; ?>
		<div class="woochat-conversation__typing" style="display:none;" aria-live="polite">
			<span class="woochat-conversation__typing-dots"><span class="woochat-conversation__typing-dot"></span><span class="woochat-conversation__typing-dot"></span><span class="woochat-conversation__typing-dot"></span></span> <?php esc_html_e( 'Customer is typing…', 'woochat' ); ?>
		</div>
	</div>

	<div class="woochat-conversation__layout">
		<div class="woochat-conversation__main">
			<div class="woochat-conversation__thread" role="log" aria-live="polite" aria-label="<?php esc_attr_e( 'Chat messages', 'woochat' ); ?>">
				<button type="button" class="woochat-conversation__load-more" data-page="1" style="display:none;"><?php esc_html_e( 'Load older messages', 'woochat' ); ?></button>
			</div>

			<div class="woochat-conversation__reply">
				<div class="woochat-conversation__quick-replies" style="display:none;" role="listbox" aria-label="<?php esc_attr_e( 'Quick replies', 'woochat' ); ?>"></div>
				<div class="woochat-conversation__order-suggestion" style="display:none;"></div>
				<p class="woochat-conversation__notice" role="status" style="display:none;"></p>
				<label class="woochat-conversation__note-toggle">
					<input type="checkbox" id="internal-note-toggle"> <?php esc_html_e( 'Internal note', 'woochat' ); ?>
				</label>
				<textarea class="woochat-conversation__input" rows="3" placeholder="<?php esc_attr_e( 'Type your reply…', 'woochat' ); ?>" aria-label="<?php esc_attr_e( 'Type your reply', 'woochat' ); ?>"<?php disabled( 'closed' === $woochat_status ); ?>></textarea>
				<div class="woochat-conversation__reply-actions">
					<button type="button" class="woochat-conversation__upload" title="<?php esc_attr_e( 'Attach file', 'woochat' ); ?>" aria-label="<?php esc_attr_e( 'Attach file', 'woochat' ); ?>"<?php disabled( 'closed' === $woochat_status ); ?>>
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
					</button>
					<button type="button" class="woochat-conversation__send button button-primary" aria-label="<?php esc_attr_e( 'Send message', 'woochat' ); ?>"<?php disabled( 'closed' === $woochat_status ); ?>><?php esc_html_e( 'Send', 'woochat' ); ?></button>
				</div>
				<input type="file" class="woochat-conversation__file-input" style="display:none;">
			</div>

			<div class="woochat-conversation__controls" data-status-controls>
				<button type="button" class="button woochat-conversation__btn-close" data-status="closed" data-show-for="open"><?php esc_html_e( 'Close', 'woochat' ); ?></button>
				<button type="button" class="button woochat-conversation__btn-waiting" data-status="waiting_for_customer" data-show-for="open"><?php esc_html_e( 'Waiting for customer', 'woochat' ); ?></button>
				<button type="button" class="button button-primary woochat-conversation__btn-accept-close" data-status="closed" data-show-for="pending_close"><?php esc_html_e( 'Accept close request', 'woochat' ); ?></button>
				<button type="button" class="button woochat-conversation__btn-reopen" data-status="open" data-show-for="pending_close waiting_for_customer closed"><?php esc_html_e( 'Reopen', 'woochat' ); ?></button>
			</div>

			<?php require WOOCHAT_PLUGIN_PATH . 'admin/views/partials/agent-assignment.php'; ?>
		</div>

		<?php
		if ( ! empty( $conversation_data['order_history_enabled'] ) ) {
			require WOOCHAT_PLUGIN_PATH . 'admin/views/partials/order-sidebar.php';
		}
		?>
	</div>
</div>
