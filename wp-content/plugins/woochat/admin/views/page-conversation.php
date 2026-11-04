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
$woochat_closed        = ( 'closed' === $woochat_status );
$woochat_name          = (string) $conversation_data['customer_name'];
$woochat_initial       = function_exists( 'mb_substr' ) ? mb_substr( trim( $woochat_name ), 0, 1 ) : substr( trim( $woochat_name ), 0, 1 );
$woochat_context_label = '';
if ( ! empty( $woochat_context['page_url'] ) ) {
	$woochat_context_label = ! empty( $woochat_context['product_name'] ) ? $woochat_context['product_name'] : ( ! empty( $woochat_context['page_title'] ) ? $woochat_context['page_title'] : $woochat_context['page_url'] );
}
$woochat_is_guest = empty( $conversation_data['session']->user_id );
?>
<div class="wrap woochat-wrap woochat-conversation" data-session-id="<?php echo esc_attr( $conversation_data['session_id'] ); ?>" data-status="<?php echo esc_attr( $woochat_status ); ?>">
	<div class="woochat-shell">
		<header class="woochat-conversation__header">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=woochat-inbox' ) ); ?>" class="woochat-conversation__back" aria-label="<?php esc_attr_e( 'Back to inbox', 'woochat' ); ?>" title="<?php esc_attr_e( 'Back to inbox', 'woochat' ); ?>">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
			</a>
			<span class="woochat-avatar woochat-avatar--lg" aria-hidden="true"><?php echo esc_html( mb_strtoupper( $woochat_initial ) ); ?></span>
			<div class="woochat-conversation__who">
				<div class="woochat-conversation__title-row">
					<h2 class="woochat-conversation__customer"><?php echo esc_html( $woochat_name ); ?></h2>
					<span class="woochat-conversation__status woochat-conversation__status--<?php echo esc_attr( $woochat_status ); ?>" data-status-pill><?php echo esc_html( isset( $woochat_status_labels[ $woochat_status ] ) ? $woochat_status_labels[ $woochat_status ] : $woochat_status ); ?></span>
					<?php if ( $woochat_is_guest ) : ?>
						<span class="woochat-chip"><?php esc_html_e( 'Guest', 'woochat' ); ?></span>
					<?php endif; ?>
				</div>
				<div class="woochat-conversation__meta-row">
					<?php if ( ! empty( $conversation_data['customer_email'] ) ) : ?>
						<span class="woochat-conversation__meta"><?php echo esc_html( $conversation_data['customer_email'] ); ?></span>
					<?php endif; ?>
					<?php if ( $woochat_context_label ) : ?>
						<span class="woochat-conversation__meta">
							<?php esc_html_e( 'Started on', 'woochat' ); ?>
							<a href="<?php echo esc_url( $woochat_context['page_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $woochat_context_label ); ?></a>
						</span>
					<?php endif; ?>
				</div>
				<div class="woochat-conversation__typing" style="display:none;" aria-live="polite">
					<span class="woochat-conversation__typing-dots"><span class="woochat-conversation__typing-dot"></span><span class="woochat-conversation__typing-dot"></span><span class="woochat-conversation__typing-dot"></span></span> <?php esc_html_e( 'Customer is typing…', 'woochat' ); ?>
				</div>
			</div>

			<div class="woochat-conversation__controls" data-status-controls>
				<button type="button" class="woochat-btn woochat-conversation__btn-waiting" data-status="waiting_for_customer" data-show-for="open"><?php esc_html_e( 'Waiting for customer', 'woochat' ); ?></button>
				<button type="button" class="woochat-btn woochat-conversation__btn-close" data-status="closed" data-show-for="open">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
					<?php esc_html_e( 'Close', 'woochat' ); ?>
				</button>
				<button type="button" class="woochat-btn woochat-btn--primary woochat-conversation__btn-accept-close" data-status="closed" data-show-for="pending_close"><?php esc_html_e( 'Accept close request', 'woochat' ); ?></button>
				<button type="button" class="woochat-btn woochat-conversation__btn-reopen" data-status="open" data-show-for="pending_close waiting_for_customer closed">
					<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
					<?php esc_html_e( 'Reopen', 'woochat' ); ?>
				</button>
			</div>
		</header>

		<div class="woochat-conversation__layout">
			<div class="woochat-conversation__main">
				<div class="woochat-conversation__thread" role="log" aria-live="polite" aria-label="<?php esc_attr_e( 'Chat messages', 'woochat' ); ?>">
					<button type="button" class="woochat-conversation__load-more" data-page="1" style="display:none;"><?php esc_html_e( 'Load older messages', 'woochat' ); ?></button>
				</div>

				<div class="woochat-conversation__reply">
					<div class="woochat-conversation__quick-replies" style="display:none;" role="listbox" aria-label="<?php esc_attr_e( 'Quick replies', 'woochat' ); ?>"></div>
					<div class="woochat-conversation__order-suggestion" style="display:none;"></div>
					<p class="woochat-conversation__notice" role="status" style="display:none;"></p>

					<div class="woochat-composer">
						<textarea class="woochat-conversation__input" rows="3" placeholder="<?php esc_attr_e( 'Type your reply… ( / for quick replies )', 'woochat' ); ?>" aria-label="<?php esc_attr_e( 'Type your reply', 'woochat' ); ?>"<?php disabled( $woochat_closed ); ?>></textarea>
						<div class="woochat-composer__bar">
							<label class="woochat-conversation__note-toggle woochat-switch">
								<input type="checkbox" id="internal-note-toggle">
								<span class="woochat-switch__track" aria-hidden="true"></span>
								<span class="woochat-switch__label"><?php esc_html_e( 'Internal note', 'woochat' ); ?></span>
							</label>
							<div class="woochat-conversation__reply-actions">
								<button type="button" class="woochat-iconbtn woochat-conversation__upload" title="<?php esc_attr_e( 'Attach file', 'woochat' ); ?>" aria-label="<?php esc_attr_e( 'Attach file', 'woochat' ); ?>"<?php disabled( $woochat_closed ); ?>>
									<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
								</button>
								<button type="button" class="woochat-btn woochat-btn--primary woochat-conversation__send" aria-label="<?php esc_attr_e( 'Send message', 'woochat' ); ?>"<?php disabled( $woochat_closed ); ?>>
									<?php esc_html_e( 'Send', 'woochat' ); ?>
									<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 10.5 22 3"/><path d="M3 11.3 21.4 2.6a.5.5 0 0 1 .7.7L13.4 22a.5.5 0 0 1-.9 0L9.5 14.5 2.9 12.2a.5.5 0 0 1 0-.9Z"/></svg>
								</button>
							</div>
						</div>
					</div>
					<input type="file" class="woochat-conversation__file-input" style="display:none;">
				</div>
			</div>

			<aside class="woochat-conversation__sidebar">
				<?php require WOOCHAT_PLUGIN_PATH . 'admin/views/partials/agent-assignment.php'; ?>

				<section class="woochat-side-section">
					<h3 class="woochat-side-section__title"><?php esc_html_e( 'Customer', 'woochat' ); ?></h3>
					<dl class="woochat-kv">
						<dt><?php esc_html_e( 'Name', 'woochat' ); ?></dt>
						<dd><?php echo esc_html( $woochat_name ); ?></dd>
						<?php if ( ! empty( $conversation_data['customer_email'] ) ) : ?>
							<dt><?php esc_html_e( 'E-mail', 'woochat' ); ?></dt>
							<dd><a href="mailto:<?php echo esc_attr( $conversation_data['customer_email'] ); ?>"><?php echo esc_html( $conversation_data['customer_email'] ); ?></a></dd>
						<?php endif; ?>
						<dt><?php esc_html_e( 'Account', 'woochat' ); ?></dt>
						<dd>
							<?php if ( $woochat_is_guest ) : ?>
								<?php esc_html_e( 'Guest', 'woochat' ); ?>
							<?php else : ?>
								<a href="<?php echo esc_url( get_edit_user_link( (int) $conversation_data['session']->user_id ) ); ?>"><?php esc_html_e( 'Registered customer', 'woochat' ); ?></a>
							<?php endif; ?>
						</dd>
						<?php if ( $woochat_context_label ) : ?>
							<dt><?php esc_html_e( 'Started on', 'woochat' ); ?></dt>
							<dd><a href="<?php echo esc_url( $woochat_context['page_url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $woochat_context_label ); ?></a></dd>
						<?php endif; ?>
					</dl>
				</section>

				<?php
				if ( ! empty( $conversation_data['order_history_enabled'] ) ) {
					require WOOCHAT_PLUGIN_PATH . 'admin/views/partials/order-sidebar.php';
				}
				?>
			</aside>
		</div>
	</div>
</div>
